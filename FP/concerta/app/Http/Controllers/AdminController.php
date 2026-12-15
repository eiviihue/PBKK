<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Booking, CheckIn, ETicket, Event, EventCategory, Payment, Role, TicketCategory, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $paidBookings  = Booking::with('event')->where('status', 'Paid')->get();
        $totalRevenue  = (int) $paidBookings->sum('total_amount');
        $ticketsSold   = (int) TicketCategory::sum('sold_qty');
        $totalQuota    = max(1, (int) TicketCategory::sum('quota'));
        $occupancyPct  = round(($ticketsSold / $totalQuota) * 100, 1);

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

        return view('admin.dashboard', [
            'totalEvents'    => $events->count(),
            'totalUsers'     => User::count(),
            'totalBookings'  => Booking::count(),
            'paidBookings'   => $paidBookings->count(),
            'pendingBookings'=> Booking::where('status', 'Pending')->count(),
            'totalRevenue'   => $totalRevenue,
            'ticketsSold'    => $ticketsSold,
            'totalQuota'     => $totalQuota,
            'occupancyPct'   => $occupancyPct,
            'totalCheckIns'  => CheckIn::count(),
            'recentBookings' => Booking::with(['user', 'event', 'latestPayment'])->latest()->take(6)->get(),
            'recentCheckIns' => CheckIn::with(['eTicket.event', 'officer'])->latest('checkin_time')->take(5)->get(),
            'recentLogs'     => ActivityLog::with('user')->latest('id')->take(6)->get(),
            'eventChart'     => $eventChart,
            'categoryChart'  => $categoryChart,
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

    public function bookings()
    {
        return view('admin.bookings', [
            'bookings' => Booking::with(['user', 'event', 'latestPayment', 'eTickets'])->latest()->get(),
        ]);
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
