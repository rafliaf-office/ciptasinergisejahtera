<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index() 
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera',
        ];
        return inertia_view('home', $data);
    }

    public function about_us()
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera - Tentang Kami'
        ];
        return inertia_view('about_us', $data);
    }

    public function support()
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera - Pusat Bantuan & Layanan'
        ];
        return inertia_view('support', $data);
    }

    public function contact_submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'category' => 'required|string|max:100',
            'container_no' => 'nullable|string|max:50',
            'message' => 'required|string|max:2000',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda telah berhasil dikirim. Tim Layanan PT CSS akan segera menghubungi Anda!'
            ]);
        }

        return redirect()->route('support')->with('success', 'Pesan Anda telah berhasil dikirim! Tim Layanan PT CSS akan segera menghubungi Anda.');
    }

    public function career()
    {
        $positions = [
            [
                'id' => 'yard-planner',
                'title' => 'Yard Planner & Dispatcher',
                'department' => 'Operasional Depo',
                'department_id' => 'ops',
                'type' => 'Full Time',
                'location' => 'Surabaya (Depo Margomulyo)',
                'experience' => '3 - 5 Tahun Pengalaman',
                'education' => 'Min. D3 / S1 Logistik / Teknik',
                'salary_range' => 'Rp 7.000.000 - Rp 10.500.000',
                'badge' => 'Urgent Hiring',
                'badge_color' => 'bg-rose-50 text-rose-700 border-rose-200',
                'icon' => 'fa-cubes',
                'description' => 'Bertanggung jawab atas perencanaan penumpukan kontainer (yard planning), alokasi slot di Blok A s/d M, optimasi pergerakan unit Reach Stacker, serta kelancaran arus traffic trailer di area depo.',
                'responsibilities' => [
                    'Menyusun rencana penumpukan (stacking plan) petikemas 20ft & 40ft (Dry, High Cube, Reefer, Open Top) di Blok A s/d M secara efisien dan aman.',
                    'Mengatur alur pergerakan unit Reach Stacker dan Heavy Forklift untuk meminimalkan waktu shifting kontainer.',
                    'Berkoordinasi dengan tim Gate dan Customer Service terkait alokasi kontainer receiving dan delivery order.',
                    'Memantau kapasitas yard dan status kontainer (Available, Damage, On-Hold, Custom Block) melalui Smart Yard System.',
                    'Membuat laporan utilisasi yard dan produktivitas alat berat secara berkala.'
                ],
                'requirements' => [
                    'Pendidikan minimal D3 / S1 Manajemen Logistik, Transportasi Laut, Teknik Industri, atau jurusan relevan.',
                    'Pengalaman kerja minimal 2-3 tahun sebagai Yard Planner / Dispatcher di Depo Petikemas atau Terminal Pelabuhan.',
                    'Memahami kode ISO container, klasifikasi tier, row, bay, dan standar keselamatan penumpukan.',
                    'Familiar dengan aplikasi Container Yard Management System (TOS/YMS) dan mahir komputer.',
                    'Mampu bekerja di bawah ritme dinamis dengan jadwal shift operasional depo.',
                    'Memiliki jiwa kepemimpinan dan komunikasi yang efektif.'
                ],
                'benefits' => [
                    'Gaji Pokok & Tunjangan Jabatan',
                    'BPJS Kesehatan & Ketenagakerjaan Lengkap',
                    'Insentif Shift & Lembur Transparan',
                    'Jenjang Karir Terbuka & Pelatihan Sertifikasi TOS/Logistik'
                ]
            ],
            [
                'id' => 'container-inspector',
                'title' => 'Container Inspector & Tally (IICL)',
                'department' => 'Maintenance & Repair (M&R)',
                'department_id' => 'mnr',
                'type' => 'Full Time',
                'location' => 'Surabaya (Gate Depo)',
                'experience' => '1 - 3 Tahun Pengalaman',
                'education' => 'Min. SMA / SMK / D3 Teknik',
                'salary_range' => 'Rp 5.200.000 - Rp 7.500.000',
                'badge' => 'Posisi Kunci',
                'badge_color' => 'bg-amber-50 text-amber-700 border-amber-200',
                'icon' => 'fa-clipboard-check',
                'description' => 'Melakukan inspeksi fisik kelayakan kondisi kontainer di Gate-In dan Gate-Out berdasarkan standar internasional (IICL / Cargo Worthy), pembuatan EIR, dan estimasi kerusakan.',
                'responsibilities' => [
                    'Melakukan survey visual 7 titik pemeriksaan kontainer saat Gate-In dan Gate-Out.',
                    'Mencatat nomor kontainer, nomor segel (seal), kondisi dinding panel, lantai kayu, atap, dan pintu pada Equipment Interchange Receipt (EIR).',
                    'Menentukan grading kondisi kontainer (Grade A/Food Grade, Grade B/Cargo Worthy, Grade C/Rough Cargo, Damage).',
                    'Menyusun estimasi biaya perbaikan (Damage Estimation) sesuai standar IICL dan tarif perbaikan pelayaran.',
                    'Mengunggah data inspeksi dan foto dokumentasi kerusakan ke sistem depo secara real-time.'
                ],
                'requirements' => [
                    'Pendidikan minimal SMK Teknik Mesin / Otomotif / Pelayaran atau D3 Teknik.',
                    'Memiliki sertifikasi IICL (Institute of International Container Lessors) menjadi nilai tambah utama.',
                    'Pengalaman minimal 1 tahun di bidang inspeksi / tally kontainer di depo petikemas.',
                    'Memahami istilah teknis kerusakan kontainer (dent, bend, hole, cut, broken floor, rusted).',
                    'Cekatan, teliti, jujur, memiliki integritas tinggi, dan tidak buta warna.',
                    'Bersedia bekerja dalam sistem shift di lapangan.'
                ],
                'benefits' => [
                    'Gaji Pokok & Tunjangan Lapangan',
                    'Tunjangan Sertifikasi Keahlian IICL',
                    'BPJS Kesehatan & Ketenagakerjaan',
                    'Seragam & APD Lengkap Standar Maritim'
                ]
            ],
            [
                'id' => 'reach-stacker-operator',
                'title' => 'Operator Reach Stacker / Alat Berat',
                'department' => 'Operasional Depo',
                'department_id' => 'ops',
                'type' => 'Full Time',
                'location' => 'Surabaya (Container Yard)',
                'experience' => 'Min. 2 Tahun Pengalaman',
                'education' => 'SMA / SMK Sederajat',
                'salary_range' => 'Rp 6.000.000 - Rp 8.800.000',
                'badge' => 'SIO Wajib Aktif',
                'badge_color' => 'bg-blue-50 text-blue-700 border-blue-200',
                'icon' => 'fa-truck-ramp-box',
                'description' => 'Mengoperasikan unit Reach Stacker dan Heavy Forklift kapasitas 45 Ton untuk aktivitas lift-on lift-off petikemas ke truk trailer dan penataan stack blok depo.',
                'responsibilities' => [
                    'Mengoperasikan alat berat Reach Stacker / Heavy Forklift untuk bongkar muat kontainer (20ft, 40ft, Empty & Full).',
                    'Menumpuk kontainer sesuai panduan Yard Planner hingga Tier 5 dengan aman.',
                    'Melakukan checklist harian P2H (Pemeriksaan & Perawatan Harian) pada unit alat berat sebelum dan sesudah beroperasi.',
                    'Menjaga keselamatan kerja kru tally dan driver trailer di area radius kerja alat berat (Zero Accident).',
                    'Melaporkan indikasi kelainan teknis mesin, hidrolik, atau spreader kepada tim maintenance.'
                ],
                'requirements' => [
                    'Wajib memiliki SIO (Surat Izin Operator) Depnaker aktif untuk Crane / Reach Stacker / Forklift >25 Ton.',
                    'Memiliki SIM B2 Umum yang masih berlaku.',
                    'Pengalaman minimal 2 tahun mengoperasikan Reach Stacker (Kalmar, Konecranes, Sany, Fantuzzi).',
                    'Sehat jasmani, tidak buta warna, dan memiliki ketahanan fisik yang baik di lingkungan lapangan.',
                    'Disiplin tinggi terhadap protokol K3 (Kesehatan dan Keselamatan Kerja).'
                ],
                'benefits' => [
                    'Gaji Pokok & Insentif Ritase / Gerakan',
                    'Tunjangan Skill Operator Alat Berat',
                    'BPJS Kesehatan & Ketenagakerjaan',
                    'Bonus Keselamatan Kerja (Zero Incident Bonus)'
                ]
            ],
            [
                'id' => 'mnr-welder-mechanic',
                'title' => 'Mekanik & Welder Kontainer (M&R)',
                'department' => 'Maintenance & Repair (M&R)',
                'department_id' => 'mnr',
                'type' => 'Full Time',
                'location' => 'Surabaya (Workshop M&R Depo)',
                'experience' => '1 - 3 Tahun Pengalaman',
                'education' => 'SMK Teknik Pengelasan / Mesin',
                'salary_range' => 'Rp 5.000.000 - Rp 7.200.000',
                'badge' => 'Teknik Lapangan',
                'badge_color' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                'icon' => 'fa-wrench',
                'description' => 'Melakukan perbaikan fisik petikemas (welding, cutting, panel patching, floor repair, door gasket replacement) dan perbaikan mekanikal alat kerja depo.',
                'responsibilities' => [
                    'Melaksanakan pekerjaan pengelasan bodi kontainer (corrugated panel, corner post, cross member) menggunakan las SMAW/MIG/MAG.',
                    'Melakukan pelurusan panel plat yang bengkok (straightening) dan pemotongan plat rusak.',
                    'Mengganti panel lantai kayu (plywood flooring) dan pemasangan door gasket / lock rod yang aus.',
                    'Melakukan pengecatan primer anti-karat dan top coat sesuai warna identitas pelayaran (shipping lines).',
                    'Memastikan hasil pekerjaan perbaikan kedap air (weather-tight) dan memenuhi standar perbaikan IICL.'
                ],
                'requirements' => [
                    'Pendidikan SMK jurusan Teknik Pengelasan, Teknik Mesin, atau Fabrikasi Logam.',
                    'Mampu mengoperasikan mesin las listrik SMAW, MIG/CO2, dan alat potong blender oxy-acetylene.',
                    'Memahami teknik perbaikan bodi kontainer besi dan pemahaman dasar standard repair IICL.',
                    'Mampu membaca work order perbaikan dan bekerja secara target waktu.',
                    'Pribadi yang pekerja keras, teliti, dan mengutamakan keselamatan kerja.'
                ],
                'benefits' => [
                    'Gaji Pokok & Uang Lembur Transparan',
                    'Tunjangan Bahaya & APD Lengkap',
                    'BPJS Kesehatan & Ketenagakerjaan',
                    'Insentif Penyelesaian Job Reparasi'
                ]
            ],
            [
                'id' => 'depo-operations-spv',
                'title' => 'Supervisor Operasional Depo',
                'department' => 'Operasional Depo',
                'department_id' => 'ops',
                'type' => 'Full Time',
                'location' => 'Surabaya (Depo Margomulyo)',
                'experience' => '3 - 5 Tahun Pengalaman',
                'education' => 'S1 Manajemen / Logistik / Teknik',
                'salary_range' => 'Rp 9.000.000 - Rp 13.000.000',
                'badge' => 'Leadership',
                'badge_color' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'icon' => 'fa-user-tie',
                'description' => 'Mengawasi keseluruhan alur operasional Gate In/Out, penumpukan yard, produktivitas alat berat, dan kepuasan layanan pelanggan depo 24 jam.',
                'responsibilities' => [
                    'Memimpin, mengatur jadwal shift, dan mengevaluasi kinerja seluruh staf operasional gate, tally, dan operator yard.',
                    'Memastikan target SLA waktu pelayanan trailer (turnaround time) di bawah 20 menit terpenuhi.',
                    'Menjadi narahubung utama dalam menyelesaikan kendala operasional dengan pihak pelayaran, EMKL, dan sopir truk.',
                    'Memastikan kepatuhan terhadap SOP operasional, sistem dokumentasi, dan keselamatan kerja (K3).',
                    'Menyusun laporan kinerja operasional bulanan (KPI yard utilization, equipment downtime, cargo throughput).'
                ],
                'requirements' => [
                    'Pendidikan minimal S1 Logistik, Transportasi Laut, Teknik Industri, atau Manajemen.',
                    'Pengalaman kerja minimal 3 tahun di posisi supervisor/leader operasional depo petikemas atau pelabuhan.',
                    'Kepemimpinan kuat, kemampuan problem-solving cepat, dan komunikasi persuasif.',
                    'Memahami regulasi kepelabuhanan, custom clearance depo, dan sistem IT logistik.',
                    'Bersedia bekerja dinamis dan siap bertindak dalam kondisi operasional darurat.'
                ],
                'benefits' => [
                    'Gaji Pokok & Tunjangan Manajerial',
                    'Asuransi Kesehatan Swasta + BPJS Lengkap',
                    'Bonus Kinerja Tahunan & Tunjangan Mobilitas',
                    'Program Executive Leadership Training'
                ]
            ],
            [
                'id' => 'fullstack-developer',
                'title' => 'Fullstack Web Developer & IT Systems',
                'department' => 'IT & Digital Transformation',
                'department_id' => 'it',
                'type' => 'Full Time / Hybrid',
                'location' => 'Surabaya (Kantor Pusat)',
                'experience' => '2 - 4 Tahun Pengalaman',
                'education' => 'S1 Teknik Informatika / Sistem Informasi',
                'salary_range' => 'Rp 7.500.000 - Rp 12.000.000',
                'badge' => 'IT & Smart Depo',
                'badge_color' => 'bg-purple-50 text-purple-700 border-purple-200',
                'icon' => 'fa-laptop-code',
                'description' => 'Mengembangkan dan merawat Smart Yard Management System, integrasi EDI (CODECO / COARRI) dengan pelayaran internasional, serta modul billing otomatis.',
                'responsibilities' => [
                    'Mengembangkan fitur baru dan optimalisasi performa aplikasi web Smart Yard Management System PT CSS.',
                    'Membangun integrasi data otomatis (EDI / REST API / Webhook) dengan sistem pelayaran dan custom EDIFACT.',
                    'Memelihara infrastruktur database MySQL / PostgreSQL dan server aplikasi di cloud/on-premise.',
                    'Mengembangkan dashboard analitik real-time untuk visualisasi okupansi yard dan pergerakan alat berat.',
                    'Memberikan dukungan teknis level 2 untuk troubleshooting aplikasi operasional depo.'
                ],
                'requirements' => [
                    'Pendidikan S1 Teknik Informatika, Ilmu Komputer, Sistem Informasi, atau bidang terkait.',
                    'Menguasai PHP (Laravel framework) dan JavaScript modern (Vue.js / Alpine.js / Tailwind CSS).',
                    'Pengalaman dengan relational database (MySQL/PostgreSQL), query optimization, dan indexing.',
                    'Memahami konsep REST API, Git version control, dan arsitektur aplikasi scalable.',
                    'Nilai plus: Memahami format EDI maritim (EDIFACT CODECO/COARRI) atau IoT integration.',
                    'Mampu bekerja secara mandiri maupun berkolaborasi dalam tim.'
                ],
                'benefits' => [
                    'Gaji Kompetitif & Fleksibilitas Kerja Hybrid',
                    'Tunjangan Laptop / Perangkat Kerja',
                    'BPJS Kesehatan & Ketenagakerjaan',
                    'Bonus Rilis Proyek & Langganan Course Tech Global'
                ]
            ],
            [
                'id' => 'billing-customer-service',
                'title' => 'Billing & Customer Care Staff',
                'department' => 'Keuangan & Administrasi',
                'department_id' => 'finance',
                'type' => 'Full Time',
                'location' => 'Surabaya',
                'experience' => '1 - 3 Tahun / Fresh Grad',
                'education' => 'D3 / S1 Akuntansi / Manajemen / Komunikasi',
                'salary_range' => 'Rp 4.800.000 - Rp 6.500.000',
                'badge' => 'Customer Care',
                'badge_color' => 'bg-sky-50 text-sky-700 border-sky-200',
                'icon' => 'fa-file-invoice-dollar',
                'description' => 'Melayani pelanggan depo, validasi Delivery Order (DO), perhitungan tarif storage & LOLO, penerbitan invoice dan kuitansi pembayaran resmi.',
                'responsibilities' => [
                    'Melayani kebutuhan konfirmasi administrasi pihak ekspedisi, pelayaran, dan pemilik barang.',
                    'Memvalidasi keabsahan dokumen Delivery Order (DO), SPK, dan Surat Jalan pengeluaran kontainer.',
                    'Menghitung biaya sewa penumpukan (storage tariff), LOLO, cleaning fee, dan biaya perbaikan secara akurat.',
                    'Menerbitkan invoice, nota tagihan, dan bukti pembayaran melalui sistem keuangan terintegrasi.',
                    'Menyusun rekapitulasi harian transaksi gate dan penerimaan kas/transfer depo.'
                ],
                'requirements' => [
                    'Pendidikan D3 / S1 Akuntansi, Manajemen, Administrasi Bisnis, atau Komunikasi.',
                    'Kemampuan komunikasi yang ramah, profesional, dan orientasi pelayanan pelanggan tinggi.',
                    'Mahir mengoperasikan komputer dan Microsoft Excel (fungsi logika, lookup, dan tabel akuntansi).',
                    'Teliti dalam perhitungan angka, disiplin administrasi, dan jujur.',
                    'Fresh graduate yang bersemangat atau berpengalaman di bidang ekspedisi/logistik dipersilakan melamar.'
                ],
                'benefits' => [
                    'Gaji Pokok & Tunjangan Pelayanan',
                    'BPJS Kesehatan & Ketenagakerjaan',
                    'Bonus Kinerja Bulanan',
                    'Pelatihan Customer Experience & Finance Terapan'
                ]
            ],
            [
                'id' => 'k3-hse-officer',
                'title' => 'HSE / K3 & Security Officer Depo',
                'department' => 'K3, HSE & Security',
                'department_id' => 'hse',
                'type' => 'Full Time',
                'location' => 'Surabaya',
                'experience' => '1 - 3 Tahun Pengalaman',
                'education' => 'D3 / S1 K3 / Teknik Lingkungan',
                'salary_range' => 'Rp 5.500.000 - Rp 8.000.000',
                'badge' => 'Safety Officer',
                'badge_color' => 'bg-teal-50 text-teal-700 border-teal-200',
                'icon' => 'fa-shield-halved',
                'description' => 'Mengawal penerapan Sistem Manajemen K3 (SMK3) di area depo, audit keselamatan lapangan, pengawasan APD dan kepatuhan lingkungan hidup.',
                'responsibilities' => [
                    'Memastikan seluruh personil lapangan, operator, dan pengemudi truk mematuhi protokol K3 dan menggunakan APD lengkap.',
                    'Melakukan safety briefing / toolbox meeting rutin sebelum pergantian shift operasional.',
                    'Menginspeksi fasilitas pemadam kebakaran (APAR/Hydrant), rambu keselamatan jalur yard, dan kelayakan alat kerja.',
                    'Melakukan investigasi dan pelaporan jika terjadi insiden / near-miss di area depo serta rencana tindakan korektif.',
                    'Mengelola kepatuhan regulasi lingkungan hidup, penanganan limbah B3 pencucian kontainer, dan keamanan area.'
                ],
                'requirements' => [
                    'Pendidikan D3 / S1 Kesehatan & Keselamatan Kerja (K3), Teknik Lingkungan, atau Teknik.',
                    'Wajib memiliki sertifikat Ahli K3 Umum (AK3U) Kemnaker RI yang masih berlaku.',
                    'Pengalaman minimal 1 tahun sebagai Safety Officer di lingkungan logistik, pelabuhan, konstruksi, atau manufaktur.',
                    'Tegas, komunikatif, memiliki wibawa dalam menegakkan aturan keselamatan, dan berintegritas.',
                    'Memahami standar SMK3, ISO 45001, dan ISO 14001.'
                ],
                'benefits' => [
                    'Gaji Pokok & Tunjangan Profesi K3',
                    'BPJS Kesehatan & Ketenagakerjaan',
                    'Pelatihan Sertifikasi Lanjutan (First Aid, Fire Fighting)',
                    'Insentif Keselamatan Kerja & Fasilitas Medis'
                ]
            ],
            [
                'id' => 'internship-program',
                'title' => 'Program Magang Depo & Logistik 2026',
                'department' => 'Magang / Kampus',
                'department_id' => 'intern',
                'type' => 'Magang (3-6 Bulan)',
                'location' => 'Surabaya',
                'experience' => 'Mahasiswa / Fresh Grad',
                'education' => 'D3 / D4 / S1 (Semester Akhir / Lulusan Baru)',
                'salary_range' => 'Uang Saku Bulanan & Sertifikat',
                'badge' => 'Kampus Merdeka / Magang',
                'badge_color' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'icon' => 'fa-graduation-cap',
                'description' => 'Program magang terstruktur bagi mahasiswa/i yang ingin mendalami industri logistik maritim, rantai pasok depo petikemas, sistem IT modern, dan operasional pelabuhan.',
                'responsibilities' => [
                    'Mendampingi mentor dalam proses operasional harian di departemen terkait (Operasional, IT, M&R, HSE, atau Finance).',
                    'Mempelajari alur fisik dan sistemik pergerakan petikemas dari pelabuhan ke depo dan sebaliknya.',
                    'Membantu penyusunan data operasional, rekapitulasi pelaporan, dan riset perbaikan proses.',
                    'Mengerjakan proyek akhir magang (Final Presentation) bersama bimbingan praktisi ahli PT CSS.'
                ],
                'requirements' => [
                    'Mahasiswa aktif semester 5-8 atau fresh graduate dari jurusan Logistik, Transportasi Laut, Teknik Industri, Teknik Informatika, Akuntansi, atau Manajemen Bisnis.',
                    'IPK minimal 3.00 dari skala 4.00.',
                    'Memiliki motivasi belajar tinggi, rasa ingin tahu yang besar, dan adaptif terhadap lingkungan industri yang dinamis.',
                    'Bersedia magang secara offline di Surabaya selama minimal 3 bulan.'
                ],
                'benefits' => [
                    'Uang Saku Bulanan (Monthly Stipend)',
                    'Sertifikat Magang Resmi PT Cipta Sinergi Sejahtera',
                    'Bimbingan Langsung dari Praktisi Senior',
                    'Peluang Prioritas Rekrutmen Karyawan Tetap'
                ]
            ],
            [
                'id' => 'general-talent-pool',
                'title' => 'General Talent Pool / Lamaran Terbuka',
                'department' => 'Semua Departemen',
                'department_id' => 'all',
                'type' => 'Full Time / Kontrak / Magang',
                'location' => 'Surabaya & Wilayah Kerja PT CSS',
                'experience' => 'Semua Level Pengalaman',
                'education' => 'Semua Jenjang Pendidikan',
                'salary_range' => 'Disesuaikan dengan Posisi',
                'badge' => 'Open Application',
                'badge_color' => 'bg-blue-50 text-blue-700 border-blue-200',
                'icon' => 'fa-id-card',
                'description' => 'Tidak menemukan posisi yang sesuai saat ini? Kirimkan CV dan portofolio Anda ke bank data talenta PT CSS. Tim Talent Acquisition kami akan menghubungi Anda saat lowongan yang relevan dibuka.',
                'responsibilities' => [
                    'Disesuaikan dengan posisi dan kualifikasi yang Anda minati di ekosistem depo petikemas & logistik maritim PT CSS.'
                ],
                'requirements' => [
                    'Memiliki semangat berkarya, dedikasi tinggi, integritas, dan siap menjadi bagian dari keluarga besar PT Cipta Sinergi Sejahtera.'
                ],
                'benefits' => [
                    'Database prioritas pemanggilan saat lowongan dibuka',
                    'Koneksi langsung dengan tim Talent Acquisition PT CSS'
                ]
            ]
        ];

        $departments = [
            'all' => 'Semua Departemen',
            'ops' => 'Operasional Depo',
            'mnr' => 'Maintenance & Repair',
            'it' => 'IT & Digital',
            'finance' => 'Keuangan & Admin',
            'hse' => 'K3, HSE & Security',
            'intern' => 'Program Magang',
        ];

        $departmentCounts = [
            'all' => count($positions),
            'ops' => count(array_filter($positions, fn($p) => $p['department_id'] === 'ops')),
            'mnr' => count(array_filter($positions, fn($p) => $p['department_id'] === 'mnr')),
            'it' => count(array_filter($positions, fn($p) => $p['department_id'] === 'it')),
            'finance' => count(array_filter($positions, fn($p) => $p['department_id'] === 'finance')),
            'hse' => count(array_filter($positions, fn($p) => $p['department_id'] === 'hse')),
            'intern' => count(array_filter($positions, fn($p) => $p['department_id'] === 'intern')),
        ];

        $data = [
            'title' => 'Karir di PT CSS - Cipta Sinergi Sejahtera',
            'positions' => $positions,
            'departments' => $departments,
            'departmentCounts' => $departmentCounts,
        ];

        return inertia_view('career', $data);
    }

    /**
     * Submit Lamaran Pekerjaan
     */
    public function career_apply(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'position' => 'required|string|max:255',
            'department' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string|max:100',
            'experience_level' => 'nullable|string|max:100',
            'education' => 'nullable|string|max:100',
            'major' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'expected_salary' => 'nullable|string|max:100',
            'availability' => 'nullable|string|max:100',
            'portfolio_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'cover_letter' => 'nullable|string|max:3000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $resumePath = $file->storeAs('resumes', $fileName, 'public');
        }

        $application = JobApplication::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'position' => $validated['position'],
            'department' => $validated['department'] ?? null,
            'employment_type' => $validated['employment_type'] ?? 'Full Time',
            'experience_level' => $validated['experience_level'] ?? null,
            'education' => $validated['education'] ?? null,
            'major' => $validated['major'] ?? null,
            'city' => $validated['city'] ?? null,
            'expected_salary' => $validated['expected_salary'] ?? null,
            'availability' => $validated['availability'] ?? null,
            'resume_path' => $resumePath,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'status' => 'pending',
        ]);

        $successMsg = 'Lamaran Anda untuk posisi "' . $validated['position'] . '" telah berhasil kami terima! Tim Talent Acquisition PT CSS akan melakukan review berkas dan menghubungi Anda melalui WhatsApp / Email.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'application_id' => $application->id
            ]);
        }

        return redirect()->route('career')->with('success', $successMsg);
    }

    /**
     * Halaman Publik Berita & Informasi Terkini
     */
    public function news(Request $request)
    {
        $search = $request->query('q');
        $selectedCategory = $request->query('category', 'all');
        $sort = $request->query('sort', 'latest');

        // Query dasar berita published
        $query = News::published();

        // Filter pencarian
        if (!empty($search)) {
            $query->search($search);
        }

        // Filter kategori
        if (!empty($selectedCategory) && $selectedCategory !== 'all') {
            $query->where('category', $selectedCategory);
        }

        // Pengurutan
        if ($sort === 'popular') {
            $query->orderBy('views_count', 'desc')->orderBy('published_at', 'desc');
        } elseif ($sort === 'oldest') {
            $query->orderBy('published_at', 'asc');
        } else {
            $query->orderBy('published_at', 'desc');
        }

        // Berita Utama (Featured) jika ada, dan tidak sedang search spesifik
        $featuredNews = null;
        if (empty($search) && ($selectedCategory === 'all' || empty($selectedCategory))) {
            $featuredNews = News::published()->featured()->latest('published_at')->first();
            if (!$featuredNews) {
                $featuredNews = News::published()->latest('published_at')->first();
            }
        }

        // Jangan sertakan featuredNews di grid utama jika featuredNews sedang ditampilkan di banner atas
        if ($featuredNews && empty($search) && ($selectedCategory === 'all' || empty($selectedCategory))) {
            $articlesQuery = clone $query;
            $articles = $articlesQuery->where('id', '!=', $featuredNews->id)->paginate(6)->withQueryString();
        } else {
            $articles = $query->paginate(6)->withQueryString();
        }

        // Data Kategori & Jumlah
        $categories = [
            'all' => 'Semua Kategori',
            'Operasional' => 'Operasional Depo',
            'Pengumuman' => 'Pengumuman Resmi',
            'Teknologi' => 'Teknologi & Sistem',
            'CSR & Acara' => 'CSR & Acara',
            'Panduan' => 'Panduan & SOP',
        ];

        $categoryCounts = [
            'all' => News::published()->count(),
            'Operasional' => News::published()->where('category', 'Operasional')->count(),
            'Pengumuman' => News::published()->where('category', 'Pengumuman')->count(),
            'Teknologi' => News::published()->where('category', 'Teknologi')->count(),
            'CSR & Acara' => News::published()->where('category', 'CSR & Acara')->count(),
            'Panduan' => News::published()->where('category', 'Panduan')->count(),
        ];

        // Sidebar Widget: Berita Terpopuler
        $popularNews = News::published()
            ->orderBy('views_count', 'desc')
            ->take(4)
            ->get();

        // Sidebar Widget: Pengumuman Terkini
        $recentAnnouncements = News::published()
            ->where('category', 'Pengumuman')
            ->latest('published_at')
            ->take(3)
            ->get();

        $data = [
            'title' => 'Berita & Informasi Terkini - PT Cipta Sinergi Sejahtera',
            'featuredNews' => $featuredNews,
            'articles' => $articles,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'sort' => $sort,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'popularNews' => $popularNews,
            'recentAnnouncements' => $recentAnnouncements,
            'totalPublished' => $categoryCounts['all'],
        ];

        return inertia_view('news', $data);
    }

    /**
     * Halaman Detail / Baca Artikel Berita Lengkap
     */
    public function news_detail($slug)
    {
        $article = News::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment view count sekali per session
        $viewedSessionKey = 'viewed_news_' . $article->id;
        if (!session()->has($viewedSessionKey)) {
            $article->increment('views_count');
            session()->put($viewedSessionKey, true);
        }

        // Artikel Terkait
        $relatedArticles = News::published()
            ->where('id', '!=', $article->id)
            ->where(function ($q) use ($article) {
                $q->where('category', $article->category)
                  ->orWhere('is_featured', true);
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        // Berita Populer untuk Sidebar
        $popularNews = News::published()
            ->where('id', '!=', $article->id)
            ->orderBy('views_count', 'desc')
            ->take(4)
            ->get();

        $data = [
            'title' => $article->title . ' - PT Cipta Sinergi Sejahtera',
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'popularNews' => $popularNews,
        ];

        return inertia_view('news_detail', $data);
    }
}
