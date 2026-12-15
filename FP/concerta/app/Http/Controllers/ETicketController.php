<?php

namespace App\Http\Controllers;

use App\Models\ETicket;
use App\Support\SimplePdfDocument;

class ETicketController extends Controller
{
    public function index()
    {
        $tickets = ETicket::with(['event', 'booking', 'bookingItem.ticketCategory', 'checkIns'])
            ->whereHas('booking', fn($q) => $q->where('user_id', auth()->id()))
            ->latest('issued_at')
            ->get();

        return view('customer.tickets', compact('tickets'));
    }

    public function downloadPdf(string $code)
    {
        $ticket = ETicket::with(['event', 'booking', 'bookingItem.ticketCategory'])
            ->where('ticket_code', $code)
            ->firstOrFail();

        if ($ticket->booking->user_id !== auth()->id() && ! in_array(auth()->user()->role, ['admin', 'organizer'], true)) {
            abort(403);
        }

        $pdf = SimplePdfDocument::render('CONCERTA OFFICIAL E-TICKET PASS', [
            'Ticket Code   : ' . $ticket->ticket_code,
            'Booking Code  : ' . $ticket->booking->booking_code,
            'Status        : ' . strtoupper($ticket->status),
            '------------------------------------------------------------',
            'Event         : ' . $ticket->event->event_name,
            'Date & Time   : ' . $ticket->event->event_date->format('d M Y') . ' | ' . $ticket->event->start_time . ' - ' . $ticket->event->end_time . ' WIB',
            'Venue         : ' . $ticket->event->venue . ' (' . $ticket->event->address . ')',
            'Ticket Tier   : ' . $ticket->bookingItem->ticketCategory->ticket_name,
            '------------------------------------------------------------',
            'Attendee Name : ' . $ticket->attendee_name,
            'Attendee Email: ' . $ticket->attendee_email,
            'QR Token      : ' . $ticket->qr_token,
            'Issued At     : ' . $ticket->issued_at->format('d M Y H:i:s'),
            '------------------------------------------------------------',
            'Show this E-Ticket QR Token to Ticket Officer at venue gate.',
        ]);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="CONCERTA-' . $ticket->ticket_code . '.pdf"',
        ]);
    }
}
