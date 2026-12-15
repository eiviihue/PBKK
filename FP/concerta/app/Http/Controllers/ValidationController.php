<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, CheckIn, ETicket, Event};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ValidationController extends Controller
{
    public function index()
    {
        return view('officer.checkin', [
            'events'       => Event::orderBy('event_date')->get(),
            'sampleTickets'=> ETicket::with(['event', 'bookingItem.ticketCategory'])->latest('id')->take(6)->get(),
            'recentChecks' => CheckIn::with(['eTicket.event', 'officer'])->latest('checkin_time')->take(10)->get(),
            'result'       => session('checkin_result'),
        ]);
    }

    public function validateQr(Request $request)
    {
        $data = $request->validate([
            'qr_token' => ['required', 'string'],
        ]);

        $token = trim($data['qr_token']);

        $result = DB::transaction(function () use ($token, $request) {
            $ticket = ETicket::with(['event', 'booking', 'bookingItem.ticketCategory'])
                ->where('qr_token', $token)
                ->orWhere('ticket_code', $token)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return ['ok' => false, 'status' => 'INVALID', 'message' => "Token/Kode '{$token}' tidak ditemukan dalam sistem CONCERTA."];
            }

            $ticketInfo = [
                'ticket_code'   => $ticket->ticket_code,
                'attendee_name' => $ticket->attendee_name,
                'event_name'    => $ticket->event->event_name,
                'ticket_name'   => $ticket->bookingItem->ticketCategory->ticket_name,
            ];

            if ($ticket->booking->status !== 'Paid') {
                return ['ok' => false, 'status' => 'UNPAID', 'message' => "Booking {$ticket->booking->booking_code} belum berstatus Paid.", 'ticket' => $ticketInfo];
            }

            if ($ticket->status === 'Used') {
                $lastCheck = $ticket->checkIns()->latest('checkin_time')->first();
                $at = $lastCheck ? $lastCheck->checkin_time->format('d M Y H:i:s') : '-';
                return ['ok' => false, 'status' => 'DUPLICATE', 'message' => "Tiket {$ticket->ticket_code} SUDAH DIGUNAKAN pada {$at}. Akses ditolak!", 'ticket' => $ticketInfo];
            }

            if ($ticket->status !== 'Valid') {
                return ['ok' => false, 'status' => 'CANCELLED', 'message' => "Status tiket tidak valid ({$ticket->status}).", 'ticket' => $ticketInfo];
            }

            $ticket->update(['status' => 'Used']);
            CheckIn::create([
                'e_ticket_id'  => $ticket->id,
                'officer_id'   => auth()->id(),
                'checkin_time' => now(),
                'status'       => 'Checked-In',
                'note'         => 'Verified via CONCERTA QR Scanner',
            ]);

            ActivityLog::create([
                'user_id'     => auth()->id(),
                'activity'    => 'QR_CHECKIN',
                'description' => "Check-in sukses untuk tiket {$ticket->ticket_code} ({$ticket->attendee_name})",
                'ip_address'  => $request->ip(),
            ]);

            return ['ok' => true, 'status' => 'VALID', 'message' => "CHECK-IN BERHASIL! Selamat datang {$ticket->attendee_name}.", 'ticket' => $ticketInfo];
        });

        return redirect()->route('officer.checkin')->with('checkin_result', $result);
    }
}
