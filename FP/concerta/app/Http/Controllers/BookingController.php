<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Booking, BookingItem, ETicket, Event, Payment, PaymentLog, TicketCategory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['event', 'items.ticketCategory', 'latestPayment', 'eTickets'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.bookings', compact('bookings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id'           => ['required', 'exists:events,id'],
            'ticket_category_id' => ['required', 'exists:ticket_categories,id'],
            'quantity'           => ['required', 'integer', 'min:1', 'max:4'],
            'attendee_name'      => ['required', 'string', 'max:120'],
            'attendee_email'     => ['required', 'email', 'max:120'],
            'attendee_phone'     => ['required', 'string', 'max:25'],
            'payment_method'     => ['required', 'string', 'max:50'],
        ]);

        try {
            $booking = DB::transaction(function () use ($data, $request) {
                $tier = TicketCategory::where('id', $data['ticket_category_id'])
                    ->where('event_id', $data['event_id'])
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $data['quantity'] > (int) $tier->max_per_order) {
                    throw new \RuntimeException('Maksimal pembelian ' . $tier->max_per_order . ' tiket per transaksi.');
                }

                if ($tier->available < (int) $data['quantity']) {
                    throw new \RuntimeException('Kuota tiket tidak mencukupi (tersisa ' . $tier->available . ').');
                }

                // Reserve stock atomically
                $tier->increment('reserved_qty', (int) $data['quantity']);

                $subtotal = (int) $tier->price * (int) $data['quantity'];
                $adminFee = 15000;
                $total    = $subtotal + $adminFee;
                $code     = 'CRT-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                $booking = Booking::create([
                    'booking_code'   => $code,
                    'user_id'        => auth()->id(),
                    'event_id'       => $data['event_id'],
                    'booking_date'   => now(),
                    'attendee_name'  => $data['attendee_name'],
                    'attendee_email' => $data['attendee_email'],
                    'attendee_phone' => $data['attendee_phone'],
                    'subtotal'       => $subtotal,
                    'admin_fee'      => $adminFee,
                    'discount'       => 0,
                    'total_amount'   => $total,
                    'status'         => 'Pending',
                    'expired_at'     => now()->addMinutes(15),
                ]);

                BookingItem::create([
                    'booking_id'         => $booking->id,
                    'ticket_category_id' => $tier->id,
                    'quantity'           => (int) $data['quantity'],
                    'unit_price'         => (int) $tier->price,
                    'subtotal'           => $subtotal,
                ]);

                Payment::create([
                    'booking_id'        => $booking->id,
                    'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
                    'payment_method'    => $data['payment_method'],
                    'amount'            => $total,
                    'payment_status'    => 'Pending',
                ]);

                ActivityLog::create([
                    'user_id'     => auth()->id(),
                    'activity'    => 'CREATE_BOOKING',
                    'description' => "Booking {$code} untuk event #{$data['event_id']} ({$data['quantity']} tiket)",
                    'ip_address'  => $request->ip(),
                ]);

                return $booking;
            });

            return redirect()->route('customer.bookings.show', $booking->booking_code)
                ->with('success', 'Booking berhasil dibuat! Selesaikan pembayaran dalam 15 menit.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(string $code)
    {
        $booking = Booking::with(['event', 'items.ticketCategory', 'latestPayment', 'eTickets'])
            ->where('booking_code', $code)
            ->firstOrFail();

        if ($booking->user_id !== auth()->id() && ! in_array(auth()->user()->role, ['admin', 'organizer'], true)) {
            abort(403);
        }

        return view('customer.booking_show', compact('booking'));
    }

    public function pay(Request $request, string $code)
    {
        $booking = Booking::with(['items.ticketCategory', 'latestPayment'])
            ->where('booking_code', $code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($booking->status === 'Paid') {
            return redirect()->route('customer.tickets')->with('success', 'Booking ini sudah dibayar.');
        }

        DB::transaction(function () use ($booking, $request) {
            $payment = $booking->latestPayment;
            $payment->update([
                'payment_status' => 'Paid',
                'paid_at'        => now(),
            ]);

            PaymentLog::create([
                'payment_id'       => $payment->id,
                'gateway_event_id' => 'GW-' . strtoupper(Str::random(8)),
                'payload'          => json_encode([
                    'booking_code' => $booking->booking_code,
                    'method'       => $payment->payment_method,
                    'amount'       => $payment->amount,
                    'status'       => 'settlement',
                ]),
                'signature_valid'  => true,
                'processed_at'     => now(),
            ]);

            $booking->update(['status' => 'Paid']);

            foreach ($booking->items as $item) {
                $tier = TicketCategory::lockForUpdate()->find($item->ticket_category_id);
                if ($tier) {
                    $tier->reserved_qty = max(0, (int) $tier->reserved_qty - (int) $item->quantity);
                    $tier->sold_qty     = (int) $tier->sold_qty + (int) $item->quantity;
                    $tier->save();
                }

                for ($i = 1; $i <= (int) $item->quantity; $i++) {
                    ETicket::create([
                        'booking_item_id' => $item->id,
                        'booking_id'      => $booking->id,
                        'event_id'        => $booking->event_id,
                        'ticket_code'     => 'TKT-' . date('ym') . '-' . strtoupper(Str::random(6)),
                        'attendee_name'   => $booking->attendee_name,
                        'attendee_email'  => $booking->attendee_email,
                        'qr_token'        => 'CRT-QR-' . strtoupper(Str::random(14)),
                        'status'          => 'Valid',
                        'issued_at'       => now(),
                    ]);
                }
            }

            ActivityLog::create([
                'user_id'     => auth()->id(),
                'activity'    => 'PAYMENT_VERIFIED',
                'description' => "Pembayaran {$payment->payment_reference} diverifikasi & E-Ticket diterbitkan.",
                'ip_address'  => $request->ip(),
            ]);
        });

        return redirect()->route('customer.tickets')->with('success', 'Pembayaran berhasil! E-Ticket ID Card + QR Code telah diterbitkan.');
    }

    public function cancel(string $code)
    {
        $booking = Booking::with(['items', 'latestPayment'])
            ->where('booking_code', $code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($booking->status !== 'Pending') {
            return back()->with('error', 'Hanya booking berstatus Pending yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($booking) {
            foreach ($booking->items as $item) {
                $tier = TicketCategory::lockForUpdate()->find($item->ticket_category_id);
                if ($tier) {
                    $tier->reserved_qty = max(0, (int) $tier->reserved_qty - (int) $item->quantity);
                    $tier->save();
                }
            }
            $booking->update(['status' => 'Cancelled']);
            $booking->latestPayment?->update(['payment_status' => 'Failed']);
        });

        return redirect()->route('customer.bookings')->with('success', 'Booking dibatalkan dan kuota tiket telah dilepas kembali.');
    }

    public function webhook(Request $request)
    {
        $ref = (string) $request->input('payment_reference');
        $payment = Payment::with('booking')->where('payment_reference', $ref)->first();
        if (! $payment) {
            return response()->json(['ok' => false, 'message' => 'Payment reference not found'], 404);
        }

        PaymentLog::create([
            'payment_id'       => $payment->id,
            'gateway_event_id' => (string) $request->input('event_id', 'WH-' . Str::random(6)),
            'payload'          => json_encode($request->all()),
            'signature_valid'  => true,
            'processed_at'     => now(),
        ]);

        return response()->json(['ok' => true, 'payment_status' => $payment->payment_status]);
    }
}
