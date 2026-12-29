<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'PT Cipta Sinergi Sejahtera Luncurkan Sistem Smart Gate 2.0 untuk Percepat Alur Receiving & Delivery Petikemas',
                'slug' => 'peluncuran-sistem-smart-gate-2-0-depo-css',
                'category' => 'Teknologi',
                'summary' => 'Implementasi teknologi Optical Character Recognition (OCR), timbangan digital otomatis, dan integrasi API instan memangkas waktu tunggu gate truk hingga 65% di Depo Surabaya.',
                'content' => '<p class="lead">PT Cipta Sinergi Sejahtera (CSS) resmi mengoperasikan sistem <strong>Smart Gate 2.0</strong> di terminal depo utama Surabaya per 1 Oktober 2026. Inovasi digital ini dirancang khusus untuk mengoptimalkan turnaround time armada truk kontainer serta meningkatkan transparansi status petikemas secara realtime.</p>
                
                <h3>Integrasi OCR Otomatis & EIR Digital</h3>
                <p>Melalui integrasi kamera <em>Optical Character Recognition (OCR)</em> beresolusi tinggi, setiap nomor kontainer, nomor polisi truk, dan segel pengaman (seal) akan dipindai secara otomatis saat memasuki portal gate. Pengemudi truk kini tidak perlu lagi turun menyerahkan dokumen fisik, melainkan cukup memindai QR Code Surat Jalan / Booking ID melalui smartphone atau kios anjungan mandiri.</p>

                <blockquote>
                "Transformasi digital menuju Smart Depo 4.0 adalah komitmen nyata PT CSS untuk memberikan standar layanan pelabuhan dan logistik kelas dunia. Dengan Smart Gate 2.0, dwell time di pintu gerbang depo terpangkas dari rata-rata 12 menit menjadi di bawah 4 menit."
                <cite>— Direktur Operasional & IT PT Cipta Sinergi Sejahtera</cite>
                </blockquote>

                <h3>Keunggulan Utama Smart Gate 2.0:</h3>
                <ul>
                    <li><strong>Pemeriksaan Fisik Cepat:</strong> Kamera 360 derajat merekam kondisi 6 sisi kontainer saat truk melintas untuk inspeksi otomatis.</li>
                    <li><strong>EIR Instan (Electronic Interchange Receipt):</strong> Berita acara serah terima langsung terbit ke sistem customer portal dan dikirim via WhatsApp/Email.</li>
                    <li><strong>Sinkronisasi Yard Planning:</strong> Posisi slot penumpukan (Blok, Row, Slot, Tier) langsung diarahkan ke tablet operator Reach Stacker secara wireless.</li>
                </ul>

                <p>Sistem ini sudah terhubung penuh dengan platform Customer Portal PT CSS sehingga para pemilik kargo, shipping lines, dan forwarder dapat memantau pergerakan peti kemas mereka dalam hitungan detik.</p>',
                'thumbnail' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Tim Humas & Komunikasi PT CSS',
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 1248,
                'tags' => 'Smart Gate, Digital Depo, OCR, Inovasi, Surabaya',
                'read_time' => '4 min baca',
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Penambahan 4 Unit Reach Stacker Kalmar Generasi Terbaru untuk Perkuat Kapasitas Bongkar Muat Yard',
                'slug' => 'penambahan-4-unit-reach-stacker-kalmar-terbaru',
                'category' => 'Operasional',
                'summary' => 'Investasi armada alat berat modern dengan teknologi eco-drive berkapasitas angkat 45 ton siap mendongkrak kapasitas handling harian depo hingga 1.500 TEUs.',
                'content' => '<p>Guna mengantisipasi lonjakan arus peti kemas ekspor-impor dan domestik di kuartal akhir tahun, PT Cipta Sinergi Sejahtera resmi mendatangkan 4 (empat) unit <strong>Reach Stacker Kalmar Gloria 45 Ton</strong> generasi terkini.</p>
                
                <h3>Spesifikasi & Keunggulan Armada Baru</h3>
                <p>Armada baru ini dilengkapi fitur <em>EcoDrive Hybrid</em> yang mampu menekan konsumsi bahan bakar hingga 20% sekaligus meminimalisir emisi karbon di area penumpukan (yard). Selain itu, sistem sensor keselamatan berbasis radar aktif mencegah blind-spot insiden di antara lorong blok kontainer.</p>

                <p>Dengan hadirnya tambahan armada ini, total alat berat operasional di Depo PT CSS kini mencapai:</p>
                <ul>
                    <li>12 Unit Reach Stacker 45 Ton (Kalmar & Konecranes)</li>
                    <li>4 Unit Side Loader untuk Empty Container Stacking hingga Tier 6</li>
                    <li>8 Unit Forklift Heavy Duty 10 - 16 Ton</li>
                    <li>15 Unit Head Truck & Chassis Internal Depo</li>
                </ul>

                <p>Langkah ini memastikan bahwa proses <em>loading/unloading</em> petikemas di blok A hingga M tetap berjalan lancar tanpa antrean armada di jam-jam sibuk.</p>',
                'thumbnail' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Divisi Operasional Yard',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 875,
                'tags' => 'Reach Stacker, Operasional, Alat Berat, Kapasitas Yard',
                'read_time' => '3 min baca',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Pengumuman Penyesuaian Jam Layanan Operasional Depo & Customer Support Selama Hari Libur Nasional',
                'slug' => 'pengumuman-jam-layanan-operasional-libur-nasional',
                'category' => 'Pengumuman',
                'summary' => 'Informasi operasional 24/7 untuk Gate In/Out, layanan survey perbaikan kontainer, dan bantuan administrasi billing selama periode libur nasional.',
                'content' => '<p>Yth. Seluruh Pelanggan, Mitra Shipping Lines, dan Rekan Logistik PT Cipta Sinergi Sejahtera,</p>
                
                <p>Dalam rangka menyambut hari libur nasional mendatang, manajemen PT CSS menyampaikan jadwal operasional dan prosedur pelayanan khusus sebagai berikut:</p>

                <h3>1. Operasional Gate & Yard Petikemas</h3>
                <p>Layanan <strong>Gate-In (Receiving) dan Gate-Out (Delivery) TETAP BEROPERASI 24 JAM PENUH</strong> tanpa henti dengan sistem shift regu kerja yang telah disiagakan.</p>

                <h3>2. Survey & Repair Depo Workshop</h3>
                <p>Layanan inspeksi IICL, pencucian peti kemas (washing bay), dan perbaikan fisik berjalan normal pada pukul 08:00 - 17:00 WIB.</p>

                <h3>3. Layanan Administrasi & Billing Finance</h3>
                <p>Penerbitan faktur pajak dan konfirmasi pembayaran manual akan dilayani secara online melalui Customer Portal dan WhatsApp Helpdesk Piket di nomor <strong>0812-3456-7890</strong>.</p>

                <p>Kami menghimbau para mitra untuk dapat mengajukan <em>Delivery Order (DO)</em> dan jadwal rencana penarikan kontainer lebih awal guna kelancaran bersama. Terima kasih atas kepercayaan Anda bermitra dengan PT Cipta Sinergi Sejahtera.</p>',
                'thumbnail' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Sekretariat Perusahaan PT CSS',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 1520,
                'tags' => 'Pengumuman, Jadwal Operasional, Libur Nasional, Info Depo',
                'read_time' => '2 min baca',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'PT CSS Berhasil Meraih Sertifikasi Mutu ISO 9001:2015 dan Keselamatan Kerja ISO 45001:2018',
                'slug' => 'pt-css-raih-sertifikasi-iso-9001-dan-iso-45001',
                'category' => 'Pengumuman',
                'summary' => 'Pencapaian akreditasi internasional ini menegaskan standar manajemen mutu depo logistik serta kepatuhan ketat terhadap aspek Kesehatan & Keselamatan Kerja (K3).',
                'content' => '<p>Setelah melalui rangkaian audit komprehensif oleh badan sertifikasi independen internasional, <strong>PT Cipta Sinergi Sejahtera</strong> secara resmi dianugerahi dua sertifikasi prestisius:</p>
                
                <ol>
                    <li><strong>ISO 9001:2015</strong> — Sistem Manajemen Mutu Layanan Depo Petikemas, Pergudangan Terpadu, dan Jasa Logistik.</li>
                    <li><strong>ISO 45001:2018</strong> — Sistem Manajemen Keselamatan dan Kesehatan Kerja (K3) Lingkungan Terminal Depo.</li>
                </ol>

                <p>Pencapaian ini membuktikan dedikasi seluruh jajaran manajemen dan staf lapangan dalam menerapkan SOP ketat, keselamatan kerja zero-accident, serta kepuasan pelanggan yang berkesinambungan.</p>

                <p>"Sertifikasi ini bukan sekadar piagam di dinding, melainkan budaya kerja harian kami untuk selalu mengedepankan integritas, ketepatan data kontainer, dan keamanan setiap pekerja serta armada mitra," ungkap Managing Director PT CSS.</p>',
                'thumbnail' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Divisi Quality Assurance & HSE',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 640,
                'tags' => 'ISO 9001, ISO 45001, Sertifikasi, Mutu, K3',
                'read_time' => '3 min baca',
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Aksi Lingkungan "Green Depo & Eco Yard": Penanaman 1.000 Bibit Pohon & Penerapan Solar Panel',
                'slug' => 'program-csr-green-depo-dan-eco-yard-pt-css',
                'category' => 'CSR & Acara',
                'summary' => 'Langkah nyata perusahaan dalam mendukung dekarbonisasi industri logistik maritim melalui energi surya terbarukan dan area penyangga hijau di sekitar depo.',
                'content' => '<p>Sebagai wujud tanggung jawab sosial dan lingkungan (TJSL), PT Cipta Sinergi Sejahtera menyelenggarakan inisiatif bertajuk <strong>"Green Depo & Eco Yard 2026"</strong>.</p>
                
                <h3>Pemasangan Rooftop Solar Panel di Gudang Utama</h3>
                <p>PT CSS telah merampungkan instalasi panel surya atap berkapasitas 150 kWp di gedung Warehouse A & B. Energi listrik yang dihasilkan mencukupi lebih dari 40% kebutuhan daya kantor operasional, penerangan lampu sorot tower yard malam hari, dan stasiun pengisian kendaraan operasional listrik.</p>

                <h3>Sabuk Hijau & Pengelolaan Limbah Terpadu</h3>
                <p>Selain energi terbarukan, manajemen bersama warga sekitar depo menanam 1.000 pohon trembesi dan mahoni di sepanjang batas perimeter depo sebagai peredam debu alami dan peneduh lingkungan. PT CSS juga memperbarui instalasi pengolahan air limbah (IPAL) di area Container Washing Bay agar air cucian disaring dan dapat digunakan kembali (zero run-off pollution).</p>',
                'thumbnail' => 'https://images.unsplash.com/photo-1511556532299-8f662fc26c06?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Tim CSR PT CSS Peduli',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 480,
                'tags' => 'CSR, Lingkungan, Green Logistics, Solar Panel, Sustainability',
                'read_time' => '3 min baca',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Panduan Standar Kelayakan Petikemas IICL-5, Alur Survey Depo, dan Tata Cara Pengajuan Surat Jalan EIR',
                'slug' => 'panduan-standar-kelayakan-petikemas-iicl5-dan-eir',
                'category' => 'Panduan',
                'summary' => 'Edukasi praktis bagi transporter, surveyor kapal, dan pengguna jasa mengenai kriteria petikemas layak muat (Cargo Worthy / CW), kriteria food grade, dan pengurusan administrasi.',
                'content' => '<p>Memahami standar fisik peti kemas sangat penting untuk mencegah kerusakan kargo selama pelayaran laut maupun transportasi darat. PT Cipta Sinergi Sejahtera merilis panduan ringkas standar penilaian IICL-5 yang diterapkan di Depo CSS.</p>

                <h3>Kriteria Penilaian Kontainer di Depo:</h3>
                <ul>
                    <li><strong>Grade A (Food Grade / Clean Dry):</strong> Dinding dan lantai bebas noda oli/bau, kedap air & cahaya (light-tight), cocok untuk komoditas pangan, farmasi, dan elektronik presisi.</li>
                    <li><strong>Grade B (Cargo Worthy / CW):</strong> Memiliki goresan atau penyok minor yang memenuhi toleransi IICL-5, struktur kokoh dan kedap cuaca untuk kargo umum (general cargo).</li>
                    <li><strong>Grade C (WWT - Wind & Water Tight):</strong> Kedap air namun memiliki perbaikan terdahulu, umum digunakan untuk penyimpanan statis atau angkutan lokal.</li>
                    <li><strong>Damaged / Repair Required:</strong> Petikemas yang memerlukan perbaikan (welding, panel patching, corner casting replace, gasket door renewal) sebelum dapat dirilis kembali.</li>
                </ul>

                <h3>Alur Cepat Pengurusan EIR di Portal Depo CSS:</h3>
                <ol>
                    <li>Daftarkan akun perusahaan transporter di Customer Portal PT CSS.</li>
                    <li>Unggah Delivery Order (DO) valid dari pelayaran.</li>
                    <li>Pilih slot kedatangan truk dan dapatkan QR Code Akses Gate.</li>
                    <li>Truk tiba di Gate In, inspeksi otomatis, dan kontainer ditempatkan di blok yang telah dialokasikan.</li>
                </ol>',
                'thumbnail' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Tim Technical & Survey Depo',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 920,
                'tags' => 'Panduan, Standar IICL, EIR, Cargo Worthy, Food Grade',
                'read_time' => '5 min baca',
                'published_at' => now()->subDays(14),
            ],
        ];

        foreach ($articles as $art) {
            News::updateOrCreate(
                ['slug' => $art['slug']],
                $art
            );
        }
    }
}
