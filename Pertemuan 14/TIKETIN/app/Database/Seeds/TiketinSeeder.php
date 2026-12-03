<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('roles')->insertBatch([
            ['role_name' => 'Super Admin', 'description' => 'Akses penuh sistem TIKETIN'],
            ['role_name' => 'Event Organizer', 'description' => 'Pengelola konser dan pertunjukan K-Pop'],
            ['role_name' => 'Ticket Officer', 'description' => 'Petugas validasi QR Code check-in'],
            ['role_name' => 'Customer', 'description' => 'Pembeli tiket konser & pertunjukan'],
        ]);

        $this->db->table('users')->insertBatch([
            ['role_id' => 1, 'name' => 'Super Admin TIKETIN', 'email' => 'admin@tiketin.test', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'phone' => '0811000001', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => 2, 'name' => 'Hallyu Live Promoter', 'email' => 'organizer@tiketin.test', 'password' => password_hash('org123', PASSWORD_DEFAULT), 'phone' => '0811000002', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => 4, 'name' => 'Rafi Aqila', 'email' => 'customer@tiketin.test', 'password' => password_hash('cust123', PASSWORD_DEFAULT), 'phone' => '08123456789', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('event_categories')->insertBatch([
            ['category_name' => 'Konser Tur', 'slug' => 'konser-tur', 'description' => 'World tour & konser solo grup K-Pop di stadion/arena'],
            ['category_name' => 'Fanmeeting', 'slug' => 'fanmeeting', 'description' => 'Sesi jumpa penggemar, hi-touch, dan games panggung'],
            ['category_name' => 'Festival K-Pop', 'slug' => 'festival-kpop', 'description' => 'Festival musik K-Pop multi-lineup dan pertunjukan live'],
            ['category_name' => 'Showcase & Live', 'slug' => 'showcase-live', 'description' => 'Debut showcase, encore concert, dan special stage'],
        ]);

        $events = [
            [
                'organizer_id' => 2, 'category_id' => 2,
                'event_name' => 'Hearts2Hearts: HEARTS 2 HOUSE Fanmeeting in Jakarta',
                'slug' => 'hearts2hearts-hearts-2-house-jakarta',
                'description' => 'Fanmeeting perdana Hearts2Hearts (H2H) di Indonesia dengan sesi hi-bye, photo card eksklusif, dan penampilan spesial panggung.',
                'poster' => 'h2h.jpg', 'event_date' => '2026-12-19', 'start_time' => '18:30', 'end_time' => '21:30',
                'venue' => 'The Kasablanka Hall, Jakarta', 'address' => 'Kota Kasablanka, Jakarta Selatan', 'is_popular' => 1,
                'tickets' => [
                    ['CAT 2 (Balcony)', 1150000, 500, 410],
                    ['CAT 1 (Seating)', 1850000, 600, 480],
                    ['VIP Soundcheck + Hi-Bye', 2650000, 200, 175],
                ],
            ],
            [
                'organizer_id' => 2, 'category_id' => 1,
                'event_name' => 'LE SSERAFIM: EASY CRAZY HOT Tour in Jakarta',
                'slug' => 'le-sserafim-easy-crazy-hot-jakarta',
                'description' => 'Tur konser dunia LE SSERAFIM dengan koreografi penuh energi, tata cahaya megah, dan live band.',
                'poster' => 'lesserafim.jpg', 'event_date' => '2026-12-26', 'start_time' => '19:00', 'end_time' => '22:00',
                'venue' => 'Indonesia Arena, GBK Jakarta', 'address' => 'Senayan, Jakarta Pusat', 'is_popular' => 1,
                'tickets' => [
                    ['CAT 3 (Upper Tribune)', 1350000, 800, 620],
                    ['Festival Standing', 2200000, 1000, 740],
                    ['FEARNOT VIP Soundcheck', 3400000, 250, 210],
                ],
            ],
            [
                'organizer_id' => 2, 'category_id' => 1,
                'event_name' => 'aespa LIVE TOUR: SYNK PARALLEL LINE',
                'slug' => 'aespa-synk-parallel-line-jakarta',
                'description' => 'Konser futuristik aespa menghadirkan pengalaman panggung AR/LED spektakuler bersama MY Indonesia.',
                'poster' => 'aespa.jpg', 'event_date' => '2027-01-09', 'start_time' => '19:00', 'end_time' => '22:15',
                'venue' => 'ICE BSD City Hall 5-6, Tangerang', 'address' => 'BSD City, Tangerang', 'is_popular' => 1,
                'tickets' => [
                    ['CAT 2 (Seated)', 1550000, 600, 430],
                    ['MY Standing Zone', 2450000, 900, 710],
                    ['VIP Soundcheck Package', 3600000, 200, 185],
                ],
            ],
            [
                'organizer_id' => 2, 'category_id' => 3,
                'event_name' => 'IVE: SHOW WHAT I HAVE World Tour Encore',
                'slug' => 'ive-show-what-i-have-encore',
                'description' => 'Penampilan memukau IVE membawakan deretan hit global dalam konser encore spesial bersama DIVE.',
                'poster' => 'ive.jpg', 'event_date' => '2027-01-16', 'start_time' => '18:30', 'end_time' => '21:30',
                'venue' => 'Beach City International Stadium', 'address' => 'Ancol, Jakarta Utara', 'is_popular' => 1,
                'tickets' => [
                    ['Green Tribune', 1200000, 700, 420],
                    ['Blue Festival', 2100000, 800, 560],
                    ['VIP Send-Off', 3250000, 180, 140],
                ],
            ],
            [
                'organizer_id' => 2, 'category_id' => 1,
                'event_name' => 'BLACKPINK: BORN PINK Encore Live',
                'slug' => 'blackpink-born-pink-encore',
                'description' => 'Konser stadium berskala megah dengan produksi panggung kelas dunia dan setlist lagu ikonik.',
                'poster' => 'blackpink.jpg', 'event_date' => '2027-01-23', 'start_time' => '19:00', 'end_time' => '22:30',
                'venue' => 'Stadion Utama GBK, Jakarta', 'address' => 'Senayan, Jakarta Pusat', 'is_popular' => 0,
                'tickets' => [
                    ['CAT 4 (Tribune)', 1450000, 1200, 800],
                    ['Platinum Standing', 2850000, 900, 620],
                    ['BLINK VIP Package', 3950000, 300, 240],
                ],
            ],
            [
                'organizer_id' => 2, 'category_id' => 4,
                'event_name' => 'ITZY 2ND WORLD TOUR: BORN TO BE',
                'slug' => 'itzy-born-to-be-surabaya',
                'description' => 'Pertunjukan live stage ITZY dengan band pengiring dan tata koreografi dinamis di Surabaya.',
                'poster' => 'itzy.jpg', 'event_date' => '2027-01-30', 'start_time' => '19:00', 'end_time' => '21:45',
                'venue' => 'Grand City Convention Hall, Surabaya', 'address' => 'Jl. Walikota Mustajab, Surabaya', 'is_popular' => 0,
                'tickets' => [
                    ['Silver Seating', 1100000, 500, 290],
                    ['Gold Festival', 1950000, 600, 410],
                    ['MIDZY VIP', 2900000, 150, 110],
                ],
            ],
            [
                'organizer_id' => 2, 'category_id' => 2,
                'event_name' => 'TWICE: READY TO BE Special Fan Concert',
                'slug' => 'twice-ready-to-be-special',
                'description' => 'Fan concert penuh keceriaan bersama 9 member TWICE dengan sesi interaksi dan encore medley.',
                'poster' => 'twice.jpg', 'event_date' => '2027-02-06', 'start_time' => '18:30', 'end_time' => '21:45',
                'venue' => 'Jakarta International Stadium (JIS)', 'address' => 'Tanjung Priok, Jakarta Utara', 'is_popular' => 0,
                'tickets' => [
                    ['Yellow Tribune', 1250000, 900, 510],
                    ['Pink Standing', 2350000, 800, 540],
                    ['ONCE VIP Soundcheck', 3450000, 220, 170],
                ],
            ],
            [
                'organizer_id' => 2, 'category_id' => 3,
                'event_name' => 'SEVENTEEN: FOLLOW AGAIN Festival Stage',
                'slug' => 'seventeen-follow-again-jakarta',
                'description' => 'Pertunjukan panggung kolosal SEVENTEEN dengan kembang api festival dan sesi Aju Nice encore.',
                'poster' => 'seventeen.jpg', 'event_date' => '2027-02-13', 'start_time' => '18:00', 'end_time' => '22:00',
                'venue' => 'Stadion Madya GBK, Jakarta', 'address' => 'Senayan, Jakarta Pusat', 'is_popular' => 0,
                'tickets' => [
                    ['CAT 3 Seated', 1300000, 800, 450],
                    ['Carat Zone Standing', 2400000, 900, 630],
                    ['VIP Soundcheck', 3500000, 200, 165],
                ],
            ],
        ];

        foreach ($events as $e) {
            $tickets = $e['tickets'];
            unset($e['tickets']);
            $e['status']     = 'published';
            $e['created_at'] = $now;
            $e['updated_at'] = $now;

            $this->db->table('events')->insert($e);
            $eventId = $this->db->insertID();

            foreach ($tickets as $t) {
                $this->db->table('ticket_categories')->insert([
                    'event_id'      => $eventId,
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
    }
}
