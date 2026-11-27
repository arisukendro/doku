<?php
// *********************
// Berkas   : modules\Perjadin\Models\SuratTugasModel.php
// Author   : arisukendro@gmail.com
// App      : Doku
// **********************


namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class SuratTugasModel extends Model
{
    protected $table = 'surat_tugas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nomor', 'jenis_st', 'jenis_penandatangan', 'nama_penandatangan','status_jabatan_penandatangan',
        'tempat_ttd', 'tanggal_ditandatangani', 'dasar', 'keperluan',
        'tanggal_berangkat', 'tanggal_pulang'
    ];

    protected $lokasiModel;
    protected $pegawaiModel;

    public function __construct()
    {
        parent::__construct();
        $this->lokasiModel  = new LokasiModel();
        $this->pegawaiModel = new SuratTugasPegawaiModel();
    }

    private function containsAllWords(string $haystack, string $input): bool
    {
        $haystack = strtolower($haystack);
        $words = explode(' ', strtolower($input));
        foreach ($words as $word) {
            if (strlen($word) < 2) continue; // abaikan kata sangat pendek
            if (stripos($haystack, $word) === false) {
                return false;
            }
        }
        return true;
    }

    public function getAllWithLokasi(array $filters = [])
    {
        
        // Urutkan berdasar tanggal ditandatangani (terbaru dulu).
        // Fallback ke id agar urutan stabil bila tanggal sama/kosong.
        $builder = $this->select('*')
            ->orderBy('tanggal_ditandatangani', 'desc')
            ->orderBy('id', 'desc');

        // Filter Tahun
        if (!empty($filters['tahun'])) {
            $builder->where("YEAR(tanggal_ditandatangani)", $filters['tahun']);
        }

        $list = $builder->findAll();

        foreach ($list as &$row) {
            // Ambil Lokasi
            $lokasi = $this->lokasiModel
                ->where('surat_tugas_id', $row['id'])
                ->findAll();
            $row['lokasi'] = $lokasi;

            // Ambil Pegawai ditugaskan
            $pegawai = $this->pegawaiModel
                ->select('pegawai.*, jabatan.urutan AS urutan_jabatan')
                ->join('pegawai', 'pegawai.id = surat_tugas_pegawai.pegawai_id')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('surat_tugas_pegawai.surat_tugas_id', $row['id'])
                ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll();
            $row['pegawai'] = $pegawai;

            // Filter: Nomor
            if (!empty($filters['nomor']) && !$this->containsAllWords($row['nomor'] ?? '', $filters['nomor'])) {
                $row = null;
                continue;
            }

            // Filter: Keperluan
            if (!empty($filters['keperluan']) && !$this->containsAllWords($row['keperluan'] ?? '', $filters['keperluan'])) {
                $row = null;
                continue;
            }

            // Filter: Lokasi
            if (!empty($filters['lokasi'])) {
                $lokText = '';
                foreach ($lokasi as $lok) {
                    $lokText .= ' ' . $lok['nama_lokasi'] . ' ' . $lok['kota_lokasi'];
                }
                if (!$this->containsAllWords($lokText, $filters['lokasi'])) {
                    $row = null;
                    continue;
                }
            }

            // Filter: Pegawai
            if (!empty($filters['pegawai'])) {
                $match = false;
                foreach ($pegawai as $pgw) {
                    if ($this->containsAllWords($pgw['nama'], $filters['pegawai'])) {
                        $match = true;
                        break;
                    }
                }
                if (!$match) {
                    $row = null;
                    continue;
                }
            }
        }

        return array_values(array_filter($list));
    }

    public function getTahunList(): array
    {
        return $this->select('YEAR(tanggal_ditandatangani) as tahun')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->findAll();
    }

    /**
     * Ambil daftar tahun unik per jenis_st (apbn, pilgub, pilbup) terurut menurun.
     */
    public function getTahunListByJenis(): array
    {
        $rows = $this->db->table($this->table)
            ->select('LOWER(jenis_st) AS jenis, YEAR(tanggal_ditandatangani) AS tahun', false)
            ->where('tanggal_ditandatangani IS NOT NULL', null, false)
            ->groupBy('LOWER(jenis_st), YEAR(tanggal_ditandatangani)', false)
            ->orderBy('tahun', 'DESC')
            ->get()
            ->getResultArray();

        $map = [
            'apbn'   => [],
            'pilgub' => [],
            'pilbup' => [],
        ];

        foreach ($rows as $r) {
            $jenis = (string) ($r['jenis'] ?? '');
            $tahun = (int) ($r['tahun'] ?? 0);
            if ($tahun > 0 && isset($map[$jenis]) && !in_array($tahun, $map[$jenis], true)) {
                $map[$jenis][] = $tahun;
            }
        }

        return $map;
    }

    public function getByIdWithRelations($id)
    {
        // Ambil surat
        $surat = $this->find($id);
        if (!$surat) return null;

        // Ambil personil dengan join jabatan & unit kerja
        $pegawai = $this->db->table('surat_tugas_pegawai')
            ->select('
                pegawai.*,
                pegawai.id AS pegawai_id,
                jabatan.urutan AS urutan_jabatan,
                jabatan.nama AS nama_jabatan,
                unit_kerja.nama AS nama_unit
            ')
            ->join('pegawai', 'pegawai.id = surat_tugas_pegawai.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('surat_tugas_pegawai.surat_tugas_id', $id)
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->get()->getResultArray();

        // Ambil lokasi
        $lokasi = $this->db->table('surat_tugas_lokasi')
            ->where('surat_tugas_id', $id)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        // Gabungkan
        $surat['pegawai'] = $pegawai;
        $surat['lokasi']  = $lokasi;

        return $surat;
    }


    public function getDetail($id)
    {
        helper(['Modules\Core\Helpers\text']);

        $surat = $this->find($id);
        if (!$surat) return null;

        // Model lain
        $lokasiModel       = new \Modules\Perjadin\Models\LokasiModel();
        $menimbangModel    = new \Modules\Perjadin\Models\MenimbangModel();
        $appModel          = new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel();
        $pengaturanSTModel = new \Modules\Perjadin\Models\PengaturanSuratTugasModel();

        // Ambil lokasi
        $lokasi = $lokasiModel
            ->where('surat_tugas_id', $id)
            ->orderBy('id', 'ASC')
            ->findAll();

        // Ambil pegawai dengan JOIN jabatan + unit kerja
        $pegawai = $this->db->table('surat_tugas_pegawai')
            ->select('
                pegawai.*,
                pegawai.id AS pegawai_id,
                jabatan.urutan AS urutan_jabatan,
                jabatan.nama AS nama_jabatan,
                unit_kerja.nama AS nama_unit
            ')
            ->join('pegawai', 'pegawai.id = surat_tugas_pegawai.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('surat_tugas_pegawai.surat_tugas_id', $id)
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->get()->getResultArray();

        // Tambahkan jabatan_final
        foreach ($pegawai as &$pg) {
            if (!empty($pg['nama_jabatan_fungsional'])) {
                $pg['jabatan_fungsional_final'] =
                    $pg['nama_jabatan'] . ' (' . $pg['nama_jabatan_fungsional'] . ')';
            } else {
                $pg['jabatan_fungsional_final'] =
                    $pg['nama_jabatan'] . ' (' . $pg['nama_unit'] . ')';
            }
        }

        // Menimbang
        $menimbang = $menimbangModel
            ->where('jenis_st', $surat['jenis_st'])
            ->orderBy('urutan', 'asc')
            ->findAll();

        // Pengaturan instansi
        $pengaturan = $appModel->find(1);

        $surat['nomor_st'] = $surat['nomor'];
        $surat['lama'] = hitungHari($surat['tanggal_berangkat'], $surat['tanggal_pulang']);

        // Penandatangan
        $jenisTTD = $surat['jenis_penandatangan'] ?? null;
        $settingST = $pengaturanSTModel->find(1);
        $idTTD = $settingST[$jenisTTD . '_id'] ?? null;

        $pegawaiDb = new \Modules\Kepegawaian\Models\PegawaiModel();
        $pegawaiTTD = $pegawaiDb->find($idTTD);

        $surat['nama_ttd'] = $surat['nama_penandatangan'];
        $surat['jabatan_ttd'] = jenis_penandatangan_label($jenisTTD);
        $surat['instansi_ttd'] = 'KPU';

        // Return final
        return [
            'id'                => $id,
            'nomor_st'          => $surat['nomor_st'],
            'tanggal_st'        => $surat['tanggal_ditandatangani'],
            'kabkota'           => $pengaturan['kabkota'],
            'nama_kota'         => $pengaturan['nama_kota'],
            'alamat'            => $pengaturan['alamat'],
            'email'             => $pengaturan['email'],
            'website'           => $pengaturan['website'],
            'jenis_st'          => $surat['jenis_st'],
            'keperluan'         => $surat['keperluan'],
            'dasar'             => $surat['dasar'],
            'tanggal_berangkat' => $surat['tanggal_berangkat'],
            'tanggal_kembali'   => $surat['tanggal_pulang'],
            'lama'              => $surat['lama'],
            'nama_ttd'          => $surat['nama_ttd'],
            'jabatan_ttd'       => $surat['jabatan_ttd'],
            'status_jabatan_ttd'=> $surat['status_jabatan_penandatangan'] ?? '',
            'instansi_ttd'      => $surat['instansi_ttd'],
            'personil'          => $pegawai,
            'lokasi'            => $lokasi,
            'menimbang'         => $menimbang,
        ];

    }


}
