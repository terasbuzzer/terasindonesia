<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Bast;
use App\Models\Client;
use App\Models\DocumentRevision;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedServices();
        $this->seedManagementData();
    }

    private function seedServices(): void
    {
        $catalog = [
            [
                'slug' => 'engagement-boost',
                'tag' => 'Engagement Boost Campaign',
                'name' => 'Digital Amplification Service',
                'platform' => 'Instagram, TikTok, Facebook, X (Twitter), Threads, Shopee',
                'description' => 'Distribusi konten & interaksi memakai akun real user yang tersebar di seluruh Indonesia — bukan bot. Cocok untuk menaikkan engagement, jangkauan, dan kredibilitas konten brand Anda.',
                'packages' => [
                    ['Like / Like on Comment', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000'],
                    ['Komentar (Custom sesuai brief)', 'All Sosial Media', 300000, 'Normal 100 → Rp300.000 · Spesial 1.000 → Rp2.900.000'],
                    ['Save / Favorite', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000'],
                    ['Repost / Share', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000'],
                    ['Story Share', 'All Sosial Media', 300000, 'Normal 100 → Rp300.000 · Spesial 1.000 → Rp2.900.000'],
                    ['Retweet', 'X (Twitter)', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000'],
                    ['Like & Comment', 'All Sosial Media', 500000, 'Normal 100 → Rp500.000 · Spesial 1.000 → Rp4.900.000'],
                    ['Organic Views', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000'],
                ],
            ],
            [
                'slug' => 'trending-x-twitter',
                'tag' => 'Trending X Twitter',
                'name' => 'Trending X Twitter (Opsional)',
                'platform' => 'X (Twitter)',
                'description' => 'Listing Twitter/X dengan jaminan trending minimal Top 10. Setiap akun membuat original tweet, plus laporan lengkap setelah trending tercapai.',
                'packages' => [
                    ['OPSI 1 — Durasi 2 Jam', 'X (Twitter)', 6000000, 'Garansi trending 2 jam. Jumlah tweet menyesuaikan, bisa dikonsultasikan.'],
                    ['OPSI 1 — Durasi 3 Jam', 'X (Twitter)', 8000000, 'Garansi trending 3 jam dengan peluang bertahan lebih lama.'],
                    ['OPSI 1 — Durasi 4 Jam', 'X (Twitter)', 10000000, 'Garansi trending 4 jam, berpotensi bertahan melebihi durasi.'],
                    ['OPSI 2 — Durasi 4–5 Jam', 'X (Twitter)', 15000000, 'Garansi 4 jam, berpotensi bertahan hingga 5 jam. Interaksi tinggi.'],
                ],
            ],
            [
                'slug' => 'viral-boost',
                'tag' => 'Viral Boost Package',
                'name' => 'Viral Boost Package',
                'platform' => 'TikTok, Instagram Reels, Instagram Feed, Thread Meta',
                'description' => 'Paket pertumbuhan semua-in-one: view, komentar, like, share, dan save dalam satu paket per tier dengan target performa terukur.',
                'packages' => [
                    ['Trial', 'TikTok, IG Reels, Thread Meta', 2000000, 'View 20.000–30.000 · Comment 200–300 · Like 700–1.000 · Share 400–500 · Save 100–300'],
                    ['Bronze', 'TikTok, IG Reels, Thread Meta', 4500000, 'View 50.000–60.000 · Comment 500–600 · Like 2.000–2.100 · Share 1.000–1.100 · Save 400–600'],
                    ['Silver', 'TikTok, IG Reels, Thread Meta', 8000000, 'View 100.000–120.000 · Comment 1.000–1.200 · Like 4.000–4.200 · Share 2.000–2.200 · Save 800–1.200'],
                    ['Gold', 'TikTok, IG Reels, Thread Meta', 20000000, 'View 500.000–600.000 · Comment 3.000–3.500 · Like 10.000–10.500 · Share 5.000–5.500 · Save 2.500–3.500'],
                ],
            ],
            [
                'slug' => 'editing-clipper',
                'tag' => 'Video Editing',
                'name' => 'Editing Clipper',
                'platform' => 'TikTok (9:16)',
                'description' => 'Editing video short-form sesuai brief klien — cut, trim, transisi, teks/caption, sinkron beat musik, dalam format TikTok 9:16. Revisi 1× per video.',
                'packages' => [
                    ['Paket 5 Video', 'TikTok (9:16)', 395000, 'Harga per video Rp79.000 · Revisi 1× per video'],
                    ['Paket 10 Video', 'TikTok (9:16)', 780000, 'Harga per video Rp78.000 · Revisi 1× per video'],
                    ['Paket 20 Video', 'TikTok (9:16)', 1540000, 'Harga per video Rp77.000 · Revisi 1× per video'],
                ],
            ],
            [
                'slug' => 'caption-seeding',
                'tag' => 'Caption Seeding',
                'name' => 'Caption Seeding Service',
                'platform' => 'Instagram, TikTok',
                'description' => 'Distribusi caption strategis via jaringan akun terkurasi untuk memperbesar jangkauan dan memaksimalkan potensi viral konten.',
                'packages' => [
                    ['Starter Reach', 'Instagram, TikTok', 300000, 'Target ±10.000 Views · ±6.000 Reach akun unik · report insight'],
                    ['Growth Reach', 'Instagram, TikTok', 800000, 'Target ±35.000 Views · ±20.000 Reach · distribusi multi akun · report insight'],
                    ['Viral Push', 'Instagram, TikTok', 1600000, 'Target ±80.000 Views · ±45.000 Reach · distribusi multi akun · report insight'],
                ],
            ],
            [
                'slug' => 'campaign-clipper',
                'tag' => 'Campaign Clipper',
                'name' => 'Campaign Clipper Network',
                'platform' => 'Instagram Reels, TikTok, YouTube Short',
                'description' => 'Distribusi konten clipper via jaringan 3.100+ SDM (1.500+ talent Facebook & 2 grup WhatsApp).',
                'packages' => [
                    ['Starter Reach', 'TikTok, IG Reels, YouTube Short', 1000000, 'Target ±100.000 Views · report performa melalui insight'],
                    ['Growth Reach', 'TikTok, IG Reels, YouTube Short', 5000000, 'Target ±500.000 Views · report performa melalui insight'],
                    ['Viral Push', 'TikTok, IG Reels, YouTube Short', 10000000, 'Target ±1.000.000 Views · report performa melalui insight'],
                ],
            ],
        ];

        foreach ($catalog as $index => $data) {
            $packages = $data['packages'];
            unset($data['packages']);
            $data['sort_order'] = $index + 1;
            $service = Service::create($data);

            foreach ($packages as $i => $pkg) {
                $service->packages()->create([
                    'name' => $pkg[0],
                    'platform' => $pkg[1],
                    'price' => $pkg[2],
                    'description' => $pkg[3],
                    'sort_order' => $i + 1,
                ]);
            }
        }
    }

    private function seedManagementData(): void
    {
        $client1 = Client::create([
            'company_name' => 'PT Nusantara Digital Kreasi',
            'pic_name' => 'Raka Pratama',
            'email' => 'raka@nusantaradigital.id',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Jend. Sudirman Kav. 52, Jakarta Selatan',
            'notes' => 'Klien corporate campaign Q4 2026.',
            'access_code' => 'DOC-2026-001-TRX892',
            'access_code_generated_at' => now(),
        ]);

        $client2 = Client::create([
            'company_name' => 'CV Kopi Senja Sejahtera',
            'pic_name' => 'Nadia Kusuma',
            'email' => 'nadia@kopisenja.co.id',
            'phone' => '0813-9876-5432',
            'address' => 'Jl. Dago No. 118, Bandung',
            'notes' => 'Brand F&B fokus TikTok & Instagram Reels.',
            'access_code' => 'DOC-2026-002-TRX547',
            'access_code_generated_at' => now(),
        ]);

        $superAdmin = User::create([
            'name' => 'Andi Wijaya',
            'username' => 'superadmin',
            'email' => 'superadmin@terasbuzzer.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Dina Marlina',
            'username' => 'admin',
            'email' => 'admin@terasbuzzer.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $finance = User::create([
            'name' => 'Budi Santoso',
            'username' => 'finance',
            'email' => 'finance@terasbuzzer.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FINANCE,
            'is_active' => true,
        ]);

        $project1 = Project::create([
            'client_id' => $client1->id,
            'code' => 'PRJ-202612-001',
            'name' => 'Grand Launching Aplikasi NusantaraPay',
            'description' => 'Kampanye trending X Twitter, viral boost TikTok, dan distribusi clipper.',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-30',
            'status' => 'active',
            'budget' => 18500000,
        ]);

        $project2 = Project::create([
            'client_id' => $client2->id,
            'code' => 'PRJ-202612-002',
            'name' => 'Promo Akhir Tahun Kopi Senja',
            'description' => 'Produksi 10 video editing clipper dan paket caption seeding.',
            'start_date' => '2026-12-05',
            'end_date' => '2026-12-25',
            'status' => 'completed',
            'budget' => 5500000,
        ]);

        // Invoice 1: Paid
        $inv1 = Invoice::create([
            'invoice_number' => 'INV/TB/202612/0001',
            'client_id' => $client1->id,
            'project_id' => $project1->id,
            'issue_date' => '2026-12-02',
            'due_date' => '2026-12-16',
            'subtotal' => 14000000,
            'discount_amount' => 500000,
            'tax_rate' => 11,
            'tax_amount' => 1485000,
            'total_amount' => 14985000,
            'paid_amount' => 14985000,
            'status' => 'paid',
            'notes' => 'Pembayaran peluncuran tahap 1 kampanye NusantaraPay.',
            'terms' => 'Pembayaran via transfer BCA a.n. Teras Buzzer.',
            'created_by' => $finance->id,
        ]);

        $inv1->items()->createMany([
            ['description' => 'Trending X Twitter — OPSI 1 Durasi 2 Jam', 'unit' => 'Paket', 'quantity' => 1, 'unit_price' => 6000000, 'total' => 6000000, 'sort_order' => 1],
            ['description' => 'Viral Boost Package — Silver', 'unit' => 'Paket', 'quantity' => 1, 'unit_price' => 8000000, 'total' => 8000000, 'sort_order' => 2],
        ]);

        $inv1->payments()->create([
            'amount' => 14985000,
            'payment_date' => '2026-12-05',
            'payment_method' => 'Transfer Bank BCA',
            'reference_number' => 'TRX-BCA-998120',
            'notes' => 'Pelunasan penuh',
            'recorded_by' => $finance->id,
        ]);

        // Invoice 2: Partial payment
        $inv2 = Invoice::create([
            'invoice_number' => 'INV/TB/202612/0002',
            'client_id' => $client1->id,
            'project_id' => $project1->id,
            'issue_date' => '2026-12-15',
            'due_date' => '2026-12-29',
            'subtotal' => 5000000,
            'discount_amount' => 0,
            'tax_rate' => 11,
            'tax_amount' => 550000,
            'total_amount' => 5550000,
            'paid_amount' => 2500000,
            'status' => 'partial',
            'notes' => 'Campaign Clipper Network tahap 2.',
            'terms' => 'DP 50% di muka, pelunasan maksimal 14 hari.',
            'created_by' => $finance->id,
        ]);

        $inv2->items()->create([
            'description' => 'Campaign Clipper Network — Growth Reach',
            'unit' => 'Paket',
            'quantity' => 1,
            'unit_price' => 5000000,
            'total' => 5000000,
            'sort_order' => 1,
        ]);

        $inv2->payments()->create([
            'amount' => 2500000,
            'payment_date' => '2026-12-16',
            'payment_method' => 'Transfer Bank Mandiri',
            'reference_number' => 'TRX-MDR-55120',
            'notes' => 'DP Tahap 1',
            'recorded_by' => $finance->id,
        ]);

        // Invoice 3: Overdue
        $inv3 = Invoice::create([
            'invoice_number' => 'INV/TB/202612/0003',
            'client_id' => $client2->id,
            'project_id' => $project2->id,
            'issue_date' => '2026-12-06',
            'due_date' => '2026-12-18',
            'subtotal' => 1580000,
            'discount_amount' => 0,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'total_amount' => 1580000,
            'paid_amount' => 0,
            'status' => 'overdue',
            'notes' => 'Tagihan produksi video & caption seeding Kopi Senja.',
            'terms' => 'Jatuh tempo 12 hari setelah terbit.',
            'created_by' => $admin->id,
        ]);

        $inv3->items()->createMany([
            ['description' => 'Editing Clipper — Paket 10 Video', 'unit' => 'Paket', 'quantity' => 1, 'unit_price' => 780000, 'total' => 780000, 'sort_order' => 1],
            ['description' => 'Caption Seeding — Growth Reach', 'unit' => 'Paket', 'quantity' => 1, 'unit_price' => 800000, 'total' => 800000, 'sort_order' => 2],
        ]);

        // BAST 1
        $bast1 = Bast::create([
            'bast_number' => 'BAST/TB/202612/0001',
            'client_id' => $client1->id,
            'project_id' => $project1->id,
            'invoice_id' => $inv1->id,
            'handover_date' => '2026-12-20',
            'first_party_name' => 'Dina Marlina',
            'first_party_position' => 'Project Manager',
            'first_party_company' => 'Teras Buzzer',
            'second_party_name' => 'Raka Pratama',
            'second_party_position' => 'Head of Marketing',
            'second_party_company' => 'PT Nusantara Digital Kreasi',
            'summary' => 'Serah terima hasil eksekusi campaign Trending X Twitter & Viral Boost Silver beserta laporan performa lengkap.',
            'condition_status' => 'baik',
            'notes' => 'Seluruh target KPI tercapai sesuai brief.',
            'status' => 'submitted',
            'created_by' => $admin->id,
        ]);

        $bast1->items()->createMany([
            ['item_name' => 'Campaign Trending X Twitter (2 Jam)', 'specification' => 'Top 5 Indonesia + Laporan Tweet & Insight', 'quantity' => 1, 'unit' => 'Paket', 'condition' => 'Baik & Sesuai', 'sort_order' => 1],
            ['item_name' => 'Viral Boost Package Silver', 'specification' => '115.000+ Views, 1.100+ Komentar Real User', 'quantity' => 1, 'unit' => 'Paket', 'condition' => 'Baik & Sesuai', 'sort_order' => 2],
        ]);

        DocumentRevision::create([
            'document_type' => 'invoice',
            'document_id' => $inv1->id,
            'action' => 'created',
            'summary' => 'Invoice dibuat dan ditandai lunas oleh Finance.',
            'user_id' => $finance->id,
            'created_at' => now()->subDays(5),
        ]);

        DocumentRevision::create([
            'document_type' => 'bast',
            'document_id' => $bast1->id,
            'action' => 'created',
            'summary' => 'BAST dibuat dari proyek Grand Launching Aplikasi NusantaraPay.',
            'user_id' => $admin->id,
            'created_at' => now()->subDays(2),
        ]);

        ActivityLog::create([
            'user_id' => $superAdmin->id,
            'action' => 'seed',
            'module' => 'System',
            'description' => 'Inisialisasi data demo Sistem Invoice & BAST Teras Buzzer.',
            'ip_address' => '127.0.0.1',
            'created_at' => now(),
        ]);
    }
}
