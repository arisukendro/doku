<?php

namespace Modules\Dokumentasi\Controllers;

use Modules\Core\Controllers\BaseController;

class Dokumentasi extends BaseController
{
    public function index()
    {
        $moduleInventories = $this->buildModuleInventories();
        $summary = $this->buildInventorySummary($moduleInventories);

        return view('Modules\Dokumentasi\Views\index', [
            'title' => 'Dokumentasi Aplikasi',
            'lisensiAplikasi' => $this->readAppLicenseText(),
            'inventories' => $moduleInventories,
            'moduleGuides' => $this->getModuleGuides(),
            'featureGuides' => $this->getFeatureGuides(),
            'operationalManuals' => $this->getOperationalManuals(),
            'lastUpdateDokumentasi' => $this->getDocumentationLastUpdate(),
            'summary' => $summary,
        ]);
    }

    private function readAppLicenseText(): string
    {
        $licensePath = ROOTPATH . 'Pernyataan Lisensi dan Tanggung Jawab.txt';
        if (!is_file($licensePath)) {
            return 'Lisensi aplikasi tidak ditemukan di server.';
        }

        $content = trim((string) file_get_contents($licensePath));
        return $content !== '' ? $content : 'File lisensi tersedia, tetapi kontennya kosong.';
    }

    private function buildModuleInventories(): array
    {
        $baseDir = ROOTPATH . 'modules';
        if (!is_dir($baseDir)) {
            return [];
        }

        $items = [];
        $dirs = scandir($baseDir) ?: [];
        foreach ($dirs as $dir) {
            if ($dir === '.' || $dir === '..') {
                continue;
            }

            $modulePath = $baseDir . DIRECTORY_SEPARATOR . $dir;
            if (!is_dir($modulePath)) {
                continue;
            }

            $routeFile = $modulePath . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'Routes.php';
            $routeSummary = $this->buildRouteSummary($routeFile);

            $items[] = [
                'name' => $dir,
                'controllers' => $this->countFilesInDir($modulePath . DIRECTORY_SEPARATOR . 'Controllers'),
                'models' => $this->countFilesInDir($modulePath . DIRECTORY_SEPARATOR . 'Models'),
                'views' => $this->countFilesInDir($modulePath . DIRECTORY_SEPARATOR . 'Views'),
                'services' => $this->countFilesInDir($modulePath . DIRECTORY_SEPARATOR . 'Services'),
                'libraries' => $this->countFilesInDir($modulePath . DIRECTORY_SEPARATOR . 'Libraries'),
                'helpers' => $this->countFilesInDir($modulePath . DIRECTORY_SEPARATOR . 'Helpers'),
                'endpoint_count' => $routeSummary['endpoint_count'],
                'route_prefixes' => $routeSummary['prefixes'],
                'route_examples' => $routeSummary['examples'],
                'uses_auth_filter' => $routeSummary['uses_auth_filter'],
            ];
        }

        usort($items, static fn(array $a, array $b): int => strcmp($a['name'], $b['name']));
        return $items;
    }

    private function countFilesInDir(string $dir): int
    {
        if (!is_dir($dir)) {
            return 0;
        }

        $count = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $count++;
            }
        }

        return $count;
    }

    private function buildRouteSummary(string $routeFile): array
    {
        if (!is_file($routeFile)) {
            return [
                'endpoint_count' => 0,
                'prefixes' => [],
                'examples' => [],
                'uses_auth_filter' => false,
            ];
        }

        $content = (string) file_get_contents($routeFile);
        $usesAuthFilter = stripos($content, "'filter' => 'auth'") !== false
            || stripos($content, '"filter" => "auth"') !== false;

        preg_match_all('/\$routes->group\(\s*[\'"]([^\'"]*)[\'"]/', $content, $groupMatches);
        $prefixes = array_values(array_unique(array_filter(array_map('trim', $groupMatches[1] ?? []), static fn(string $v): bool => $v !== '')));

        preg_match_all('/\$routes->(?:get|post|put|delete|patch|match|add|GET|POST|PUT|DELETE|PATCH)\(\s*[\'"]([^\'"]*)[\'"]/', $content, $routeMatches);
        $routes = array_values(array_filter(array_map('trim', $routeMatches[1] ?? []), static fn(string $v): bool => $v !== ''));

        $examples = [];
        foreach ($routes as $path) {
            if (count($examples) >= 6) {
                break;
            }
            $examples[] = $path;
        }

        return [
            'endpoint_count' => count($routes),
            'prefixes' => $prefixes,
            'examples' => $examples,
            'uses_auth_filter' => $usesAuthFilter,
        ];
    }

    private function getModuleGuides(): array
    {
        return [
            'API' => [
                'tujuan' => 'Akses data aplikasi lewat endpoint API.',
                'untuk' => 'Integrasi sistem lain atau aplikasi mobile.',
                'aturan' => 'Gunakan autentikasi API. Jangan bagikan token ke pihak lain.',
                'panduan' => 'Login API dulu, lalu panggil endpoint sesuai kebutuhan integrasi.',
            ],
            'Absensi' => [
                'tujuan' => 'Presensi pegawai, rekap absensi, pengaturan device dan shift.',
                'untuk' => 'Pegawai, admin, operator.',
                'aturan' => 'Absensi mengikuti shift, device approval, dan aturan lokasi (kecuali mode WFA/bebas radius).',
                'panduan' => 'Pegawai buka menu Absensi untuk masuk/pulang. Admin buka Admin Absensi untuk rekap, koreksi manual, dan pengaturan WFA.',
            ],
            'AgendaKegiatan' => [
                'tujuan' => 'Kelola agenda kegiatan dan lampiran kegiatan.',
                'untuk' => 'Tim administrasi kegiatan.',
                'aturan' => 'Data kegiatan wajib jelas: tanggal, judul, dan lampiran pendukung.',
                'panduan' => 'Tambah agenda, isi detail, unggah lampiran/audio, lalu cetak jika diperlukan.',
            ],
            'Arsip' => [
                'tujuan' => 'Penyimpanan dan pencarian arsip dokumen.',
                'untuk' => 'Pengelola arsip/dokumen.',
                'aturan' => 'Gunakan klasifikasi arsip yang konsisten agar mudah dicari.',
                'panduan' => 'Upload dokumen, isi metadata arsip, lalu gunakan filter pencarian.',
            ],
            'Auth' => [
                'tujuan' => 'Login, logout, dan manajemen sesi pengguna.',
                'untuk' => 'Semua pengguna.',
                'aturan' => 'Jangan membagikan akun. Gunakan password yang kuat.',
                'panduan' => 'Masuk lewat halaman login, lalu sistem mengarahkan sesuai hak akses.',
            ],
            'Backdrop' => [
                'tujuan' => 'Pengaturan layar backdrop/presentasi (background, teks, logo).',
                'untuk' => 'Operator acara.',
                'aturan' => 'Perhatikan ukuran file upload dan hak admin untuk slot template tertentu.',
                'panduan' => 'Atur isi teks, background/template, logo, lalu cek hasil di screen preview.',
            ],
            'Core' => [
                'tujuan' => 'Fitur inti aplikasi (dashboard, layout, helper global).',
                'untuk' => 'Semua modul sebagai fondasi.',
                'aturan' => 'Perubahan di Core berdampak ke semua modul.',
                'panduan' => 'Gunakan dashboard sebagai titik masuk utama aplikasi.',
            ],
            'JenisPemilu' => [
                'tujuan' => 'Master data jenis pemilu.',
                'untuk' => 'Admin data pemilu.',
                'aturan' => 'Master data harus konsisten karena dipakai lintas proses.',
                'panduan' => 'Tambah/ubah jenis pemilu sesuai kebutuhan periode.',
            ],
            'Kepegawaian' => [
                'tujuan' => 'Master pegawai, cuti, laporan harian, rekap kehadiran, dan data pendukung.',
                'untuk' => 'Admin kepegawaian, atasan, pegawai.',
                'aturan' => 'Data pegawai, status, dan struktur jabatan harus valid.',
                'panduan' => 'Kelola data pegawai dulu, lanjut ke cuti/laporan/rekap sesuai alur kerja.',
            ],
            'Nonton' => [
                'tujuan' => 'Fitur media/streaming internal.',
                'untuk' => 'Pengguna yang butuh akses konten video.',
                'aturan' => 'Ikuti kebijakan akses konten organisasi.',
                'panduan' => 'Buka menu Nonton dan pilih konten yang tersedia.',
            ],
            'Notifikasi' => [
                'tujuan' => 'Pengiriman dan pembacaan notifikasi internal.',
                'untuk' => 'Semua pengguna.',
                'aturan' => 'Notifikasi penting harus ditindaklanjuti tepat waktu.',
                'panduan' => 'Buka panel notifikasi, baca detail, lalu tandai sudah dibaca.',
            ],
            'PengaturanAplikasi' => [
                'tujuan' => 'Konfigurasi global aplikasi.',
                'untuk' => 'Admin sistem.',
                'aturan' => 'Perubahan pengaturan global dapat memengaruhi semua modul.',
                'panduan' => 'Ubah parameter inti dengan hati-hati lalu uji dampaknya.',
            ],
            'Perjadin' => [
                'tujuan' => 'Pengelolaan perjalanan dinas.',
                'untuk' => 'Pegawai dan admin perjalanan dinas.',
                'aturan' => 'Lengkapi dokumen perjalanan dan approval sesuai SOP.',
                'panduan' => 'Input usulan perjadin, unggah berkas, ikuti proses persetujuan.',
            ],
            'Peta' => [
                'tujuan' => 'Visualisasi data berbasis peta.',
                'untuk' => 'Pengguna yang butuh lokasi/koordinat.',
                'aturan' => 'Pastikan koordinat sumber data valid.',
                'panduan' => 'Buka peta, gunakan filter data, lalu baca titik/layer yang tersedia.',
            ],
            'ProdukHukum' => [
                'tujuan' => 'Manajemen produk hukum dan dokumen legal.',
                'untuk' => 'Tim hukum/administrasi.',
                'aturan' => 'Nomor, tanggal, dan klasifikasi produk hukum harus akurat.',
                'panduan' => 'Tambah produk hukum, isi metadata, upload dokumen final.',
            ],
            'SuratKeluar' => [
                'tujuan' => 'Pencatatan surat keluar.',
                'untuk' => 'Tata usaha.',
                'aturan' => 'Nomor surat tidak boleh duplikat.',
                'panduan' => 'Buat surat keluar, lampirkan dokumen, lalu arsipkan.',
            ],
            'SuratMasuk' => [
                'tujuan' => 'Pencatatan surat masuk dan disposisi.',
                'untuk' => 'Tata usaha dan pimpinan.',
                'aturan' => 'Surat masuk wajib didisposisi ke pihak yang tepat.',
                'panduan' => 'Input surat masuk, lalu teruskan disposisi sesuai alur.',
            ],
            'User' => [
                'tujuan' => 'Manajemen akun pengguna dan hak akses.',
                'untuk' => 'Admin user.',
                'aturan' => 'Hak akses harus sesuai jabatan/tanggung jawab.',
                'panduan' => 'Tambahkan user, kaitkan dengan pegawai, atur level akses.',
            ],
            'Watermark' => [
                'tujuan' => 'Penambahan watermark pada dokumen/gambar.',
                'untuk' => 'Admin/operator dokumen.',
                'aturan' => 'Watermark tidak boleh mengganggu keterbacaan dokumen.',
                'panduan' => 'Pilih file, atur watermark, lalu unduh hasil.',
            ],
        ];
    }

    private function buildInventorySummary(array $inventories): array
    {
        $sum = [
            'modules' => count($inventories),
            'endpoints' => 0,
            'controllers' => 0,
            'models' => 0,
            'views' => 0,
            'services' => 0,
            'libraries' => 0,
            'helpers' => 0,
        ];

        foreach ($inventories as $item) {
            $sum['endpoints'] += (int) ($item['endpoint_count'] ?? 0);
            $sum['controllers'] += (int) ($item['controllers'] ?? 0);
            $sum['models'] += (int) ($item['models'] ?? 0);
            $sum['views'] += (int) ($item['views'] ?? 0);
            $sum['services'] += (int) ($item['services'] ?? 0);
            $sum['libraries'] += (int) ($item['libraries'] ?? 0);
            $sum['helpers'] += (int) ($item['helpers'] ?? 0);
        }

        return $sum;
    }

    private function getFeatureGuides(): array
    {
        return [
            [
                'fitur' => 'Absensi Pegawai (Lengkap)',
                'menu' => [
                    'Absensi pegawai: /absensi',
                    'Riwayat absen: /riwayat-absen',
                    'Perangkat saya (pengajuan/cek device): /perangkat-hp',
                    'Admin rekap absensi: /admin/absensi',
                    'Admin perangkat pegawai: /admin/perangkat-pegawai',
                    'Admin shift: /admin/shift',
                    'Admin pegawai-shift: /admin/pegawai-shift',
                    'Admin lokasi unit kerja (radius): /admin/lokasi-unit-kerja',
                    'Laporan harian pegawai: /laporan-harian',
                    'Monitoring periode penggajian (rekap): /admin/periode-penggajian/monitoring/{periode_id}',
                ],
                'syarat' => [
                    'Pegawai harus aktif, memiliki akun login aktif, dan terhubung ke data pegawai.',
                    'Perangkat wajib terdaftar dan disetujui admin (status approved).',
                    'Shift pegawai harus tersedia agar jam masuk/pulang dievaluasi sesuai aturan.',
                    'Lokasi unit kerja beserta radius harus valid jika mode absensi mengikuti radius unit.',
                    'Mode absensi pegawai menentukan validasi lokasi: unit_radius (wajib radius) atau bebas_radius/WFA (tanpa batas radius).',
                    'Akses internet dibutuhkan untuk kirim data absensi ke server.',
                    'Layanan lokasi/GPS di perangkat harus aktif saat absensi.',
                ],
                'langkah' => [
                    'Pegawai ajukan atau pastikan perangkat sudah disetujui di menu Perangkat Saya.',
                    'Saat jam kerja, buka menu Absensi lalu lakukan absen masuk/pulang sesuai kondisi aktual.',
                    'Jika absensi ditolak karena lokasi, cek apakah pegawai masih mode radius unit atau sudah diaktifkan WFA/bebas radius.',
                    'Admin memantau data di /admin/absensi, melakukan koreksi manual bila ada kasus khusus, dan mengelola WFA massal bila dibutuhkan.',
                    'Admin memastikan master shift, mapping pegawai-shift, perangkat, dan radius unit selalu terpelihara.',
                    'Setelah periode berjalan, data absensi dipakai untuk generate rekap kehadiran bulanan pada monitoring periode penggajian.',
                    'Dari snapshot rekap kehadiran, sistem melanjutkan perhitungan TUKIN dan uang makan sesuai formula modul Kepegawaian.',
                    'Laporan harian dipakai sebagai kontrol kepatuhan aktivitas kerja, berjalan paralel dengan absensi untuk evaluasi kehadiran dan kinerja.',
                ],
                'jika_gagal' => [
                    'Gagal absen karena perangkat: cek status device (approved/rejected/disabled) di admin perangkat.',
                    'Gagal absen karena lokasi: cek koordinat GPS, radius unit kerja, dan mode absensi pegawai (unit_radius vs bebas_radius/WFA).',
                    'Data absensi tidak muncul di rekap penggajian: generate ulang rekap kehadiran pada periode yang benar.',
                    'Nilai TUKIN/uang makan tidak sesuai: cek dulu snapshot rekap kehadiran, lalu cek koreksi dan komponen tunjangan pegawai.',
                    'Ada selisih dengan laporan harian: review keduanya sebagai data saling melengkapi (absensi = kehadiran, laporan harian = aktivitas kerja).',
                    'Kendala jaringan saat input: ulangi saat koneksi stabil agar data tersimpan di server.',
                    'Mode lokal/intranet tidak bisa diakses dari luar kantor: pastikan akses melalui jaringan internal atau gunakan endpoint internet/VPN yang resmi.',
                ],
            ],
            [
                'fitur' => 'Pengajuan Cuti Pegawai',
                'menu' => [
                    'Pegawai: /cuti',
                    'Form pengajuan: /cuti/form',
                    'Riwayat dan status: /cuti',
                    'Persetujuan atasan: /cuti/persetujuan',
                ],
                'syarat' => [
                    'Status pegawai harus PNS atau PPPK.',
                    'Pegawai Sekretaris tidak mengajukan di aplikasi ini (sesuai rule sistem).',
                    'Data sisa cuti pegawai harus tersedia terlebih dahulu (menu admin /admin/sisa-cuti).',
                    'Jenis cuti harus tersedia di master jenis cuti (menu admin /admin/cuti).',
                    'Rentang tanggal cuti harus valid dan berada pada hari kerja.',
                ],
                'langkah' => [
                    'Buka menu Cuti lalu pilih Ajukan Cuti.',
                    'Pilih jenis cuti, isi tanggal mulai-selesai, alasan, dan alamat selama cuti.',
                    'Upload lampiran jika diminta.',
                    'Submit pengajuan lalu pantau status (diajukan, disetujui, perubahan, ditolak).',
                ],
                'jika_gagal' => [
                    'Jika muncul “Sisa cuti tidak mencukupi”, minta admin memeriksa saldo cuti.',
                    'Jika muncul “Jenis cuti tidak valid”, minta admin memperbarui master jenis cuti.',
                    'Jika tidak bisa submit, cek kembali tanggal dan kelengkapan form.',
                ],
            ],
            [
                'fitur' => 'Pengaturan WFA (Work From Anywhere)',
                'menu' => [
                    'Admin Absensi: /admin/absensi',
                    'Tombol: Atur WFA (modal Pengaturan WFA Massal)',
                    'Kebijakan per pegawai (opsional): /admin/pegawai/absensi-policy/{id}',
                ],
                'syarat' => [
                    'Hanya admin/super yang bisa mengubah WFA massal.',
                    'Kolom kebijakan absensi pegawai harus tersedia di database.',
                    'Untuk “Aktifkan WFA”, catatan alasan wajib diisi.',
                    'Untuk “Nonaktifkan WFA”, catatan tidak wajib.',
                ],
                'langkah' => [
                    'Buka /admin/absensi lalu klik Atur WFA.',
                    'Pilih aksi Aktifkan WFA atau Nonaktifkan WFA.',
                    'Pilih pegawai satu atau banyak, atau centang “Terapkan ke semua pegawai aktif”.',
                    'Jika aktivasi WFA, isi catatan alasan dan (opsional) periode berlaku, lalu simpan.',
                ],
                'jika_gagal' => [
                    'Jika tombol Atur WFA nonaktif, cek struktur kolom kebijakan absensi.',
                    'Jika muncul “Catatan wajib diisi”, lengkapi alasan saat aktivasi WFA.',
                    'Jika perubahan tidak terasa di absensi, pastikan pegawai target benar dan statusnya aktif.',
                ],
            ],
        ];
    }

    private function getOperationalManuals(): array
    {
        return [
            [
                'module' => 'Absensi',
                'ringkasan' => 'Presensi harian pegawai, rekap admin, manajemen shift/perangkat, dan WFA.',
                'role' => 'Pegawai, Admin, Operator',
                'menu' => ['/absensi', '/admin/absensi', '/admin/shift', '/admin/pegawai-shift', '/admin/perangkat-pegawai'],
                'syarat' => ['Pegawai aktif dan sudah punya akun login', 'Perangkat disetujui admin', 'Shift pegawai tersedia', 'Koordinat unit kerja valid (kecuali mode bebas radius/WFA)'],
                'alur' => ['Pegawai absen masuk/pulang di menu Absensi', 'Admin memantau rekap dan koreksi manual jika perlu', 'Admin atur mode lokasi, perangkat, dan WFA massal'],
                'output' => ['Rekap absensi PDF', 'Rekap absensi Excel'],
                'rule' => ['WFA diatur via Admin Absensi > Atur WFA', 'Aktifkan WFA wajib isi catatan alasan', 'Nonaktifkan WFA tidak wajib catatan'],
                'troubleshoot' => ['Perangkat belum disetujui -> minta approval admin', 'Lokasi di luar radius -> cek mode WFA/radius unit', 'Tidak bisa submit -> cek koneksi/GPS/kamera'],
            ],
            [
                'module' => 'Kepegawaian',
                'ringkasan' => 'Master pegawai, cuti, laporan harian, sisa cuti, periode penggajian dan rekap.',
                'role' => 'Admin Kepegawaian, Pegawai, Atasan',
                'menu' => ['/admin/pegawai', '/cuti', '/admin/cuti', '/admin/sisa-cuti', '/laporan-harian', '/admin/periode-penggajian'],
                'syarat' => ['Data pegawai lengkap (jabatan, unit, status)', 'Jenis cuti tersedia', 'Saldo sisa cuti tersedia', 'Struktur persetujuan tersedia untuk approval'],
                'alur' => ['Admin kelola master pegawai lebih dulu', 'Pegawai ajukan cuti/laporan harian', 'Atasan proses persetujuan', 'Admin lakukan rekap dan cetak periode'],
                'output' => ['Form cuti cetak', 'Laporan harian PDF', 'Export pegawai Excel', 'Rekap kehadiran/tukin/uang makan (PDF/Excel)', 'Sisa cuti PDF/Excel'],
                'rule' => ['Pengajuan cuti hanya PNS/PPPK', 'Cuti butuh saldo mencukupi', 'Tanggal cuti harus valid hari kerja'],
                'troubleshoot' => ['Error saldo cuti -> update di menu admin/sisa-cuti', 'Jenis cuti tidak valid -> perbarui master jenis cuti', 'Approval tidak muncul -> cek struktur approver'],
            ],
            [
                'module' => 'Surat Masuk',
                'ringkasan' => 'Pencatatan surat masuk, disposisi, dan cetak daftar.',
                'role' => 'Tata Usaha, Pimpinan',
                'menu' => ['/surat-masuk', '/surat-masuk/cetak'],
                'syarat' => ['Nomor/tanggal surat valid', 'Tujuan disposisi jelas'],
                'alur' => ['Input surat masuk', 'Proses disposisi', 'Pantau status disposisi'],
                'output' => ['Cetak daftar surat masuk (PDF)'],
                'rule' => ['Data surat harus konsisten dengan arsip fisik/digital'],
                'troubleshoot' => ['Disposisi tidak terkirim -> cek user tujuan', 'Data tidak muncul di cetak -> cek filter periode'],
            ],
            [
                'module' => 'Surat Keluar',
                'ringkasan' => 'Pencatatan surat keluar dan pencetakan data.',
                'role' => 'Tata Usaha, Admin Surat',
                'menu' => ['/surat-keluar', '/surat-keluar/cetak'],
                'syarat' => ['Nomor surat unik', 'Tujuan surat dan tanggal harus valid'],
                'alur' => ['Tambah surat keluar', 'Lengkapi metadata dan lampiran', 'Cetak atau arsipkan'],
                'output' => ['Cetak surat keluar (PDF)'],
                'rule' => ['Hindari duplikasi nomor surat'],
                'troubleshoot' => ['Gagal simpan -> cek field wajib', 'Lampiran gagal -> cek format/ukuran file'],
            ],
            [
                'module' => 'Arsip',
                'ringkasan' => 'Arsip gudang, boks arsip, label, dan rekap arsip.',
                'role' => 'Petugas Arsip',
                'menu' => ['/arsip-gudang', '/arsip-boks'],
                'syarat' => ['Struktur boks/sampul arsip tersedia', 'Metadata arsip lengkap'],
                'alur' => ['Input data arsip', 'Kelompokkan ke boks/sampul', 'Cetak label dan rekap'],
                'output' => ['Export indeks arsip Excel', 'Cetak rekap (PDF/Excel)', 'Cetak label boks/sampul'],
                'rule' => ['Gunakan kode arsip standar instansi'],
                'troubleshoot' => ['Data sulit dicari -> perbaiki metadata/kategori', 'Label tidak terbaca -> cek printer/layout'],
            ],
            [
                'module' => 'Perjadin',
                'ringkasan' => 'Surat tugas, SPD, rincian biaya, dan pencetakan dokumen perjalanan dinas.',
                'role' => 'Pegawai, Admin Perjadin',
                'menu' => ['/perjadin/surat-tugas', '/perjadin/spd'],
                'syarat' => ['Data pegawai tujuan tersedia', 'Komponen biaya dan tanggal perjalanan jelas'],
                'alur' => ['Buat surat tugas', 'Terbitkan SPD', 'Isi realisasi biaya', 'Cetak dokumen akhir'],
                'output' => ['Surat tugas PDF', 'Laporan perjalanan PDF', 'SPD cetak', 'Kuitansi UM/Rampung cetak'],
                'rule' => ['Nilai biaya harus dapat dipertanggungjawabkan'],
                'troubleshoot' => ['Nomor dokumen bentrok -> cek penomoran', 'Cetak kosong -> cek data detail perjalanan'],
            ],
            [
                'module' => 'AgendaKegiatan',
                'ringkasan' => 'Perencanaan kegiatan, catatan, lampiran dokumen/audio, dan cetak.',
                'role' => 'Operator Kegiatan',
                'menu' => ['/agenda-kegiatan', '/agenda-kegiatan/cetak'],
                'syarat' => ['Tanggal/judul kegiatan wajib', 'Dokumen pendukung tersedia'],
                'alur' => ['Input agenda', 'Lengkapi catatan', 'Upload lampiran/audio', 'Cetak agenda'],
                'output' => ['Cetak agenda (PDF)'],
                'rule' => ['Dokumen dan audio harus relevan dengan kegiatan'],
                'troubleshoot' => ['Upload gagal -> cek format/ukuran', 'Transkrip tidak muncul -> cek file audio'],
            ],
            [
                'module' => 'ProdukHukum',
                'ringkasan' => 'Pencatatan produk hukum dan fitur print.',
                'role' => 'Tim Hukum',
                'menu' => ['/produk-hukum'],
                'syarat' => ['Nomor, jenis, tanggal produk hukum valid'],
                'alur' => ['Input produk hukum', 'Simpan dokumen pendukung', 'Gunakan print saat dibutuhkan'],
                'output' => ['Print data produk hukum'],
                'rule' => ['Pastikan dokumen final dan legal'],
                'troubleshoot' => ['Data tidak muncul di print -> cek filter atau status data'],
            ],
            [
                'module' => 'Backdrop',
                'ringkasan' => 'Pengaturan tampilan layar/backdrop acara (teks, background, logo, efek).',
                'role' => 'Operator Acara, Admin',
                'menu' => ['/backdrop', '/backdrop/screen'],
                'syarat' => ['File gambar sesuai format', 'Ukuran file mengikuti batas aplikasi'],
                'alur' => ['Atur teks, font, margin', 'Pilih template/background', 'Atur logo', 'Preview screen'],
                'output' => ['Output visual layar backdrop real-time'],
                'rule' => ['Slot template tertentu hanya admin', 'Upload dibatasi ukuran aplikasi'],
                'troubleshoot' => ['Upload gagal -> cek permission folder/uploads', 'Preview beda layar -> sinkronkan font dan style'],
            ],
            [
                'module' => 'User',
                'ringkasan' => 'Manajemen akun pengguna dan level akses.',
                'role' => 'Admin User',
                'menu' => ['/admin/user'],
                'syarat' => ['Data pegawai terhubung jika akun pegawai'],
                'alur' => ['Tambah user', 'Set level akses', 'Aktif/nonaktif akun sesuai status pegawai'],
                'output' => ['Daftar user internal'],
                'rule' => ['Jangan berikan level admin tanpa kebutuhan'],
                'troubleshoot' => ['Tidak bisa login -> cek status user/pegawai', 'Duplikasi username -> gunakan username unik'],
            ],
            [
                'module' => 'PengaturanAplikasi',
                'ringkasan' => 'Konfigurasi global aplikasi.',
                'role' => 'Admin Sistem',
                'menu' => ['/pengaturan-aplikasi'],
                'syarat' => ['Hanya admin yang berwenang'],
                'alur' => ['Buka pengaturan', 'Ubah parameter', 'Simpan dan uji dampak'],
                'output' => ['Konfigurasi lintas modul'],
                'rule' => ['Perubahan global memengaruhi modul lain'],
                'troubleshoot' => ['Perilaku modul berubah -> review perubahan terakhir di pengaturan'],
            ],
            [
                'module' => 'Notifikasi',
                'ringkasan' => 'Inbox notifikasi internal pengguna.',
                'role' => 'Semua pengguna',
                'menu' => ['/notifikasi'],
                'syarat' => ['Pengguna login'],
                'alur' => ['Buka notifikasi', 'Baca detail', 'Tindak lanjuti tautan terkait'],
                'output' => ['Riwayat notifikasi terbaca/tidak terbaca'],
                'rule' => ['Notifikasi terkait approval harus diproses tepat waktu'],
                'troubleshoot' => ['Notifikasi kosong -> cek role dan trigger modul asal'],
            ],
            [
                'module' => 'API',
                'ringkasan' => 'Endpoint API untuk integrasi eksternal.',
                'role' => 'Integrator/Developer',
                'menu' => ['/api/auth/login', '/api/auth/me', '/api/dashboard'],
                'syarat' => ['Autentikasi API valid'],
                'alur' => ['Login API', 'Gunakan token/session', 'Akses endpoint data'],
                'output' => ['Response JSON'],
                'rule' => ['Token kredensial tidak boleh dibagikan'],
                'troubleshoot' => ['401/403 -> cek kredensial dan hak akses'],
            ],
            [
                'module' => 'Peta',
                'ringkasan' => 'Visualisasi data berbasis peta dan import geojson.',
                'role' => 'Admin data wilayah',
                'menu' => ['/peta', '/peta/import'],
                'syarat' => ['Data geospasial valid'],
                'alur' => ['Buka peta', 'Import/kelola layer data', 'Analisis tampilan'],
                'output' => ['Peta interaktif'],
                'rule' => ['Koordinat harus sesuai format'],
                'troubleshoot' => ['Layer tidak tampil -> cek format geojson'],
            ],
            [
                'module' => 'JenisPemilu',
                'ringkasan' => 'Master jenis pemilu yang dipakai lintas fitur.',
                'role' => 'Admin Master Data',
                'menu' => ['/jenis-pemilu'],
                'syarat' => ['Akses admin'],
                'alur' => ['Tambah/ubah jenis pemilu', 'Simpan perubahan'],
                'output' => ['Daftar jenis pemilu aktif'],
                'rule' => ['Jangan ubah data yang sudah dipakai proses berjalan tanpa analisis dampak'],
                'troubleshoot' => ['Tidak bisa hapus -> kemungkinan masih dipakai data transaksi'],
            ],
            [
                'module' => 'Nonton',
                'ringkasan' => 'Akses konten video/streaming internal.',
                'role' => 'Pengguna umum sesuai izin',
                'menu' => ['/nonton'],
                'syarat' => ['Koneksi jaringan stabil'],
                'alur' => ['Buka modul nonton', 'Pilih konten', 'Putar video'],
                'output' => ['Pemutaran konten media'],
                'rule' => ['Gunakan sesuai kebijakan konten internal'],
                'troubleshoot' => ['Video gagal load -> cek jaringan/proxy server'],
            ],
            [
                'module' => 'Watermark',
                'ringkasan' => 'Penambahan watermark dokumen/gambar.',
                'role' => 'Admin/Operator dokumen',
                'menu' => ['/watermark'],
                'syarat' => ['File sumber valid'],
                'alur' => ['Upload file', 'Atur teks/posisi watermark', 'Proses dan unduh'],
                'output' => ['File hasil watermark'],
                'rule' => ['Watermark harus tetap menjaga keterbacaan dokumen'],
                'troubleshoot' => ['Hasil blur/tidak proporsional -> sesuaikan ukuran/font watermark'],
            ],
            [
                'module' => 'Core',
                'ringkasan' => 'Fondasi aplikasi: dashboard, layout utama, helper, service umum.',
                'role' => 'Semua pengguna (sesuai role login)',
                'menu' => ['/dashboard', '/home'],
                'syarat' => ['Session login valid'],
                'alur' => ['Login', 'Masuk dashboard', 'Akses modul dari menu'],
                'output' => ['Tampilan dashboard dan statistik ringkas'],
                'rule' => ['Perubahan pada modul ini berdampak ke seluruh aplikasi'],
                'troubleshoot' => ['Dashboard kosong/error -> cek auth filter, session, dan koneksi database'],
            ],
            [
                'module' => 'Auth',
                'ringkasan' => 'Autentikasi login/logout dan validasi status pengguna.',
                'role' => 'Semua pengguna',
                'menu' => ['/auth/login', '/auth/logout'],
                'syarat' => ['Username/password valid', 'Akun user aktif', 'Jika user pegawai: status pegawai aktif'],
                'alur' => ['Masukkan kredensial', 'Sistem validasi', 'Redirect ke dashboard sesuai role'],
                'output' => ['Session login aktif'],
                'rule' => ['Akun nonaktif tidak dapat login'],
                'troubleshoot' => ['Gagal login -> cek password, status user, status pegawai'],
            ],
            [
                'module' => 'Dokumentasi',
                'ringkasan' => 'Panduan penggunaan aplikasi untuk operator dan pengguna awam.',
                'role' => 'Pengguna login',
                'menu' => ['/dokumentasi'],
                'syarat' => ['Sudah login'],
                'alur' => ['Buka halaman dokumentasi', 'Pilih modul/fitur', 'Ikuti langkah operasional'],
                'output' => ['Panduan fitur, rule, menu, dan troubleshooting'],
                'rule' => ['Gunakan panduan ini sebagai standar operasional awal'],
                'troubleshoot' => ['Panduan belum sesuai proses terbaru -> update dokumentasi modul ini'],
            ],
        ];
    }

    private function getDocumentationLastUpdate(): string
    {
        $files = [
            ROOTPATH . 'modules/Dokumentasi/Controllers/Dokumentasi.php',
            ROOTPATH . 'modules/Dokumentasi/Views/index.php',
            ROOTPATH . 'modules/Dokumentasi/Config/Routes.php',
        ];

        $latest = 0;
        foreach ($files as $file) {
            if (!is_file($file)) {
                continue;
            }
            $mtime = (int) filemtime($file);
            if ($mtime > $latest) {
                $latest = $mtime;
            }
        }

        if ($latest <= 0) {
            return '-';
        }

        return date('d M Y H:i', $latest) . ' WIB';
    }
}
