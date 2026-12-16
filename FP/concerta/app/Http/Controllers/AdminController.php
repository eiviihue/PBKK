<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Booking, CheckIn, ETicket, Event, EventCategory, Payment, PaymentLog, Role, TicketCategory, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $allBookings     = Booking::with(['event', 'latestPayment'])->get();
        $paidBookings    = $allBookings->where('status', 'Paid');
        $waitingList     = $allBookings->where('status', 'Waiting Approval');
        $pendingList     = $allBookings->where('status', 'Pending');

        $totalRevenue    = (int) $paidBookings->sum('total_amount');
        $verifiedSub     = (int) $paidBookings->sum('subtotal');
        $verifiedFee     = (int) $paidBookings->sum('admin_fee');
        $waitingRevenue  = (int) $waitingList->sum('total_amount');
        $pendingRevenue  = (int) $pendingList->sum('total_amount');

        $ticketsSold     = (int) TicketCategory::sum('sold_qty');
        $totalQuota      = max(1, (int) TicketCategory::sum('quota'));
        $occupancyPct    = round(($ticketsSold / $totalQuota) * 100, 1);

        $events = Event::with(['category', 'ticketCategories'])->orderBy('event_date')->get();

        $eventChart = $events->map(function ($ev) {
            $quota = (int) $ev->ticketCategories->sum('quota');
            $sold  = (int) $ev->ticketCategories->sum('sold_qty');
            return [
                'name'      => Str::limit($ev->event_name, 16),
                'full_name' => $ev->event_name,
                'category'  => $ev->category->category_name ?? '-',
                'date'      => $ev->event_date->format('d M Y'),
                'quota'     => $quota,
                'sold'      => $sold,
                'available' => max(0, $quota - $sold),
                'pct'       => $quota > 0 ? round(($sold / $quota) * 100) : 0,
            ];
        });

        $categoryChart = EventCategory::with('events.ticketCategories')->get()->map(function ($cat) {
            $sold = $cat->events->sum(fn($e) => (int) $e->ticketCategories->sum('sold_qty'));
            return [
                'name' => $cat->category_name,
                'sold' => $sold,
            ];
        });

        $paymentMethods = $paidBookings
            ->groupBy(fn($b) => $b->latestPayment?->payment_method ?? 'Lainnya')
            ->map(fn($grp, $method) => [
                'method'    => $method,
                'count'     => $grp->count(),
                'subtotal'  => (int) $grp->sum('subtotal'),
                'admin_fee' => (int) $grp->sum('admin_fee'),
                'total'     => (int) $grp->sum('total_amount'),
            ])
            ->values();

        return view('admin.dashboard', [
            'totalEvents'      => $events->count(),
            'totalUsers'       => User::count(),
            'totalBookings'    => $allBookings->count(),
            'paidBookings'     => $paidBookings->count(),
            'waitingCount'     => $waitingList->count(),
            'pendingBookings'  => $pendingList->count(),
            'totalRevenue'     => $totalRevenue,
            'verifiedSubtotal' => $verifiedSub,
            'verifiedAdminFee' => $verifiedFee,
            'waitingRevenue'   => $waitingRevenue,
            'pendingRevenue'   => $pendingRevenue,
            'paymentMethods'   => $paymentMethods,
            'ticketsSold'      => $ticketsSold,
            'totalQuota'       => $totalQuota,
            'occupancyPct'     => $occupancyPct,
            'totalCheckIns'    => CheckIn::count(),
            'waitingBookings'  => Booking::with(['user', 'event', 'items.ticketCategory', 'latestPayment'])
                ->where('status', 'Waiting Approval')
                ->latest()
                ->get(),
            'recentBookings'   => Booking::with(['user', 'event', 'latestPayment'])->latest()->take(6)->get(),
            'recentCheckIns'   => CheckIn::with(['eTicket.event', 'officer'])->latest('checkin_time')->take(5)->get(),
            'recentLogs'       => ActivityLog::with('user')->latest('id')->take(6)->get(),
            'eventChart'       => $eventChart,
            'categoryChart'    => $categoryChart,
        ]);
    }

    public function events()
    {
        return view('admin.events', [
            'events'     => Event::with(['category', 'ticketCategories'])->latest()->get(),
            'categories' => EventCategory::orderBy('category_name')->get(),
        ]);
    }

    public function storeEvent(Request $request)
    {
        $data = $request->validate([
            'event_name'   => ['required', 'string', 'max:180'],
            'category_id'  => ['required', 'exists:event_categories,id'],
            'event_date'   => ['required', 'date'],
            'start_time'   => ['required', 'string', 'max:10'],
            'end_time'     => ['required', 'string', 'max:10'],
            'venue'        => ['required', 'string', 'max:150'],
            'address'      => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'ticket_name'  => ['required', 'string', 'max:80'],
            'ticket_price' => ['required', 'integer', 'min:0'],
            'ticket_quota' => ['required', 'integer', 'min:1'],
            'poster'       => ['nullable', 'image', 'max:2048'],
        ]);

        $posterName = 'newjeans.jpg';
        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $posterName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/posters'), $posterName);
        }

        $event = Event::create([
            'organizer_id' => auth()->id(),
            'category_id'  => $data['category_id'],
            'event_name'   => $data['event_name'],
            'slug'         => Str::slug($data['event_name']) . '-' . strtolower(Str::random(4)),
            'description'  => $data['description'] ?? 'Konser K-Pop resmi di CONCERTA.',
            'poster'       => $posterName,
            'event_date'   => $data['event_date'],
            'start_time'   => $data['start_time'],
            'end_time'     => $data['end_time'],
            'venue'        => $data['venue'],
            'address'      => $data['address'],
            'is_popular'   => $request->boolean('is_popular'),
            'status'       => 'published',
        ]);

        TicketCategory::create([
            'event_id'      => $event->id,
            'ticket_name'   => $data['ticket_name'],
            'price'         => (int) $data['ticket_price'],
            'quota'         => (int) $data['ticket_quota'],
            'max_per_order' => 4,
            'status'        => 'active',
        ]);

        return back()->with('success', 'Konser baru & kategori tiket berhasil dipublikasikan!');
    }

    public function storeTicketTier(Request $request, Event $event)
    {
        $data = $request->validate([
            'ticket_name' => ['required', 'string', 'max:80'],
            'price'       => ['required', 'integer', 'min:0'],
            'quota'       => ['required', 'integer', 'min:1'],
        ]);

        TicketCategory::create([
            'event_id'      => $event->id,
            'ticket_name'   => $data['ticket_name'],
            'price'         => (int) $data['price'],
            'quota'         => (int) $data['quota'],
            'max_per_order' => 4,
            'status'        => 'active',
        ]);

        return back()->with('success', 'Kategori tiket ditambahkan ke ' . $event->event_name);
    }

    public function deleteEvent(Event $event)
    {
        $event->delete();
        return back()->with('success', 'Event diarsipkan (soft delete).');
    }

    public function bookings(Request $request)
    {
        $statusFilter = trim((string) $request->query('status', ''));

        $query = Booking::with(['user', 'event', 'items.ticketCategory', 'latestPayment', 'eTickets'])->latest();
        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        return view('admin.bookings', [
            'bookings'     => $query->get(),
            'statusFilter' => $statusFilter,
            'counts'       => [
                'all'     => Booking::count(),
                'waiting' => Booking::where('status', 'Waiting Approval')->count(),
                'paid'    => Booking::where('status', 'Paid')->count(),
                'pending' => Booking::where('status', 'Pending')->count(),
                'rejected'=> Booking::whereIn('status', ['Rejected', 'Cancelled'])->count(),
            ],
        ]);
    }

    public function approveBooking(Request $request, Booking $booking)
    {
        if ($booking->status === 'Paid') {
            return back()->with('success', "Booking {$booking->booking_code} sudah disetujui sebelumnya.");
        }

        if (! in_array($booking->status, ['Waiting Approval', 'Pending'], true)) {
            return back()->with('error', "Booking berstatus {$booking->status} tidak dapat disetujui.");
        }

        DB::transaction(function () use ($booking, $request) {
            $booking = Booking::with(['items', 'latestPayment', 'eTickets'])
                ->lockForUpdate()
                ->findOrFail($booking->id);

            if ($booking->status === 'Paid') {
                return;
            }

            $payment = $booking->latestPayment;
            if ($payment) {
                $payment->update([
                    'payment_status' => 'Paid',
                    'paid_at'        => $payment->paid_at ?? now(),
                ]);

                PaymentLog::create([
                    'payment_id'       => $payment->id,
                    'gateway_event_id' => 'ADM-' . strtoupper(Str::random(8)),
                    'payload'          => json_encode([
                        'booking_code' => $booking->booking_code,
                        'approved_by'  => auth()->user()->email,
                        'status'       => 'approved_by_admin',
                    ]),
                    'signature_valid'  => true,
                    'processed_at'     => now(),
                ]);
            }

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
                'activity'    => 'BOOKING_APPROVED',
                'description' => "Admin menyetujui booking {$booking->booking_code} & menerbitkan E-Ticket.",
                'ip_address'  => $request->ip(),
            ]);
        });

        return back()->with('success', "Booking {$booking->booking_code} disetujui! E-Ticket ID Card + QR Code telah diterbitkan untuk customer.");
    }

    public function rejectBooking(Request $request, Booking $booking)
    {
        if (! in_array($booking->status, ['Waiting Approval', 'Pending'], true)) {
            return back()->with('error', "Booking berstatus {$booking->status} tidak dapat ditolak.");
        }

        DB::transaction(function () use ($booking, $request) {
            $booking = Booking::with(['items', 'latestPayment'])
                ->lockForUpdate()
                ->findOrFail($booking->id);

            foreach ($booking->items as $item) {
                $tier = TicketCategory::lockForUpdate()->find($item->ticket_category_id);
                if ($tier) {
                    $tier->reserved_qty = max(0, (int) $tier->reserved_qty - (int) $item->quantity);
                    $tier->save();
                }
            }

            $booking->update(['status' => 'Rejected']);
            $booking->latestPayment?->update(['payment_status' => 'Rejected']);

            ActivityLog::create([
                'user_id'     => auth()->id(),
                'activity'    => 'BOOKING_REJECTED',
                'description' => "Admin menolak booking {$booking->booking_code} & melepas stok tiket.",
                'ip_address'  => $request->ip(),
            ]);
        });

        return back()->with('success', "Booking {$booking->booking_code} ditolak dan kuota tiket dilepas kembali.");
    }

    public function users()
    {
        return view('admin.users', [
            'users' => User::with('roleRecord')->latest()->get(),
            'roles' => Role::all(),
        ]);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role'     => ['required', 'in:admin,organizer,officer,customer'],
            'phone'    => ['nullable', 'string', 'max:25'],
        ]);

        $roleMap = ['admin' => 'Super Admin', 'organizer' => 'Event Organizer', 'officer' => 'Ticket Officer', 'customer' => 'Customer'];
        $roleRec = Role::where('role_name', $roleMap[$data['role']])->first();

        User::create([
            'role_id'  => $roleRec?->id,
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
            'phone'    => $data['phone'] ?? null,
            'status'   => 'active',
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggleUserStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);
        return back()->with('success', 'Status pengguna diperbarui.');
    }
}
