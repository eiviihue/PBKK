<?php

namespace Database\Seeders;

use App\Models\{
    ActivityLog,
    Booking,
    BookingItem,
    CheckIn,
    ETicket,
    Event,
    EventCategory,
    Payment,
    PaymentLog,
    Role,
    TicketCategory,
    User
};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ConcertaSeeder extends Seeder
{
    public function run(): void
    {
        $rAdmin     = Role::create(['role_name' => 'Super Admin', 'description' => 'Akses penuh sistem CONCERTA']);
        $rOrganizer = Role::create(['role_name' => 'Event Organizer', 'description' => 'Pengelola konser & kuota tiket K-Pop']);
        $rOfficer   = Role::create(['role_name' => 'Ticket Officer', 'description' => 'Petugas validasi QR Code check-in venue']);
        $rCustomer  = Role::create(['role_name' => 'Customer', 'description' => 'Pembeli tiket konser & pertunjukan']);

        $admin = User::create([
            'role_id' => $rAdmin->id, 'name' => 'Admin CONCERTA', 'email' => 'admin@concerta.id',
            'password' => Hash::make('admin123'), 'role' => 'admin', 'phone' => '0811000001', 'status' => 'active',
        ]);
        $organizer = User::create([
            'role_id' => $rOrganizer->id, 'name' => 'ADOR & Hallyu Live', 'email' => 'organizer@concerta.id',
            'password' => Hash::make('organizer123'), 'role' => 'organizer', 'phone' => '0811000002', 'status' => 'active',
        ]);
        $officer = User::create([
            'role_id' => $rOfficer->id, 'name' => 'Gate Officer 01', 'email' => 'officer@concerta.id',
            'password' => Hash::make('officer123'), 'role' => 'officer', 'phone' => '0811000003', 'status' => 'active',
        ]);
        $customer = User::create([
            'role_id' => $rCustomer->id, 'name' => 'Rafi Aqila (Bunnies)', 'email' => 'customer@concerta.id',
            'password' => Hash::make('customer123'), 'role' => 'customer', 'phone' => '081234567890', 'status' => 'active',
        ]);

        $cTour = EventCategory::create(['category_name' => 'Konser Tur', 'slug' => 'konser-tur', 'description' => 'World tour & konser solo K-Pop di stadion/arena']);
        $cFan  = EventCategory::create(['category_name' => 'Fanmeeting', 'slug' => 'fanmeeting', 'description' => 'Bunnies Camp, fanmeeting, hi-touch & games']);
        $cFest = EventCategory::create(['category_name' => 'Festival K-Pop', 'slug' => 'festival-kpop', 'description' => 'Festival musik K-Pop multi-lineup live']);
        $cShow = EventCategory::create(['category_name' => 'Showcase & Live', 'slug' => 'showcase-live', 'description' => 'Debut showcase, encore concert & special stage']);

        $eventsData = [
            [
                'category_id' => $cFan->id, 'is_popular' => true,
                'event_name' => 'NewJeans: Bunnies Camp 2026 in Jakarta',
                'slug' => 'newjeans-bunnies-camp-2026-jakarta',
                'description' => 'Fanmeeting & mini concert spesial NewJeans bersama Bunnies Indonesia. Hadir dengan setlist Attention, Hype Boy, OMG, Ditto, Super Shy, serta sesi foto ID Card eksklusif.',
                'poster' => 'newjeans.jpg', 'event_date' => '2026-12-20', 'start_time' => '18:30', 'end_time' => '21:30',
                'venue' => 'Indonesia Arena, GBK Jakarta', 'address' => 'Senayan, Jakarta Pusat',
                'tickets' => [
                    ['CAT 2 (Bunnies Tribune)', 1350000, 600, 460],
                    ['CAT 1 (Standing Pit)', 2250000, 800, 620],
                    ['VIP Bunnies Club + Soundcheck', 3450000, 200, 172],
                ],
            ],
            [
                'category_id' => $cFan->id, 'is_popular' => true,
                'event_name' => 'Hearts2Hearts: HEARTS 2 HOUSE Fanmeeting',
                'slug' => 'hearts2hearts-hearts-2-house-jakarta',
                'description' => 'Fanmeeting perdana Hearts2Hearts (H2H) di Indonesia dengan sesi hi-bye, photocard eksklusif, dan special live stage.',
                'poster' => 'h2h.jpg', 'event_date' => '2026-12-27', 'start_time' => '18:30', 'end_time' => '21:15',
                'venue' => 'The Kasablanka Hall, Jakarta', 'address' => 'Kota Kasablanka, Jakarta Selatan',
                'tickets' => [
                    ['CAT 2 (Balcony)', 1150000, 500, 390],
                    ['CAT 1 (Seating)', 1850000, 600, 440],
                    ['VIP Soundcheck + Hi-Bye', 2650000, 200, 165],
                ],
            ],
            [
                'category_id' => $cTour->id, 'is_popular' => true,
                'event_name' => 'LE SSERAFIM: EASY CRAZY HOT Tour',
                'slug' => 'le-sserafim-easy-crazy-hot-jakarta',
                'description' => 'Tur konser dunia LE SSERAFIM dengan koreografi penuh energi, tata cahaya megah, dan iringan live band.',
                'poster' => 'lesserafim.jpg', 'event_date' => '2027-01-10', 'start_time' => '19:00', 'end_time' => '22:00',
                'venue' => 'ICE BSD City Hall 5-6', 'address' => 'BSD City, Tangerang',
                'tickets' => [
                    ['CAT 3 (Upper Seated)', 1350000, 800, 580],
                    ['Festival Standing', 2200000, 1000, 720],
                    ['FEARNOT VIP Soundcheck', 3400000, 250, 205],
                ],
            ],
            [
                'category_id' => $cTour->id, 'is_popular' => true,
                'event_name' => 'aespa LIVE TOUR: SYNK PARALLEL LINE',
                'slug' => 'aespa-synk-parallel-line-jakarta',
                'description' => 'Konser futuristik aespa menghadirkan pengalaman panggung AR/LED spektakuler bersama MY Indonesia.',
                'poster' => 'aespa.jpg', 'event_date' => '2027-01-17', 'start_time' => '19:00', 'end_time' => '22:15',
                'venue' => 'Beach City International Stadium', 'address' => 'Ancol, Jakarta Utara',
                'tickets' => [
                    ['CAT 2 (Seated)', 1550000, 600, 410],
                    ['MY Standing Zone', 2450000, 900, 690],
                    ['VIP Soundcheck Package', 3600000, 200, 180],
                ],
            ],
            [
                'category_id' => $cFest->id, 'is_popular' => false,
                'event_name' => 'IVE: SHOW WHAT I HAVE World Tour Encore',
                'slug' => 'ive-show-what-i-have-encore',
                'description' => 'Penampilan memukau IVE membawakan deretan hit global dalam konser encore spesial bersama DIVE.',
                'poster' => 'ive.jpg', 'event_date' => '2027-01-24', 'start_time' => '18:30', 'end_time' => '21:30',
                'venue' => 'Indonesia Arena, GBK Jakarta', 'address' => 'Senayan, Jakarta Pusat',
                'tickets' => [
                    ['Green Tribune', 1200000, 700, 420],
                    ['Blue Festival', 2100000, 800, 540],
                    ['VIP Send-Off', 3250000, 180, 130],
                ],
            ],
            [
                'category_id' => $cTour->id, 'is_popular' => false,
                'event_name' => 'BLACKPINK: BORN PINK Encore Live',
                'slug' => 'blackpink-born-pink-encore',
                'description' => 'Konser stadium berskala megah dengan produksi panggung kelas dunia dan setlist lagu ikonik.',
                'poster' => 'blackpink.jpg', 'event_date' => '2027-01-31', 'start_time' => '19:00', 'end_time' => '22:30',
                'venue' => 'Stadion Utama GBK, Jakarta', 'address' => 'Senayan, Jakarta Pusat',
                'tickets' => [
                    ['CAT 4 (Tribune)', 1450000, 1200, 810],
                    ['Platinum Standing', 2850000, 900, 620],
                    ['BLINK VIP Package', 3950000, 300, 240],
                ],
            ],
            [
                'category_id' => $cShow->id, 'is_popular' => false,
                'event_name' => 'ITZY 2ND WORLD TOUR: BORN TO BE',
                'slug' => 'itzy-born-to-be-surabaya',
                'description' => 'Pertunjukan live stage ITZY dengan band pengiring dan tata koreografi dinamis di Surabaya.',
                'poster' => 'itzy.jpg', 'event_date' => '2027-02-07', 'start_time' => '19:00', 'end_time' => '21:45',
                'venue' => 'Grand City Convention Hall', 'address' => 'Jl. Walikota Mustajab, Surabaya',
                'tickets' => [
                    ['Silver Seating', 1100000, 500, 280],
                    ['Gold Festival', 1950000, 600, 390],
                    ['MIDZY VIP', 2900000, 150, 105],
                ],
            ],
            [
                'category_id' => $cFest->id, 'is_popular' => false,
                'event_name' => 'TWICE: READY TO BE Special Fan Concert',
                'slug' => 'twice-ready-to-be-special',
                'description' => 'Fan concert penuh keceriaan bersama 9 member TWICE dengan sesi interaksi dan encore medley.',
                'poster' => 'twice.jpg', 'event_date' => '2027-02-14', 'start_time' => '18:30', 'end_time' => '21:45',
                'venue' => 'Jakarta International Stadium (JIS)', 'address' => 'Tanjung Priok, Jakarta Utara',
                'tickets' => [
                    ['Yellow Tribune', 1250000, 900, 510],
                    ['Pink Standing', 2350000, 800, 520],
                    ['ONCE VIP Soundcheck', 3450000, 220, 165],
                ],
            ],
        ];

        $createdEvents = [];
        foreach ($eventsData as $ed) {
            $tickets = $ed['tickets'];
            unset($ed['tickets']);
            $ed['organizer_id'] = $organizer->id;
            $ed['status']       = 'published';
            $ev = Event::create($ed);
            $createdEvents[] = $ev;

            foreach ($tickets as $t) {
                TicketCategory::create([
                    'event_id'      => $ev->id,
                    'ticket_name'   => $t[0],
                    'price'         => $t[1],
                    'quota'         => $t[2],
                    'reserved_qty'  => 0,
                    'sold_qty'      => $t[3],
                    'max_per_order' => 4,
                    'status'        => 'active',
                ]);
            }
        }

        // Seed 2 Paid Bookings + E-Tickets + 1 Check-In so Dashboard, Tickets, Check-In & Reports are rich
        $ev1 = $createdEvents[0]; // NewJeans
        $tier1 = $ev1->ticketCategories()->orderBy('price', 'desc')->first();
        $b1 = Booking::create([
            'booking_code'   => 'CRT-20261215-NJ01',
            'user_id'        => $customer->id,
            'event_id'       => $ev1->id,
            'booking_date'   => now()->subDays(2),
            'attendee_name'  => $customer->name,
            'attendee_email' => $customer->email,
            'attendee_phone' => $customer->phone,
            'subtotal'       => $tier1->price,
            'admin_fee'      => 15000,
            'discount'       => 0,
            'total_amount'   => $tier1->price + 15000,
            'status'         => 'Paid',
            'expired_at'     => now()->subDays(2)->addMinutes(15),
        ]);
        $bi1 = BookingItem::create([
            'booking_id'         => $b1->id,
            'ticket_category_id' => $tier1->id,
            'quantity'           => 1,
            'unit_price'         => $tier1->price,
            'subtotal'           => $tier1->price,
        ]);
        $p1 = Payment::create([
            'booking_id'        => $b1->id,
            'payment_reference' => 'PAY-CRT-20261215-001',
            'payment_method'    => 'QRIS',
            'amount'            => $b1->total_amount,
            'payment_status'    => 'Paid',
            'paid_at'           => now()->subDays(2)->addMinutes(3),
        ]);
        PaymentLog::create([
            'payment_id'       => $p1->id,
            'gateway_event_id' => 'GW-EVT-90001',
            'payload'          => json_encode(['status' => 'settlement', 'method' => 'QRIS']),
            'signature_valid'  => true,
            'processed_at'     => now()->subDays(2)->addMinutes(3),
        ]);
        $et1 = ETicket::create([
            'booking_item_id' => $bi1->id,
            'booking_id'      => $b1->id,
            'event_id'        => $ev1->id,
            'ticket_code'     => 'TKT-NJ26-0001',
            'attendee_name'   => $customer->name,
            'attendee_email'  => $customer->email,
            'qr_token'        => 'CRT-QR-NJ26-8F91A2C4E7',
            'status'          => 'Valid',
            'issued_at'       => now()->subDays(2)->addMinutes(4),
        ]);

        // 2nd Paid Booking (LE SSERAFIM - already checked in)
        $ev3 = $createdEvents[2];
        $tier3 = $ev3->ticketCategories()->skip(1)->first();
        $b2 = Booking::create([
            'booking_code'   => 'CRT-20261215-LS02',
            'user_id'        => $customer->id,
            'event_id'       => $ev3->id,
            'booking_date'   => now()->subDay(),
            'attendee_name'  => $customer->name,
            'attendee_email' => $customer->email,
            'attendee_phone' => $customer->phone,
            'subtotal'       => $tier3->price * 2,
            'admin_fee'      => 15000,
            'discount'       => 0,
            'total_amount'   => ($tier3->price * 2) + 15000,
            'status'         => 'Paid',
            'expired_at'     => now()->subDay()->addMinutes(15),
        ]);
        $bi2 = BookingItem::create([
            'booking_id'         => $b2->id,
            'ticket_category_id' => $tier3->id,
            'quantity'           => 2,
            'unit_price'         => $tier3->price,
            'subtotal'           => $tier3->price * 2,
        ]);
        $p2 = Payment::create([
            'booking_id'        => $b2->id,
            'payment_reference' => 'PAY-CRT-20261215-002',
            'payment_method'    => 'Virtual Account BCA',
            'amount'            => $b2->total_amount,
            'payment_status'    => 'Paid',
            'paid_at'           => now()->subDay()->addMinutes(5),
        ]);
        $et2 = ETicket::create([
            'booking_item_id' => $bi2->id,
            'booking_id'      => $b2->id,
            'event_id'        => $ev3->id,
            'ticket_code'     => 'TKT-LS27-0002',
            'attendee_name'   => $customer->name,
            'attendee_email'  => $customer->email,
            'qr_token'        => 'CRT-QR-LS27-4B20D9E1A3',
            'status'          => 'Used',
            'issued_at'       => now()->subDay()->addMinutes(6),
        ]);
        ETicket::create([
            'booking_item_id' => $bi2->id,
            'booking_id'      => $b2->id,
            'event_id'        => $ev3->id,
            'ticket_code'     => 'TKT-LS27-0003',
            'attendee_name'   => 'Guest Bunnies #2',
            'attendee_email'  => $customer->email,
            'qr_token'        => 'CRT-QR-LS27-7C31F8B0D5',
            'status'          => 'Valid',
            'issued_at'       => now()->subDay()->addMinutes(6),
        ]);
        CheckIn::create([
            'e_ticket_id'  => $et2->id,
            'officer_id'   => $officer->id,
            'checkin_time' => now()->subHours(2),
            'status'       => 'Checked-In',
            'note'         => 'Gate A - Verified QR Token',
        ]);

        // Seed 1 Waiting Approval booking so Admin Approval Queue is ready to test
        $ev2 = $createdEvents[1];
        $tier2 = $ev2->ticketCategories()->first();
        if ($tier2) {
            $tier2->increment('reserved_qty', 2);
            $b3 = Booking::create([
                'booking_code'   => 'CRT-20261216-H2H3',
                'user_id'        => $customer->id,
                'event_id'       => $ev2->id,
                'booking_date'   => now()->subMinutes(20),
                'attendee_name'  => $customer->name,
                'attendee_email' => $customer->email,
                'attendee_phone' => $customer->phone,
                'subtotal'       => $tier2->price * 2,
                'admin_fee'      => 15000,
                'discount'       => 0,
                'total_amount'   => ($tier2->price * 2) + 15000,
                'status'         => 'Waiting Approval',
                'expired_at'     => now()->addMinutes(15),
            ]);
            BookingItem::create([
                'booking_id'         => $b3->id,
                'ticket_category_id' => $tier2->id,
                'quantity'           => 2,
                'unit_price'         => $tier2->price,
                'subtotal'           => $tier2->price * 2,
            ]);
            Payment::create([
                'booking_id'        => $b3->id,
                'payment_reference' => 'PAY-CRT-20261216-003',
                'payment_method'    => 'E-Wallet GoPay / OVO',
                'amount'            => $b3->total_amount,
                'payment_status'    => 'Waiting Approval',
                'paid_at'           => now()->subMinutes(18),
            ]);
        }

        ActivityLog::create([
            'user_id'     => $admin->id,
            'activity'    => 'SEED_SYSTEM',
            'description' => 'Inisialisasi katalog 8 konser K-Pop dan transaksi demo CONCERTA.',
            'ip_address'  => '127.0.0.1',
        ]);
    }
}
