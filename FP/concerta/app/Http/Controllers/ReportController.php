<?php

namespace App\Http\Controllers;

use App\Models\{Booking, CheckIn, ETicket, Event};
use App\Support\SimplePdfDocument;

class ReportController extends Controller
{
    public function index()
    {
        $events = Event::with(['category', 'ticketCategories', 'bookings' => fn($q) => $q->where('status', 'Paid')])->get();
        $checkIns = CheckIn::with(['eTicket.event', 'officer'])->latest('checkin_time')->get();

        return view('admin.reports', compact('events', 'checkIns'));
    }

    public function exportPdf()
    {
        $events = Event::with(['ticketCategories', 'bookings' => fn($q) => $q->where('status', 'Paid')])->get();
        $lines = [
            'Generated At: ' . now()->format('d M Y H:i:s'),
            '------------------------------------------------------------------',
            'Event Summary (Quota / Sold / Paid Bookings):',
        ];
        foreach ($events as $ev) {
            $quota = (int) $ev->ticketCategories->sum('quota');
            $sold  = (int) $ev->ticketCategories->sum('sold_qty');
            $rev   = (int) $ev->bookings->sum('total_amount');
            $lines[] = sprintf('%s | Sold: %d/%d | Revenue: Rp %s', $ev->event_name, $sold, $quota, number_format($rev, 0, ',', '.'));
        }
        $lines[] = '------------------------------------------------------------------';
        $lines[] = 'Total Paid Bookings : ' . Booking::where('status', 'Paid')->count();
        $lines[] = 'Total E-Tickets     : ' . ETicket::count();
        $lines[] = 'Total Checked-In    : ' . CheckIn::count();

        $pdf = SimplePdfDocument::render('CONCERTA - SALES & ATTENDANCE REPORT', $lines);
        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="CONCERTA-Report-' . date('Ymd') . '.pdf"',
        ]);
    }

    public function exportCsv()
    {
        $bookings = Booking::with(['user', 'event', 'latestPayment'])->latest()->get();
        $csv = "Booking Code,Event,Customer,Status,Method,Total Amount,Date\n";
        foreach ($bookings as $b) {
            $csv .= sprintf(
                "\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",%d,\"%s\"\n",
                $b->booking_code,
                str_replace('"', '""', $b->event->event_name),
                str_replace('"', '""', $b->attendee_name),
                $b->status,
                $b->latestPayment?->payment_method ?? '-',
                $b->total_amount,
                $b->booking_date->format('Y-m-d H:i')
            );
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="CONCERTA-Bookings-' . date('Ymd') . '.csv"',
        ]);
    }
}
