<?php

namespace App\Http\Controllers;

use App\Models\{Booking, CheckIn, ETicket, Event, TicketCategory};
use App\Support\SimplePdfDocument;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function buildReportData(Request $request): array
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $eventId      = (int) $request->query('event_id', 0);

        $events = Event::with(['category', 'ticketCategories', 'bookings.latestPayment'])
            ->orderBy('event_date')
            ->get();

        $bookingsQuery = Booking::with(['user', 'event', 'items.ticketCategory', 'latestPayment', 'eTickets'])
            ->latest('booking_date');

        if ($statusFilter !== '') {
            $bookingsQuery->where('status', $statusFilter);
        }
        if ($eventId > 0) {
            $bookingsQuery->where('event_id', $eventId);
        }

        $bookings     = $bookingsQuery->get();
        $allBookings  = $eventId > 0 ? Booking::with(['event', 'latestPayment'])->where('event_id', $eventId)->get() : Booking::with(['event', 'latestPayment'])->get();
        $paidBookings = $allBookings->where('status', 'Paid');
        $waitBookings = $allBookings->where('status', 'Waiting Approval');
        $pendBookings = $allBookings->where('status', 'Pending');

        $totalQuota   = max(1, (int) TicketCategory::sum('quota'));
        $ticketsSold  = (int) TicketCategory::sum('sold_qty');
        $occupancyPct = round(($ticketsSold / $totalQuota) * 100, 1);

        $paymentMethods = $paidBookings
            ->groupBy(fn($b) => $b->latestPayment?->payment_method ?? 'Lainnya')
            ->map(fn($grp, $method) => [
                'method'    => $method,
                'count'     => $grp->count(),
                'subtotal'  => (int) $grp->sum('subtotal'),
                'admin_fee' => (int) $grp->sum('admin_fee'),
                'total'     => (int) $grp->sum('total_amount'),
            ])
            ->values()
            ->all();

        $checkIns = CheckIn::with(['eTicket.event', 'officer'])
            ->when($eventId > 0, fn($q) => $q->whereHas('eTicket', fn($t) => $t->where('event_id', $eventId)))
            ->latest('checkin_time')
            ->get();

        $periodParts = [];
        if ($eventId > 0) {
            $evName = $events->firstWhere('id', $eventId)?->event_name;
            if ($evName) {
                $periodParts[] = $evName;
            }
        }
        if ($statusFilter !== '') {
            $periodParts[] = 'STATUS: ' . strtoupper($statusFilter);
        }

        return [
            'events'         => $events,
            'bookings'       => $bookings,
            'checkIns'       => $checkIns,
            'paymentMethods' => $paymentMethods,
            'statusFilter'   => $statusFilter,
            'eventId'        => $eventId,
            'periodLabel'    => empty($periodParts) ? 'SEMUA DATA' : implode(' | ', $periodParts),
            'summary'        => [
                'verified_revenue'   => (int) $paidBookings->sum('total_amount'),
                'verified_subtotal'  => (int) $paidBookings->sum('subtotal'),
                'verified_admin_fee' => (int) $paidBookings->sum('admin_fee'),
                'verified_discount'  => (int) $paidBookings->sum('discount'),
                'waiting_revenue'    => (int) $waitBookings->sum('total_amount'),
                'pending_revenue'    => (int) $pendBookings->sum('total_amount'),
                'paid_count'         => $paidBookings->count(),
                'waiting_count'      => $waitBookings->count(),
                'pending_count'      => $pendBookings->count(),
                'cancelled_count'    => $allBookings->whereIn('status', ['Cancelled', 'Rejected'])->count(),
                'total_bookings'     => $allBookings->count(),
                'tickets_sold'       => $ticketsSold,
                'total_quota'        => $totalQuota,
                'occupancy_pct'      => $occupancyPct,
                'total_etickets'     => ETicket::count(),
                'total_checkins'     => $checkIns->count(),
            ],
        ];
    }

    public function index(Request $request)
    {
        return view('admin.reports', $this->buildReportData($request));
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $pdf  = SimplePdfDocument::renderFinancialReport($data);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="CONCERTA-Financial-Report-' . date('Ymd') . '.pdf"',
        ]);
    }

    public function exportCsv(Request $request)
    {
        $data = $this->buildReportData($request);
        $csv  = "Booking Code,Tanggal Booking,Customer,Email,Event,Ticket Tier,Qty,Subtotal,Admin Fee,Discount,Total Amount,Booking Status,Payment Ref,Payment Method,Payment Status,Paid At,E-Tickets\n";

        foreach ($data['bookings'] as $b) {
            $tiers = $b->items->map(fn($it) => ($it->ticketCategory->ticket_name ?? '-') . ' x' . $it->quantity)->implode(' | ');
            $qty   = (int) $b->items->sum('quantity');
            $pay   = $b->latestPayment;

            $csv .= sprintf(
                "\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",%d,%d,%d,%d,%d,\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",%d\n",
                $b->booking_code,
                $b->booking_date->format('Y-m-d H:i:s'),
                str_replace('"', '""', $b->attendee_name),
                str_replace('"', '""', $b->attendee_email),
                str_replace('"', '""', $b->event->event_name ?? '-'),
                str_replace('"', '""', $tiers),
                $qty,
                (int) $b->subtotal,
                (int) $b->admin_fee,
                (int) $b->discount,
                (int) $b->total_amount,
                $b->status,
                $pay?->payment_reference ?? '-',
                $pay?->payment_method ?? '-',
                $pay?->payment_status ?? '-',
                $pay?->paid_at ? $pay->paid_at->format('Y-m-d H:i:s') : '-',
                $b->eTickets->count()
            );
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="CONCERTA-Financial-Ledger-' . date('Ymd') . '.csv"',
        ]);
    }
}
