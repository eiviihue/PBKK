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
        $ticket = ETicket::with(['event', 'booking.latestPayment', 'bookingItem.ticketCategory'])
            ->where('ticket_code', $code)
            ->firstOrFail();

        if ($ticket->booking->user_id !== auth()->id() && ! in_array(auth()->user()->role, ['admin', 'organizer'], true)) {
            abort(403);
        }

        $pdf = SimplePdfDocument::renderTicket($ticket);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="CONCERTA-' . $ticket->ticket_code . '.pdf"',
        ]);
    }
}
