<?php
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\{
    PegawaiModel,
    BerkasPegawaiModel,
    UnitKerjaModel,
    JabatanModel,
    RiwayatSkModel,
    CutiModel,
    RiwayatPendidikanModel,
    RiwayatPelatihanModel,
    UserModel,
    PengaturanStrukturModel
};

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as WriterXlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class AdminPegawai extends BaseController
{
    protected $pegawaiModel, $berkasModel, $unitKerjaModel, $jabatanModel;
    protected $riwayatSkModel, $cutiModel, $riwayatPendidikanModel, $riwayatPelatihanModel;

    public function __construct()
    {
        $this->pegawaiModel          = new PegawaiModel();
        $this->berkasModel           = new BerkasPegawaiModel();
        $this->unitKerjaModel        = new UnitKerjaModel();
        $this->jabatanModel          = new JabatanModel();
        $this->riwayatSkModel        = new RiwayatSkModel();
        $this->cutiModel             = new CutiModel();
        $this->riwayatPendidikanModel= new RiwayatPendidikanModel();
        $this->riwayatPelatihanModel = new RiwayatPelatihanModel();
        helper(['form', 'url', 'pegawai']);
    }

    /**
     * 📋 Halaman daftar pegawai
     */
    public function index()
    {
        $keyword  = $this->request->getGet('keyword');
        $kelompok = $this->request->getGet('kelompok');
        $jenis    = $this->request->getGet('jenis');
        $status   = $this->request->getGet('status') ?? 'aktif';

        $db = \Config\Database::connect();
        $stats = $db->table('pegawai')
            ->select("
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) AS total_aktif,
                SUM(CASE WHEN status = 'aktif' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS total_aktif_l,
                SUM(CASE WHEN status = 'aktif' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS total_aktif_p,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'PNS' THEN 1 ELSE 0 END) AS total_pns,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'PNS' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS total_pns_l,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'PNS' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS total_pns_p,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'PPPK' THEN 1 ELSE 0 END) AS total_pppk,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'PPPK' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS total_pppk_l,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'PPPK' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS total_pppk_p,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'Tenaga Pendukung' THEN 1 ELSE 0 END) AS total_tenaga_pendukung,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'Tenaga Pendukung' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS total_tenaga_pendukung_l,
                SUM(CASE WHEN status = 'aktif' AND jenis_kepegawaian = 'Tenaga Pendukung' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS total_tenaga_pendukung_p,
                SUM(CASE WHEN status = 'aktif' AND kelompok = 'sekretariat' THEN 1 ELSE 0 END) AS total_sekretariat,
                SUM(CASE WHEN status = 'aktif' AND kelompok = 'sekretariat' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS total_sekretariat_l,
                SUM(CASE WHEN status = 'aktif' AND kelompok = 'sekretariat' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS total_sekretariat_p,
                SUM(CASE WHEN status = 'aktif' AND kelompok = 'komisioner' THEN 1 ELSE 0 END) AS total_komisioner,
                SUM(CASE WHEN status = 'aktif' AND kelompok = 'komisioner' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS total_komisioner_l,
                SUM(CASE WHEN status = 'aktif' AND kelompok = 'komisioner' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS total_komisioner_p
            ", false)
            ->get()
            ->getRowArray() ?? [];

        $builder = $this->pegawaiModel
            ->select('
                pegawai.*,
                jabatan.nama AS nama_jabatan,
                jabatan.kelompok AS kelompok_jabatan,
                unit_kerja.nama AS nama_unit,
                unit_kerja.singkatan AS singkatan_unit
            ')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

        // ===== FILTER =====
        if ($keyword) {
            $builder->groupStart()
                ->like('pegawai.nama', $keyword)
                ->orLike('pegawai.gelar_depan', $keyword)
                ->orLike('pegawai.gelar_belakang', $keyword)
                ->orLike('pegawai.nip', $keyword)
                ->orLike('jabatan.nama', $keyword)
                ->orLike('unit_kerja.nama', $keyword)
                ->groupEnd();
        }

        if ($kelompok) {
            $builder->where('pegawai.kelompok', $kelompok);
        }

        if ($jenis) {
            $builder->where('pegawai.jenis_kepegawaian', $jenis);
        }
        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $builder->where('pegawai.status', $status);
        }

        // ===== ORDER BY (HARUS TERAKHIR) =====
        $builder->orderBy('pegawai.nama', 'ASC')
                ->orderBy('jabatan.urutan', 'ASC');

        // ===== PAGINATION =====
        $pegawai = $builder->paginate(10, 'pegawai');
        $pltMap = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getActivePltInfoByPegawaiIds(array_column($pegawai, 'id'));

        $data = [
            'title'     => 'Data Pegawai',
            'pegawai'   => $pegawai,
            'pltMap'    => $pltMap,
            'pager'     => $builder->pager, // ⬅️ PENTING
            'jabatan'   => $this->jabatanModel->findAll(),
            'unitKerja' => $this->unitKerjaModel->findAll(),
            'request'   => $this->request,
            'status'    => $status,
            'stats'     => [
                'total_aktif'              => (int) ($stats['total_aktif'] ?? 0),
                'total_aktif_l'            => (int) ($stats['total_aktif_l'] ?? 0),
                'total_aktif_p'            => (int) ($stats['total_aktif_p'] ?? 0),
                'total_pns'                => (int) ($stats['total_pns'] ?? 0),
                'total_pns_l'              => (int) ($stats['total_pns_l'] ?? 0),
                'total_pns_p'              => (int) ($stats['total_pns_p'] ?? 0),
                'total_pppk'               => (int) ($stats['total_pppk'] ?? 0),
                'total_pppk_l'             => (int) ($stats['total_pppk_l'] ?? 0),
                'total_pppk_p'             => (int) ($stats['total_pppk_p'] ?? 0),
                'total_tenaga_pendukung'   => (int) ($stats['total_tenaga_pendukung'] ?? 0),
                'total_tenaga_pendukung_l' => (int) ($stats['total_tenaga_pendukung_l'] ?? 0),
                'total_tenaga_pendukung_p' => (int) ($stats['total_tenaga_pendukung_p'] ?? 0),
                'total_sekretariat'        => (int) ($stats['total_sekretariat'] ?? 0),
                'total_sekretariat_l'      => (int) ($stats['total_sekretariat_l'] ?? 0),
                'total_sekretariat_p'      => (int) ($stats['total_sekretariat_p'] ?? 0),
                'total_komisioner'         => (int) ($stats['total_komisioner'] ?? 0),
                'total_komisioner_l'       => (int) ($stats['total_komisioner_l'] ?? 0),
                'total_komisioner_p'       => (int) ($stats['total_komisioner_p'] ?? 0),
                'total_filtered'           => (int) $builder->pager->getTotal('pegawai'),
            ],
        ];

        return view('Modules\Kepegawaian\Views\pegawai\admin\index', $data);
    }

    public function exportExcel()
    {
        $keyword  = $this->request->getGet('keyword');
        $kelompok = $this->request->getGet('kelompok');
        $jenis    = $this->request->getGet('jenis');

        $builder = $this->pegawaiModel
            ->select('
                pegawai.*,
                jabatan.nama AS nama_jabatan,
                jabatan.urutan AS urutan_jabatan,
                unit_kerja.nama AS nama_unit,
                unit_kerja.singkatan AS singkatan_unit
            ')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

        if ($keyword) {
            $builder->groupStart()
                ->like('pegawai.nama', $keyword)
                ->orLike('pegawai.gelar_depan', $keyword)
                ->orLike('pegawai.gelar_belakang', $keyword)
                ->orLike('pegawai.nip', $keyword)
                ->orLike('jabatan.nama', $keyword)
                ->orLike('unit_kerja.nama', $keyword)
                ->groupEnd();
        }

        if ($kelompok) {
            $builder->where('pegawai.kelompok', $kelompok);
        }
        if ($jenis) {
            $builder->where('pegawai.jenis_kepegawaian', $jenis);
        }
        $rows = $builder
            ->orderBy('jabatan.urutan', 'ASC')
            ->orderBy('pegawai.nama', 'ASC')
            ->get()
            ->getResultArray();

        $rowsAktif = array_values(array_filter($rows, static fn(array $r): bool => ($r['status'] ?? '') === 'aktif'));
        $rowsNonaktif = array_values(array_filter($rows, static fn(array $r): bool => ($r['status'] ?? '') === 'nonaktif'));

        $spreadsheet = new Spreadsheet();

        $headers = [
            'No',
            'ID Pegawai',
            'NIK',
            'NIP',
            'Gelar Depan',
            'Nama',
            'Gelar Belakang',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'Email',
            'No HP',
            'Kelompok',
            'Jenis Kepegawaian',
            'ID Jabatan',
            'Nama Jabatan',
            'Nama Jabatan Fungsional',
            'Urutan Jabatan',
            'ID Unit',
            'Nama Unit',
            'Singkatan Unit',
            'Foto',
            'Foto Wajah',
            'Berkas Tanda Tangan',
            'Dibuat Pada',
            'Diubah Pada',
            'Status Pegawai',
        ];

        $writeSheet = static function (\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet, array $sheetRows, array $sheetHeaders): void {
            $headerRow = 6;
            $dataStartRow = 7;

            $kabkota = (string) (app_setting('kabkota') ?? '-');
            $downloadAt = date('d-m-Y H:i:s');
            $headerLastCol = Coordinate::stringFromColumnIndex(count($sheetHeaders));

            $sheet->setCellValue('A1', strtoupper('Data Pegawai'));
            $sheet->setCellValue('A2', strtoupper('Komisi Pemilihan Umum ' . $kabkota));
            $sheet->setCellValue('A4', 'Data di unduh : ' . $downloadAt);

            $sheet->mergeCells("A1:{$headerLastCol}1");
            $sheet->mergeCells("A2:{$headerLastCol}2");
            $sheet->mergeCells("A4:{$headerLastCol}4");

            $sheet->getStyle("A1:{$headerLastCol}1")->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle("A2:{$headerLastCol}2")->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle("A4:{$headerLastCol}4")->getFont()->setItalic(true);

            $sheet->getStyle("A1:{$headerLastCol}2")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);

            $sheet->fromArray($sheetHeaders, null, 'A' . $headerRow);

            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getFont()->setBold(true);
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF4F81BD');
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getFont()->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);

            $rowNum = $dataStartRow;
            foreach ($sheetRows as $i => $r) {
                $namaLengkap = trim(
                    trim((string) ($r['gelar_depan'] ?? '')) . ' ' .
                    trim((string) ($r['nama'] ?? '')) . ' ' .
                    trim((string) ($r['gelar_belakang'] ?? ''))
                );

                $sheet->fromArray([
                    $i + 1,
                    $r['id'] ?? '',
                    '', // NIK set explicit as string
                    '', // NIP set explicit as string
                    $r['gelar_depan'] ?? '',
                    $r['nama'] ?? '',
                    $r['gelar_belakang'] ?? '',
                    $namaLengkap,
                    $r['jenis_kelamin'] ?? '',
                    $r['tempat_lahir'] ?? '',
                    $r['tanggal_lahir'] ?? '',
                    $r['alamat'] ?? '',
                    $r['email'] ?? '',
                    $r['no_hp'] ?? '',
                    $r['kelompok'] ?? '',
                    $r['jenis_kepegawaian'] ?? '',
                    $r['jabatan_id'] ?? '',
                    $r['nama_jabatan'] ?? '',
                    $r['nama_jabatan_fungsional'] ?? '',
                    $r['urutan_jabatan'] ?? '',
                    $r['unit_id'] ?? '',
                    $r['nama_unit'] ?? '',
                    $r['singkatan_unit'] ?? '',
                    $r['foto'] ?? '',
                    $r['foto_wajah'] ?? '',
                    $r['berkas_tanda_tangan'] ?? '',
                    $r['created_at'] ?? '',
                    $r['updated_at'] ?? '',
                    $r['status'] ?? '',
                ], null, 'A' . $rowNum);

                // Paksa NIK/NIP sebagai teks agar tidak jadi scientific notation.
                $sheet->setCellValueExplicit("C{$rowNum}", (string) ($r['nik'] ?? ''), DataType::TYPE_STRING);
                $sheet->setCellValueExplicit("D{$rowNum}", (string) ($r['nip'] ?? ''), DataType::TYPE_STRING);

                $rowNum++;
            }

            $lastDataRow = max($headerRow, $rowNum - 1);
            for ($r = $dataStartRow; $r <= $lastDataRow; $r++) {
                if ((($r - $dataStartRow) % 2) === 1) {
                    $sheet->getStyle("A{$r}:{$headerLastCol}{$r}")
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFF8FBFF');
                }
            }
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$lastDataRow}")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->getColor()->setARGB('FFB8B8B8');

            for ($i = 1; $i <= count($sheetHeaders); $i++) {
                $col = Coordinate::stringFromColumnIndex($i);
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $sheet->freezePane('A7');
        };

        $sheetAktif = $spreadsheet->getActiveSheet();
        $sheetAktif->setTitle('Pegawai Aktif');
        $writeSheet($sheetAktif, $rowsAktif, $headers);

        $sheetNonaktif = $spreadsheet->createSheet();
        $sheetNonaktif->setTitle('Pegawai Nonaktif');
        $writeSheet($sheetNonaktif, $rowsNonaktif, $headers);

        $filename = 'data_pegawai_' . date('Ymd_His') . '.xlsx';
        $tmpFile = tempnam(sys_get_temp_dir(), 'pegawai_export_');
        $writer = new WriterXlsx($spreadsheet);
        $writer->save($tmpFile);

        register_shutdown_function(static function () use ($tmpFile): void {
            if (is_file($tmpFile)) {
                @unlink($tmpFile);
            }
        });

        return $this->response->download($tmpFile, null)->setFileName($filename);
    }

    public function exportExcelLengkap()
    {
        $keyword  = $this->request->getGet('keyword');
        $kelompok = $this->request->getGet('kelompok');
        $jenis    = $this->request->getGet('jenis');
        $include  = $this->request->getGet('include');

        $include = is_array($include) ? $include : [];
        $allowedInclude = ['pendidikan', 'sk', 'pelatihan', 'berkas'];
        $include = array_values(array_intersect($allowedInclude, $include));

        $builder = $this->pegawaiModel
            ->select('
                pegawai.*,
                jabatan.nama AS nama_jabatan,
                jabatan.urutan AS urutan_jabatan,
                unit_kerja.nama AS nama_unit,
                unit_kerja.singkatan AS singkatan_unit
            ')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

        if ($keyword) {
            $builder->groupStart()
                ->like('pegawai.nama', $keyword)
                ->orLike('pegawai.gelar_depan', $keyword)
                ->orLike('pegawai.gelar_belakang', $keyword)
                ->orLike('pegawai.nip', $keyword)
                ->orLike('jabatan.nama', $keyword)
                ->orLike('unit_kerja.nama', $keyword)
                ->groupEnd();
        }

        if ($kelompok) {
            $builder->where('pegawai.kelompok', $kelompok);
        }
        if ($jenis) {
            $builder->where('pegawai.jenis_kepegawaian', $jenis);
        }

        $pegawaiRows = $builder
            ->orderBy('jabatan.urutan', 'ASC')
            ->orderBy('pegawai.nama', 'ASC')
            ->get()
            ->getResultArray();

        $rowsAktif = array_values(array_filter($pegawaiRows, static fn(array $r): bool => ($r['status'] ?? '') === 'aktif'));
        $rowsNonaktif = array_values(array_filter($pegawaiRows, static fn(array $r): bool => ($r['status'] ?? '') === 'nonaktif'));
        $pegawaiIds = array_values(array_unique(array_map(static fn($r) => (int) ($r['id'] ?? 0), $pegawaiRows)));
        $pegawaiIds = array_values(array_filter($pegawaiIds, static fn($id) => $id > 0));

        $spreadsheet = new Spreadsheet();

        $headersPegawai = [
            'No', 'ID Pegawai', 'NIK', 'NIP', 'Gelar Depan', 'Nama', 'Gelar Belakang', 'Nama Lengkap',
            'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'Email', 'No HP', 'Kelompok',
            'Jenis Kepegawaian', 'ID Jabatan', 'Nama Jabatan', 'Nama Jabatan Fungsional', 'Urutan Jabatan',
            'ID Unit', 'Nama Unit', 'Singkatan Unit', 'Foto', 'Foto Wajah', 'Berkas Tanda Tangan',
            'Dibuat Pada', 'Diubah Pada', 'Status Pegawai',
        ];

        $decorateAndWrite = static function (
            \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
            array $headers,
            array $rows,
            array $explicitTextIndexes = []
        ): void {
            $headerRow = 6;
            $dataStartRow = 7;
            $headerLastCol = Coordinate::stringFromColumnIndex(count($headers));

            $kabkota = (string) (app_setting('kabkota') ?? '-');
            $downloadAt = date('d-m-Y H:i:s');
            $sheet->setCellValue('A1', strtoupper('Data Pegawai'));
            $sheet->setCellValue('A2', strtoupper('Komisi Pemilihan Umum ' . $kabkota));
            $sheet->setCellValue('A4', 'Data di unduh : ' . $downloadAt);
            $sheet->mergeCells("A1:{$headerLastCol}1");
            $sheet->mergeCells("A2:{$headerLastCol}2");
            $sheet->mergeCells("A4:{$headerLastCol}4");

            $sheet->getStyle("A1:{$headerLastCol}1")->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle("A2:{$headerLastCol}2")->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle("A4:{$headerLastCol}4")->getFont()->setItalic(true);
            $sheet->getStyle("A1:{$headerLastCol}2")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

            $sheet->fromArray($headers, null, "A{$headerRow}");
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getFont()->setBold(true);
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF4F81BD');
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getFont()->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$headerRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);

            $rowNum = $dataStartRow;
            foreach ($rows as $r) {
                $sheet->fromArray($r, null, "A{$rowNum}");
                foreach ($explicitTextIndexes as $colIdx) {
                    if (!isset($r[$colIdx])) {
                        continue;
                    }
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
                    $sheet->setCellValueExplicit("{$colLetter}{$rowNum}", (string) $r[$colIdx], DataType::TYPE_STRING);
                }
                $rowNum++;
            }

            $lastDataRow = max($headerRow, $rowNum - 1);
            for ($r = $dataStartRow; $r <= $lastDataRow; $r++) {
                if ((($r - $dataStartRow) % 2) === 1) {
                    $sheet->getStyle("A{$r}:{$headerLastCol}{$r}")
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFF8FBFF');
                }
            }
            $sheet->getStyle("A{$headerRow}:{$headerLastCol}{$lastDataRow}")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->getColor()->setARGB('FFB8B8B8');

            for ($i = 1; $i <= count($headers); $i++) {
                $col = Coordinate::stringFromColumnIndex($i);
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $sheet->freezePane("A{$dataStartRow}");
        };

        $mapPegawaiRows = static function (array $rows): array {
            $result = [];
            foreach ($rows as $i => $r) {
                $namaLengkap = trim(
                    trim((string) ($r['gelar_depan'] ?? '')) . ' ' .
                    trim((string) ($r['nama'] ?? '')) . ' ' .
                    trim((string) ($r['gelar_belakang'] ?? ''))
                );
                $result[] = [
                    $i + 1,
                    $r['id'] ?? '',
                    (string) ($r['nik'] ?? ''),
                    (string) ($r['nip'] ?? ''),
                    $r['gelar_depan'] ?? '',
                    $r['nama'] ?? '',
                    $r['gelar_belakang'] ?? '',
                    $namaLengkap,
                    $r['jenis_kelamin'] ?? '',
                    $r['tempat_lahir'] ?? '',
                    $r['tanggal_lahir'] ?? '',
                    $r['alamat'] ?? '',
                    $r['email'] ?? '',
                    $r['no_hp'] ?? '',
                    $r['kelompok'] ?? '',
                    $r['jenis_kepegawaian'] ?? '',
                    $r['jabatan_id'] ?? '',
                    $r['nama_jabatan'] ?? '',
                    $r['nama_jabatan_fungsional'] ?? '',
                    $r['urutan_jabatan'] ?? '',
                    $r['unit_id'] ?? '',
                    $r['nama_unit'] ?? '',
                    $r['singkatan_unit'] ?? '',
                    $r['foto'] ?? '',
                    $r['foto_wajah'] ?? '',
                    $r['berkas_tanda_tangan'] ?? '',
                    $r['created_at'] ?? '',
                    $r['updated_at'] ?? '',
                    $r['status'] ?? '',
                ];
            }
            return $result;
        };

        $sheetAktif = $spreadsheet->getActiveSheet();
        $sheetAktif->setTitle('Pegawai Aktif');
        $decorateAndWrite($sheetAktif, $headersPegawai, $mapPegawaiRows($rowsAktif), [2, 3]);

        $sheetNonaktif = $spreadsheet->createSheet();
        $sheetNonaktif->setTitle('Pegawai Nonaktif');
        $decorateAndWrite($sheetNonaktif, $headersPegawai, $mapPegawaiRows($rowsNonaktif), [2, 3]);

        if (!empty($pegawaiIds) && in_array('pendidikan', $include, true)) {
            $rows = $this->riwayatPendidikanModel
                ->select('riwayat_pendidikan.*, pegawai.nik, pegawai.nip, pegawai.gelar_depan, pegawai.nama, pegawai.gelar_belakang, jabatan.nama AS nama_jabatan, unit_kerja.nama AS nama_unit')
                ->join('pegawai', 'pegawai.id = riwayat_pendidikan.pegawai_id', 'left')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->whereIn('riwayat_pendidikan.pegawai_id', $pegawaiIds)
                ->orderBy('pegawai.nama', 'ASC')
                ->orderBy('riwayat_pendidikan.tahun_lulus', 'DESC')
                ->findAll();

            $data = [];
            foreach ($rows as $i => $r) {
                $namaLengkap = trim(trim((string) ($r['gelar_depan'] ?? '')) . ' ' . trim((string) ($r['nama'] ?? '')) . ' ' . trim((string) ($r['gelar_belakang'] ?? '')));
                $data[] = [
                    $i + 1, $r['pegawai_id'] ?? '', (string) ($r['nik'] ?? ''), (string) ($r['nip'] ?? ''), $namaLengkap,
                    $r['nama_jabatan'] ?? '', $r['nama_unit'] ?? '', $r['tingkat'] ?? '', $r['nama_instansi'] ?? '',
                    $r['jurusan'] ?? '', $r['tahun_lulus'] ?? '', $r['berkas'] ?? '', $r['created_at'] ?? '', $r['updated_at'] ?? '',
                ];
            }
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Riwayat Pendidikan');
            $decorateAndWrite($sheet, ['No', 'Pegawai ID', 'NIK', 'NIP', 'Nama Pegawai', 'Jabatan', 'Unit', 'Tingkat', 'Nama Instansi', 'Jurusan', 'Tahun Lulus', 'Berkas', 'Dibuat', 'Diubah'], $data, [2, 3]);
        }

        if (!empty($pegawaiIds) && in_array('sk', $include, true)) {
            $rows = $this->riwayatSkModel
                ->select('riwayat_sk.*, pegawai.nik, pegawai.nip, pegawai.gelar_depan, pegawai.nama, pegawai.gelar_belakang, jabatan.nama AS nama_jabatan, unit_kerja.nama AS nama_unit')
                ->join('pegawai', 'pegawai.id = riwayat_sk.pegawai_id', 'left')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->whereIn('riwayat_sk.pegawai_id', $pegawaiIds)
                ->orderBy('pegawai.nama', 'ASC')
                ->orderBy('riwayat_sk.tanggal_sk', 'DESC')
                ->findAll();

            $data = [];
            foreach ($rows as $i => $r) {
                $namaLengkap = trim(trim((string) ($r['gelar_depan'] ?? '')) . ' ' . trim((string) ($r['nama'] ?? '')) . ' ' . trim((string) ($r['gelar_belakang'] ?? '')));
                $data[] = [
                    $i + 1, $r['pegawai_id'] ?? '', (string) ($r['nik'] ?? ''), (string) ($r['nip'] ?? ''), $namaLengkap,
                    $r['nama_jabatan'] ?? '', $r['nama_unit'] ?? '', $r['judul_sk'] ?? '', $r['tanggal_sk'] ?? '',
                    $r['masa_kerja_tahun'] ?? '', $r['masa_kerja_bulan'] ?? '', $r['berkas'] ?? '', $r['created_at'] ?? '', $r['updated_at'] ?? '',
                ];
            }
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Riwayat SK');
            $decorateAndWrite($sheet, ['No', 'Pegawai ID', 'NIK', 'NIP', 'Nama Pegawai', 'Jabatan', 'Unit', 'Judul SK', 'Tanggal SK', 'Masa Kerja Tahun', 'Masa Kerja Bulan', 'Berkas', 'Dibuat', 'Diubah'], $data, [2, 3]);
        }

        if (!empty($pegawaiIds) && in_array('pelatihan', $include, true)) {
            $rows = $this->riwayatPelatihanModel
                ->select('riwayat_pelatihan.*, pegawai.nik, pegawai.nip, pegawai.gelar_depan, pegawai.nama, pegawai.gelar_belakang, jabatan.nama AS nama_jabatan, unit_kerja.nama AS nama_unit')
                ->join('pegawai', 'pegawai.id = riwayat_pelatihan.pegawai_id', 'left')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->whereIn('riwayat_pelatihan.pegawai_id', $pegawaiIds)
                ->orderBy('pegawai.nama', 'ASC')
                ->orderBy('riwayat_pelatihan.tahun', 'DESC')
                ->findAll();

            $data = [];
            foreach ($rows as $i => $r) {
                $namaLengkap = trim(trim((string) ($r['gelar_depan'] ?? '')) . ' ' . trim((string) ($r['nama'] ?? '')) . ' ' . trim((string) ($r['gelar_belakang'] ?? '')));
                $data[] = [
                    $i + 1, $r['pegawai_id'] ?? '', (string) ($r['nik'] ?? ''), (string) ($r['nip'] ?? ''), $namaLengkap,
                    $r['nama_jabatan'] ?? '', $r['nama_unit'] ?? '', $r['nama_pelatihan'] ?? '', $r['penyelenggara'] ?? '',
                    $r['tahun'] ?? '', $r['berkas'] ?? '', $r['created_at'] ?? '', $r['updated_at'] ?? '',
                ];
            }
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Riwayat Pelatihan');
            $decorateAndWrite($sheet, ['No', 'Pegawai ID', 'NIK', 'NIP', 'Nama Pegawai', 'Jabatan', 'Unit', 'Nama Pelatihan', 'Penyelenggara', 'Tahun', 'Berkas', 'Dibuat', 'Diubah'], $data, [2, 3]);
        }

        if (!empty($pegawaiIds) && in_array('berkas', $include, true)) {
            $rows = $this->berkasModel
                ->select('berkas_pegawai.*, pegawai.nik, pegawai.nip, pegawai.gelar_depan, pegawai.nama, pegawai.gelar_belakang, jabatan.nama AS nama_jabatan, unit_kerja.nama AS nama_unit')
                ->join('pegawai', 'pegawai.id = berkas_pegawai.pegawai_id', 'left')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->whereIn('berkas_pegawai.pegawai_id', $pegawaiIds)
                ->orderBy('pegawai.nama', 'ASC')
                ->orderBy('berkas_pegawai.id', 'DESC')
                ->findAll();

            $data = [];
            foreach ($rows as $i => $r) {
                $namaLengkap = trim(trim((string) ($r['gelar_depan'] ?? '')) . ' ' . trim((string) ($r['nama'] ?? '')) . ' ' . trim((string) ($r['gelar_belakang'] ?? '')));
                $data[] = [
                    $i + 1, $r['pegawai_id'] ?? '', (string) ($r['nik'] ?? ''), (string) ($r['nip'] ?? ''), $namaLengkap,
                    $r['nama_jabatan'] ?? '', $r['nama_unit'] ?? '', $r['nama'] ?? '', $r['keterangan'] ?? '',
                    $r['file'] ?? '', $r['path'] ?? '',
                ];
            }
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Berkas Pegawai');
            $decorateAndWrite($sheet, ['No', 'Pegawai ID', 'NIK', 'NIP', 'Nama Pegawai', 'Jabatan', 'Unit', 'Nama Berkas', 'Keterangan', 'File', 'Path'], $data, [2, 3]);
        }

        $filename = 'data_pegawai_lengkap_' . date('Ymd_His') . '.xlsx';
        $tmpFile = tempnam(sys_get_temp_dir(), 'pegawai_export_lengkap_');
        $writer = new WriterXlsx($spreadsheet);
        $writer->save($tmpFile);

        register_shutdown_function(static function () use ($tmpFile): void {
            if (is_file($tmpFile)) {
                @unlink($tmpFile);
            }
        });

        return $this->response->download($tmpFile, null)->setFileName($filename);
    }


    /**
     * ✏️ Form tambah/edit pegawai
     */
    public function form($id = null)
    {
        $pegawai = $id ? $this->pegawaiModel->find($id) : [];

        $sudahPunyaUser = false;

        if ($id) {
            $userModel = new \Modules\User\Models\UserModel();
            $sudahPunyaUser = $userModel
                ->where('pegawai_id', $id)
                ->countAllResults() > 0;
        }

        $data = [
            'title' => $id ? 'Edit Data Pegawai' : 'Tambah Data Pegawai',
            'pegawai' => $pegawai,
            'jabatan' => $this->jabatanModel->orderBy('urutan', 'ASC')->findAll(),
            'unitKerja' => $this->unitKerjaModel->orderBy('nama', 'ASC')->findAll(),
            'pegawaiList' => $this->pegawaiModel->select('id,nama')->orderBy('nama')->findAll(),

            // ⬇️ INI KUNCINYA
            'sudahPunyaUser' => $sudahPunyaUser,
        ];

        return view('Modules\Kepegawaian\Views\pegawai\admin\form', $data);
    }

    public function formAbsensiPolicy(int $id)
    {
        $pegawai = $this->pegawaiModel
            ->select('id, nama, nip, absensi_mode, absensi_radius_override, absensi_berlaku_mulai, absensi_berlaku_sampai, absensi_catatan')
            ->find($id);

        if (!$pegawai) {
            return redirect()->to(site_url('admin/pegawai'))->with('error', 'Pegawai tidak ditemukan.');
        }

        return view('Modules\Kepegawaian\Views\pegawai\admin\form_absensi_policy', [
            'title' => 'Kebijakan Absensi Lokasi',
            'pegawai' => $pegawai,
            'canPersistAbsensiPolicy' => $this->canPersistAbsensiPolicy(),
        ]);
    }

    public function saveAbsensiPolicy(int $id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        if (!$pegawai) {
            return redirect()->to(site_url('admin/pegawai'))->with('error', 'Pegawai tidak ditemukan.');
        }

        if (!$this->canPersistAbsensiPolicy()) {
            return redirect()->back()->with('error', 'Kolom kebijakan absensi belum tersedia. Import SQL terlebih dahulu.');
        }

        $policy = $this->normalizeAbsensiPolicyInput($this->request->getPost());
        $this->pegawaiModel->update($id, $policy);

        if ($this->isAbsensiPolicyChanged($pegawai, $policy)) {
            $this->logAbsensiPolicyChange($id, $pegawai, $policy);
        }

        return redirect()->to(site_url('admin/pegawai/detil/' . $id))
            ->with('success', 'Kebijakan absensi lokasi berhasil diperbarui.');
    }


    /**
     * 📥 Import dari Excel
     */
    public function formImport()
    {
        return view('Modules\Kepegawaian\Views\pegawai\admin\import');
    }

    public function import()
    {
        $file = $this->request->getFile('file_excel');
        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $ext = $file->getClientExtension();
        if (!in_array($ext, ['xls', 'xlsx'])) {
            return redirect()->back()->with('error', 'Hanya file Excel (.xls / .xlsx) yang diperbolehkan.');
        }

        $reader = $ext === 'xls' ? new Xls() : new Xlsx();
        $spreadsheet = $reader->load($file->getTempName());
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $errors = [];
        $imported = 0;

        foreach ($rows as $i => $r) {
            if ($i == 0) continue;
            [$nama, $nik, $nip, $kelompok, $jabatan_id, $unit_id, $jenis_kepegawaian, $jenis_kelamin, $tempat_lahir, $tanggal_lahir, $email, $no_hp] = $r;

            if (!$nama || !$nik) {
                $errors[] = "Baris $i: Nama atau NIK kosong.";
                continue;
            }

            if ($this->pegawaiModel->where('nik', $nik)->countAllResults() > 0) {
                $errors[] = "Baris $i: NIK $nik sudah ada.";
                continue;
            }

            $this->pegawaiModel->insert([
                'gelar_depan' => null,
                'nama' => $nama,
                'gelar_belakang' => null,
                'nik' => $nik,
                'nip' => $nip,
                'kelompok' => strtolower($kelompok),
                'jabatan_id' => $jabatan_id,
                'unit_id' => $unit_id,
                'jenis_kepegawaian' => $jenis_kepegawaian,
                'jenis_kelamin' => $jenis_kelamin,
                'tempat_lahir' => $tempat_lahir,
                'tanggal_lahir' => date('Y-m-d', strtotime($tanggal_lahir)),
                'email' => $email,
                'no_hp' => $no_hp,
            ]);
            $imported++;
        }

        if ($errors) {
            session()->setFlashdata('error', implode('<br>', $errors));
        }

        if ($imported > 0) {
            session()->setFlashdata('success', "$imported pegawai berhasil diimpor.");
        }

        return redirect()->to(site_url('pegawai'));
    }

    /**
     * 💾 Simpan data pegawai
     */
    public function save()
    {
        $data = $this->request->getPost();
        $id   = $data['id'] ?? null;
        $existingPegawai = $id ? $this->pegawaiModel->find($id) : null;
        $status = $data['status'] ?? ($existingPegawai['status'] ?? 'aktif');

        if (!in_array($status, ['aktif', 'nonaktif'], true)) {
            $status = 'aktif';
        }

        $validation = \Config\Services::validation();

        // --- Aturan dasar ---
        $rules = [
            'nama'   => 'required',
            'nik'    => $id 
                ? "required|numeric|exact_length[16]|is_unique[pegawai.nik,id,{$id}]"
                : "required|numeric|exact_length[16]|is_unique[pegawai.nik]",
            'kelompok'      => 'required',
            'jenis_kelamin' => 'required',
            'email'         => $id
                ? "required|valid_email|is_unique[pegawai.email,id,{$id}]"
                : 'required|valid_email|is_unique[pegawai.email]',
            'no_hp'         =>  'required|min_length[8]',

        ];

        // --- Aturan tambahan berdasarkan jenis kepegawaian ---
        $jenis = $data['jenis_kepegawaian'] ?? '';

        if ($jenis === 'PNS') {
            $rules['nip']      = 'required';
            $rules['golongan'] = 'required';
            $rules['pangkat']  = 'required';
        } elseif ($jenis === 'PPPK') {
            $rules['nip']      = 'required';
            $rules['golongan'] = 'permit_empty';
            $rules['pangkat']  = 'permit_empty';
        } else {
            // Non-PNS dan Non-PPPK (Tenaga Pendukung, Magang, dll)
            $rules['nip']      = 'permit_empty';
            $rules['golongan'] = 'permit_empty';
            $rules['pangkat']  = 'permit_empty';
        }

        // --- Jalankan validasi ---
        if (! $validation->setRules($rules)->run($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $emailBaru = trim((string) ($data['email'] ?? ''));
        $userModelSync = new \Modules\User\Models\UserModel();
        $userConflictQuery = $userModelSync->where('username', $emailBaru);
        if ($id) {
            $userConflictQuery->where('pegawai_id !=', (int) $id);
        }
        if ($userConflictQuery->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email tersebut sudah digunakan sebagai username akun login lain.');
        }

        // --- Siapkan data untuk disimpan ---
        $saveData = [
            'nik'               => $data['nik'],
            'gelar_depan'       => trim((string) ($data['gelar_depan'] ?? '')) ?: null,
            'nama'              => $data['nama'],
            'gelar_belakang'    => trim((string) ($data['gelar_belakang'] ?? '')) ?: null,
            'alamat'            => $data['alamat'] ?? '',
            'jenis_kelamin'     => $data['jenis_kelamin'],
            'tempat_lahir'      => $data['tempat_lahir'] ?? '',
            'tanggal_lahir'     => $data['tanggal_lahir'] ?? null,
            'email'             => $emailBaru,
            'no_hp'             => $data['no_hp'] ?? '',
            'kelompok'          => $data['kelompok'],
            'jabatan_id'        => $data['jabatan_id'] ?? null,
            'unit_id'           => $data['unit_id'] ?? null,
            'jenis_kepegawaian' => $jenis,
            'status'            => $status,
        ];

        $hasPolicyInput = array_key_exists('absensi_mode', $data)
            || array_key_exists('absensi_radius_override', $data)
            || array_key_exists('absensi_berlaku_mulai', $data)
            || array_key_exists('absensi_berlaku_sampai', $data)
            || array_key_exists('absensi_catatan', $data);
        $policy = $hasPolicyInput ? $this->normalizeAbsensiPolicyInput($data) : null;
        if ($hasPolicyInput && $this->canPersistAbsensiPolicy()) {
            $saveData = array_merge($saveData, $policy);
        }

        // --- Tambahan sesuai status kepegawaian ---
        if ($jenis === 'PNS') {
            $saveData['nip']      = $data['nip'] ?? '';
            $saveData['golongan'] = $data['golongan'] ?? '';
            $saveData['pangkat']  = $data['pangkat'] ?? '';
        } elseif ($jenis === 'PPPK') {
            $saveData['nip']      = $data['nip'] ?? '';
            $saveData['golongan'] = null;
            $saveData['pangkat']  = null;
        } else {
            // reset field biar tidak ada sisa data lama
            $saveData['nip']      = null;
            $saveData['golongan'] = null;
            $saveData['pangkat']  = null;
        }

        // --- Upload foto jika ada ---
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
            $fotoError = $this->validateImageUpload($foto, 'foto');
            if ($fotoError !== null) {
                return redirect()->back()->withInput()->with('error', $fotoError);
            }
        }
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            $foto->move('uploads/foto_pegawai', $newName);
            $saveData['foto'] = $newName;
        }

         // --- Upload tanda tangan jika ada ---
        $tanda_tangan = $this->request->getFile('tanda_tangan');
        if ($tanda_tangan && $tanda_tangan->getError() !== UPLOAD_ERR_NO_FILE) {
            $ttdError = $this->validateImageUpload($tanda_tangan, 'tanda tangan');
            if ($ttdError !== null) {
                return redirect()->back()->withInput()->with('error', $ttdError);
            }
        }
        if ($tanda_tangan && $tanda_tangan->isValid() && !$tanda_tangan->hasMoved()) {
            $newName = $tanda_tangan->getRandomName();
            $tanda_tangan->move('uploads/tanda_tangan', $newName);
            $saveData['berkas_tanda_tangan'] = $newName;
        }

        // --- Simpan / update ke database ---
        if ($id) {
            $this->pegawaiModel->update($id, $saveData);
            $pegawaiId = $id;
            $msg = 'Data pegawai berhasil diperbarui.';
        } else {
            $this->pegawaiModel->insert($saveData);
            $pegawaiId = $this->pegawaiModel->getInsertID();
            $msg = 'Data pegawai berhasil ditambahkan.';
        }

        if ($hasPolicyInput && $this->canPersistAbsensiPolicy() && $this->isAbsensiPolicyChanged($existingPegawai, $policy)) {
            $this->logAbsensiPolicyChange($pegawaiId, $existingPegawai, $policy);
        }

        // Sinkronkan status & username (email) user sesuai data pegawai jika akun user sudah ada.
        $userUpdate = [];
        if (!empty($saveData['status'])) {
            $userUpdate['status'] = $saveData['status'];
        }
        if ($id && $emailBaru !== '' && strtolower((string) ($existingPegawai['email'] ?? '')) !== strtolower($emailBaru)) {
            $userUpdate['username'] = $emailBaru;
            if ((int) session('pegawai_id') === (int) $pegawaiId) {
                session()->set('username', $emailBaru);
            }
        }
        if (!empty($userUpdate)) {
            $userModelSync->where('pegawai_id', $pegawaiId)
                ->set($userUpdate)
                ->update();
        }

        // ===================================================
        // BUAT AKUN USER PEGAWAI (OPSIONAL VIA CHECKBOX)
        // ===================================================
        if ($this->request->getPost('buat_user')) {

            $userModel = new \Modules\User\Models\UserModel();

            // Cek apakah pegawai sudah punya akun
            $userExist = $userModel
                ->where('pegawai_id', $pegawaiId)
                ->first();

            if (! $userExist) {

                // Username = email (wajib unik)
                $username = $data['email'];

                $usernameUsed = $userModel
                    ->where('username', $username)
                    ->first();

                if (! $usernameUsed) {

                    $userModel->insert([
                        'pegawai_id'    => $pegawaiId,
                        'username'      => $username,
                        'password_hash' => password_hash($data['no_hp'], PASSWORD_BCRYPT),
                        'level'         => 'biasa',
                        'status'        => 'aktif',
                    ]);

                    $msg .= ' Akun login pegawai berhasil dibuat.';
                }
            }
        }

        return redirect()->to(site_url('admin/pegawai'))->with('success', $msg);
    }

    private function canPersistAbsensiPolicy(): bool
    {
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('pegawai');

        $required = [
            'absensi_mode',
            'absensi_radius_override',
            'absensi_berlaku_mulai',
            'absensi_berlaku_sampai',
            'absensi_catatan',
        ];

        return count(array_intersect($required, $fields)) === count($required);
    }

    private function normalizeAbsensiPolicyInput(array $data): array
    {
        $mode = (string) ($data['absensi_mode'] ?? 'unit_radius');
        $mode = in_array($mode, ['unit_radius', 'bebas_radius'], true) ? $mode : 'unit_radius';

        $radiusOverrideRaw = trim((string) ($data['absensi_radius_override'] ?? ''));
        $radiusOverride = null;
        if ($mode === 'unit_radius' && $radiusOverrideRaw !== '' && is_numeric($radiusOverrideRaw)) {
            $radiusOverride = max(0, (int) $radiusOverrideRaw);
        }

        $berlakuMulai = trim((string) ($data['absensi_berlaku_mulai'] ?? '')) ?: null;
        $berlakuSampai = trim((string) ($data['absensi_berlaku_sampai'] ?? '')) ?: null;
        $catatan = trim((string) ($data['absensi_catatan'] ?? '')) ?: null;

        if ($berlakuMulai !== null && $berlakuSampai !== null && $berlakuMulai > $berlakuSampai) {
            [$berlakuMulai, $berlakuSampai] = [$berlakuSampai, $berlakuMulai];
        }

        return [
            'absensi_mode' => $mode,
            'absensi_radius_override' => $radiusOverride,
            'absensi_berlaku_mulai' => $berlakuMulai,
            'absensi_berlaku_sampai' => $berlakuSampai,
            'absensi_catatan' => $catatan,
        ];
    }

    private function isAbsensiPolicyChanged(?array $before, array $after): bool
    {
        if ($before === null) {
            return true;
        }

        $beforeNorm = [
            'absensi_mode' => (string) ($before['absensi_mode'] ?? 'unit_radius'),
            'absensi_radius_override' => isset($before['absensi_radius_override']) ? (int) $before['absensi_radius_override'] : null,
            'absensi_berlaku_mulai' => $before['absensi_berlaku_mulai'] ?? null,
            'absensi_berlaku_sampai' => $before['absensi_berlaku_sampai'] ?? null,
            'absensi_catatan' => $before['absensi_catatan'] ?? null,
        ];

        return $beforeNorm !== $after;
    }

    private function logAbsensiPolicyChange(int $pegawaiId, ?array $before, array $after): void
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('pegawai_absensi_policy_log')) {
            return;
        }

        $db->table('pegawai_absensi_policy_log')->insert([
            'pegawai_id' => $pegawaiId,
            'mode_lama' => $before['absensi_mode'] ?? null,
            'mode_baru' => $after['absensi_mode'],
            'radius_lama' => $before['absensi_radius_override'] ?? null,
            'radius_baru' => $after['absensi_radius_override'],
            'berlaku_mulai_lama' => $before['absensi_berlaku_mulai'] ?? null,
            'berlaku_mulai_baru' => $after['absensi_berlaku_mulai'],
            'berlaku_sampai_lama' => $before['absensi_berlaku_sampai'] ?? null,
            'berlaku_sampai_baru' => $after['absensi_berlaku_sampai'],
            'catatan_lama' => $before['absensi_catatan'] ?? null,
            'catatan_baru' => $after['absensi_catatan'],
            'diubah_oleh' => (int) (session('pegawai_id') ?? 0),
            'diubah_pada' => date('Y-m-d H:i:s'),
        ]);
    }



    /**
     * 🗑️ Hapus pegawai
     */
    public function delete($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        if (!$pegawai) {
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan.');
        }

        if (($pegawai['status'] ?? 'aktif') === 'nonaktif') {
            return redirect()->back()->with('info', 'Pegawai sudah berstatus nonaktif.');
        }

        // Soft delete: nonaktifkan pegawai agar histori tetap utuh.
        $this->pegawaiModel->update($id, [
            'status' => 'nonaktif',
        ]);

        // Sinkronkan akun user terkait (jika ada) agar tidak bisa login.
        $userModel = new \Modules\User\Models\UserModel();
        $userModel->where('pegawai_id', $id)->set([
            'status' => 'nonaktif',
        ])->update();

        return redirect()->back()->with('success', 'Pegawai berhasil dinonaktifkan.');
    }

    public function activate($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        if (!$pegawai) {
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan.');
        }
        $this->pegawaiModel->update($id, ['status' => 'aktif']);
        $userModel = new \Modules\User\Models\UserModel();
        $userModel->where('pegawai_id', $id)->set(['status' => 'aktif'])->update();
        return redirect()->back()->with('success', 'Pegawai berhasil diaktifkan.');
    }

    /**
     * 🔍 Detail pegawai + relasi
     */
    public function detil($id)
    {
        $pegawai = $this->pegawaiModel
            ->select('pegawai.*, jabatan.nama AS nama_jabatan, unit_kerja.nama AS nama_unit')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->find($id);

        if (!$pegawai) {
            return redirect()->to(site_url('admin/pegawai'))->with('error', 'Data pegawai tidak ditemukan.');
        }

        // Hitung masa kerja aktual untuk pegawai yang sedang login
        $sk_terbaru = $this->riwayatSkModel
            ->where('pegawai_id', $id)
            ->orderBy('tanggal_sk', 'DESC')
            ->first();
        if ($sk_terbaru) {
            // Ambil tanggal SK terakhir
            $tanggal_sk = new \DateTime($sk_terbaru['tanggal_sk']);
            $hari_ini   = new \DateTime();

            // Hitung selisih sejak tanggal SK
            $interval = $hari_ini->diff($tanggal_sk);

            // Tambahkan selisih ke masa kerja awal
            $masa_kerja_tahun = (int)$sk_terbaru['masa_kerja_tahun'] + $interval->y;
            $masa_kerja_bulan = (int)$sk_terbaru['masa_kerja_bulan'] + $interval->m;

            // Jika bulan lebih dari 12, ubah ke tahun
            if ($masa_kerja_bulan >= 12) {
                $masa_kerja_tahun += floor($masa_kerja_bulan / 12);
                $masa_kerja_bulan = $masa_kerja_bulan % 12;
            }

            // Tambahkan ke array untuk dikirim ke view
            $sk_terbaru['masa_kerja_tahun_aktual'] = $masa_kerja_tahun;
            $sk_terbaru['masa_kerja_bulan_aktual'] = $masa_kerja_bulan;
        }

        $atasanLangsung = $this->resolveAtasanLangsungInfo($pegawai);
        $pltInfoMap = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getActivePltInfoByPegawaiIds([(int) $id]);

        $data = [
            'title' => 'Profil Pegawai',
            'pegawai' => $pegawai,
            'atasan_langsung' => $atasanLangsung,
            'plt_aktif' => $pltInfoMap[(int) $id]['labels'] ?? [],
            'sk_terbaru' => $sk_terbaru,
            'berkas' => $this->berkasModel->where('pegawai_id', $id)->findAll(),
            'riwayat_sk' => $this->riwayatSkModel->where('pegawai_id', $id)->orderBy('tanggal_sk', 'DESC')->findAll(),
            'riwayat_pendidikan' => $this->riwayatPendidikanModel->where('pegawai_id', $id)->orderBy('tahun_lulus', 'DESC')->findAll(),
            'riwayat_cuti' => $this->cutiModel
                ->select('riwayat_cuti.*, cuti_jenis.nama AS jenis_cuti')
                ->join('cuti_jenis', 'cuti_jenis.id = riwayat_cuti.jenis_cuti_id', 'left')
                ->where('riwayat_cuti.pegawai_id', $id)
                ->orderBy('riwayat_cuti.created_at', 'DESC')
                ->findAll(),
            'riwayat_pelatihan' => $this->riwayatPelatihanModel->where('pegawai_id', $id)->orderBy('tahun', 'DESC')->findAll(),
            'daftar_pegawai' => $this->pegawaiModel->orderBy('nama', 'ASC')->findAll(),
        ];

        return view('Modules\Kepegawaian\Views\pegawai\admin\detil', $data);
    }

    /**
     * Ambil informasi atasan langsung pegawai berdasarkan pengaturan_struktur (definitif / Plt / Plh).
     */
    private function resolveAtasanLangsungInfo(array $pegawai): ?array
    {
        $pegawaiId = (int) ($pegawai['id'] ?? 0);
        if ($pegawaiId < 1) {
            return null;
        }

        $strukturModel = new PengaturanStrukturModel();
        $detail = $strukturModel->getAtasanPegawaiDetail($pegawaiId);

        if (!empty($detail['pegawai_id'])) {
            $atasanRow = $this->pegawaiModel
                ->select('id, nama, gelar_depan, gelar_belakang, nip')
                ->find((int) $detail['pegawai_id']);

            if ($atasanRow) {
                $unitRow = !empty($detail['unit_kerja_id'])
                    ? $this->unitKerjaModel->select('nama, singkatan')->find((int) $detail['unit_kerja_id'])
                    : null;

                return [
                    'status'        => 'found',
                    'id'            => (int) $atasanRow['id'],
                    'nama'          => $atasanRow['nama'] ?? '',
                    'gelar_depan'   => $atasanRow['gelar_depan'] ?? '',
                    'gelar_belakang'=> $atasanRow['gelar_belakang'] ?? '',
                    'nip'           => $atasanRow['nip'] ?? '',
                    'jabatan_label' => (string) ($detail['jabatan_label'] ?? '-'),
                    'unit_label'    => (string) ($unitRow['singkatan'] ?: ($unitRow['nama'] ?? '')),
                    'is_plt'        => !empty($detail['is_plt']),
                    'jenis_plt'     => (string) ($detail['jenis_plt'] ?? ''),
                ];
            }
        }

        // Cek apakah ada relasi di pengaturan_struktur namun posisi atasan sedang kosong
        $jabatanId = (int) ($pegawai['jabatan_id'] ?? 0);
        $unitId = (int) ($pegawai['unit_id'] ?? 0);
        if ($jabatanId > 0 && $unitId > 0) {
            $db = db_connect();
            $rel = $db->table('pengaturan_struktur ps')
                ->select('ps.atasan_jabatan_id, ps.atasan_unit_kerja_id, j.nama AS nama_jabatan, u.nama AS nama_unit, u.singkatan AS singkatan_unit')
                ->join('jabatan j', 'j.id = ps.atasan_jabatan_id', 'left')
                ->join('unit_kerja u', 'u.id = ps.atasan_unit_kerja_id', 'left')
                ->where('ps.jabatan_id', $jabatanId)
                ->where('ps.unit_kerja_id', $unitId)
                ->get()
                ->getRowArray();

            if ($rel) {
                $isSelfRoot = ((int) $rel['atasan_jabatan_id'] === $jabatanId && (int) $rel['atasan_unit_kerja_id'] === $unitId);
                return [
                    'status'        => $isSelfRoot ? 'puncak' : 'kosong',
                    'jabatan_label' => (string) ($rel['nama_jabatan'] ?? '-'),
                    'unit_label'    => (string) ($rel['singkatan_unit'] ?: ($rel['nama_unit'] ?? '')),
                ];
            }
        }

        return ['status' => 'unmapped'];
    }

    private function validateImageUpload($file, string $label): ?string
    {
        if (!$file->isValid()) {
            return 'Upload ' . $label . ' tidak valid.';
        }

        $maxBytes = 2 * 1024 * 1024;
        if ((int) $file->getSize() > $maxBytes) {
            return 'Ukuran file ' . $label . ' maksimal 2MB.';
        }

        $ext = strtolower((string) $file->getClientExtension());
        $mime = strtolower((string) $file->getClientMimeType());
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
            return 'Format file ' . $label . ' harus JPG, JPEG, PNG, atau WEBP.';
        }

        return null;
    }
}
