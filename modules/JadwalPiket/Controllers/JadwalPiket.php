<?php

namespace Modules\JadwalPiket\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\JadwalPiket\Models\JadwalPiketModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class JadwalPiket extends BaseController
{
    private const JENIS_PIKET = [
        'front_office' => 'Front Office',
        'ppid' => 'PPID',
    ];

    private const SHIFT_BY_JENIS = [
        'front_office' => [
            'pagi' => [
                'label' => 'Shift Pagi',
                'jam_mulai' => '08:00',
                'jam_selesai' => '20:00',
            ],
            'malam' => [
                'label' => 'Shift Malam',
                'jam_mulai' => '20:00',
                'jam_selesai' => '08:00',
            ],
        ],
        'ppid' => [
            'ppid' => [
                'label' => 'PPID',
                'jam_mulai' => '',
                'jam_selesai' => '',
            ],
        ],
    ];

    protected $jadwalPiketModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->jadwalPiketModel = new JadwalPiketModel();
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index()
    {
        $bulan = (int) ($this->request->getGet('bulan') ?: date('n'));
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $startDate = sprintf('%04d-%02d-01', $tahun, $bulan);
        $endDate = date('Y-m-t', strtotime($startDate));

        $jadwalList = $this->jadwalPiketModel
            ->select('jadwal_piket.*, pegawai.nama, jabatan.nama AS nama_jabatan')
            ->join('pegawai', 'pegawai.id = jadwal_piket.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('jadwal_piket.tanggal >=', $startDate)
            ->where('jadwal_piket.tanggal <=', $endDate)
            ->orderBy('jadwal_piket.tanggal', 'ASC')
            ->orderBy('jadwal_piket.jenis_piket', 'ASC')
            ->orderBy('jadwal_piket.shift_key', 'ASC')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $jadwalMap = [];
        foreach ($jadwalList as $item) {
            $slotKey = $item['jenis_piket'] === 'ppid' ? 'ppid' : (string) $item['shift_key'];
            $jadwalMap[$item['tanggal']][$item['jenis_piket']][$slotKey][] = $item;
        }

        $calendarRows = [];
        $cursor = strtotime($startDate);
        $endCursor = strtotime($endDate);
        while ($cursor <= $endCursor) {
            $tanggal = date('Y-m-d', $cursor);
            $calendarRows[] = [
                'tanggal' => $tanggal,
                'hari' => nama_hari_indonesia($tanggal),
                'slots' => $jadwalMap[$tanggal] ?? [],
            ];
            $cursor = strtotime('+1 day', $cursor);
        }

        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan, unit_kerja.nama AS nama_unit')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $distinctPegawai = [];
        foreach ($jadwalList as $item) {
            if (!empty($item['pegawai_id'])) {
                $distinctPegawai[(int) $item['pegawai_id']] = true;
            }
        }

        $totalHari = count($calendarRows);
        $occupiedSlots = [
            'front_office' => [
                'pagi' => [],
                'malam' => [],
            ],
            'ppid' => [
                'ppid' => [],
            ],
        ];

        foreach ($jadwalList as $item) {
            $jenisPiket = (string) ($item['jenis_piket'] ?? '');
            $slotKey = $jenisPiket === 'ppid' ? 'ppid' : (string) ($item['shift_key'] ?? '');
            $tanggal = (string) ($item['tanggal'] ?? '');

            if ($tanggal === '' || !isset($occupiedSlots[$jenisPiket][$slotKey])) {
                continue;
            }

            $occupiedSlots[$jenisPiket][$slotKey][$tanggal] = true;
        }

        $data = [
            'title' => 'Jadwal Piket',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bulanLabel' => bulanIndo($bulan),
            'jenisPiketList' => self::JENIS_PIKET,
            'shiftByJenis' => self::SHIFT_BY_JENIS,
            'calendarRows' => $calendarRows,
            'pegawaiList' => $pegawaiList,
            'canManage' => $this->canManage(),
            'stats' => [
                'front_office_pagi' => [
                    'total' => $totalHari,
                    'terisi' => count($occupiedSlots['front_office']['pagi']),
                ],
                'front_office_malam' => [
                    'total' => $totalHari,
                    'terisi' => count($occupiedSlots['front_office']['malam']),
                ],
                'ppid' => [
                    'total' => $totalHari,
                    'terisi' => count($occupiedSlots['ppid']['ppid']),
                ],
                'pegawai_terjadwal' => count($distinctPegawai),
            ],
        ];

        return view('Modules\JadwalPiket\Views\index', $data);
    }

    public function store()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengubah jadwal piket.');
        }

        $payload = $this->validatedPayload();
        if ($payload === null) {
            return redirect()->back()->with('error', 'Data jadwal piket tidak valid.');
        }

        $pegawaiIds = $payload['pegawai_ids'];
        unset($payload['pegawai_ids']);

        $existingPegawai = $this->existingPegawaiInSlot($payload['tanggal'], $payload['jenis_piket'], $payload['shift_key'], $pegawaiIds);
        if (!empty($existingPegawai)) {
            return redirect()->back()->with('error', 'Ada pegawai yang sudah terjadwal pada slot piket tersebut.');
        }

        $actorId = (int) (session('pegawai_id') ?? 0);
        foreach ($pegawaiIds as $pegawaiId) {
            $row = $payload;
            $row['pegawai_id'] = $pegawaiId;
            $row['created_by'] = $actorId;
            $row['updated_by'] = $actorId;
            $this->jadwalPiketModel->insert($row);
        }

        return redirect()->back()->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengubah jadwal piket.');
        }

        $existing = $this->jadwalPiketModel->find((int) $id);
        if (!$existing) {
            return redirect()->back()->with('error', 'Jadwal piket tidak ditemukan.');
        }

        $payload = $this->validatedPayload();
        if ($payload === null) {
            return redirect()->back()->with('error', 'Data jadwal piket tidak valid.');
        }

        $pegawaiIds = $payload['pegawai_ids'];
        unset($payload['pegawai_ids']);
        if (count($pegawaiIds) !== 1) {
            return redirect()->back()->with('error', 'Edit jadwal hanya bisa untuk satu pegawai.');
        }

        $payload['pegawai_id'] = $pegawaiIds[0];

        if ($this->pegawaiExistsInSlot($payload['tanggal'], $payload['jenis_piket'], $payload['shift_key'], $payload['pegawai_id'], (int) $id)) {
            return redirect()->back()->with('error', 'Pegawai tersebut sudah ada pada slot piket yang sama.');
        }

        $payload['updated_by'] = (int) (session('pegawai_id') ?? 0);
        $this->jadwalPiketModel->update((int) $id, $payload);

        return redirect()->back()->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengubah jadwal piket.');
        }

        $existing = $this->jadwalPiketModel->find((int) $id);
        if (!$existing) {
            return redirect()->back()->with('error', 'Jadwal piket tidak ditemukan.');
        }

        $this->jadwalPiketModel->delete((int) $id);

        return redirect()->back()->with('success', 'Jadwal piket berhasil dihapus.');
    }

    private function validatedPayload(): ?array
    {
        $tanggal = (string) $this->request->getPost('tanggal');
        $jenisPiket = (string) $this->request->getPost('jenis_piket');
        $shiftKey = trim((string) $this->request->getPost('shift_key'));
        $pegawaiIds = $this->request->getPost('pegawai_id');

        if (!$tanggal || strtotime($tanggal) === false) {
            return null;
        }

        if (!array_key_exists($jenisPiket, self::JENIS_PIKET)) {
            return null;
        }

        if ($jenisPiket === 'ppid') {
            $shiftKey = 'ppid';
        } else {
            if (!isset(self::SHIFT_BY_JENIS[$jenisPiket][$shiftKey])) {
                return null;
            }
        }

        if (!is_array($pegawaiIds)) {
            $pegawaiIds = [$pegawaiIds];
        }

        $pegawaiIds = array_values(array_unique(array_map('intval', $pegawaiIds)));
        $pegawaiIds = array_values(array_filter($pegawaiIds, static fn(int $id): bool => $id > 0));
        if (empty($pegawaiIds)) {
            return null;
        }

        foreach ($pegawaiIds as $pegawaiId) {
            if (!$this->pegawaiModel->find($pegawaiId)) {
                return null;
            }
        }

        return [
            'tanggal' => date('Y-m-d', strtotime($tanggal)),
            'jenis_piket' => $jenisPiket,
            'shift_key' => $shiftKey,
            'pegawai_ids' => $pegawaiIds,
            'keterangan' => null,
        ];
    }

    private function existingPegawaiInSlot(string $tanggal, string $jenisPiket, ?string $shiftKey, array $pegawaiIds): array
    {
        if (empty($pegawaiIds)) {
            return [];
        }

        $builder = $this->jadwalPiketModel
            ->select('pegawai_id')
            ->where('tanggal', $tanggal)
            ->where('jenis_piket', $jenisPiket)
            ->whereIn('pegawai_id', $pegawaiIds);

        $builder->where('shift_key', $shiftKey);

        $rows = $builder->findAll();

        return array_map(static fn(array $row): int => (int) ($row['pegawai_id'] ?? 0), $rows);
    }

    private function pegawaiExistsInSlot(string $tanggal, string $jenisPiket, ?string $shiftKey, int $pegawaiId, ?int $ignoreId = null): bool
    {
        $builder = $this->jadwalPiketModel
            ->where('tanggal', $tanggal)
            ->where('jenis_piket', $jenisPiket)
            ->where('pegawai_id', $pegawaiId);

        $builder->where('shift_key', $shiftKey);

        if ($ignoreId !== null) {
            $builder->where('id !=', $ignoreId);
        }

        return $builder->countAllResults() > 0;
    }

    private function canManage(): bool
    {
        return (string) (session('level') ?? '') === 'admin'
            || ((string) (session('level') ?? '') === 'operator' && has_app_role('operator_jadwal_piket'));
    }
}
