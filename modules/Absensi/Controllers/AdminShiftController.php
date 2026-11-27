<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Absensi\Models\ShiftModel;
use Modules\Absensi\Models\PegawaiShiftModel;

class AdminShiftController extends BaseController
{
    protected $shift;
    protected $pegawaiShift;
    private const HARI_VALID = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];

    public function __construct()
    {
        $this->shift = new ShiftModel();
        $this->pegawaiShift = new PegawaiShiftModel();
    }

    // LIST + FILTER + PAGINATION
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $query = $this->shift;

        if ($keyword) {
            $query = $query->like('nama_shift', $keyword)
                           ->orLike('keterangan', $keyword);
        }

        $data['shifts'] = $query->orderBy('id', 'DESC')->paginate(10);
        $data['pager']  = $query->pager;
        $data['keyword'] = $keyword;
        $data['pegawaiTerkaitMap'] = [];

        $shiftIds = array_map(static fn(array $row): int => (int) $row['id'], $data['shifts']);
        if (!empty($shiftIds)) {
            $counts = $this->pegawaiShift
                ->select('shift_id, COUNT(*) AS total')
                ->whereIn('shift_id', $shiftIds)
                ->groupBy('shift_id')
                ->findAll();

            foreach ($counts as $row) {
                $data['pegawaiTerkaitMap'][(int) $row['shift_id']] = (int) $row['total'];
            }
        }

        return view('Modules\Absensi\Views\shift\index', $data);
    }

    // CREATE VIEW
    public function create()
    {
        return view('Modules\Absensi\Views\shift\form', [
            'title' => 'Tambah Shift',
            'action' => site_url('admin/shift/store'),
            'data' => null
        ]);
    }

    // STORE
    public function store()
    {
        $rules = [
            'nama_shift'       => 'required',
            'jam_masuk'        => 'required',
            'jam_pulang'       => 'required',
            'toleransi_masuk'  => 'required|integer',
            'toleransi_pulang' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hariAktifCsv = $this->buildHariAktifCsv();
        if ($hariAktifCsv === null) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal 1 hari aktif.');
        }

        $this->shift->save([
            'nama_shift'       => $this->request->getPost('nama_shift'),
            'prioritas'        => $this->request->getPost('prioritas') ?: 0,
            'jam_masuk'        => $this->request->getPost('jam_masuk'),
            'jam_pulang'       => $this->request->getPost('jam_pulang'),
            'lintas_hari'      => $this->request->getPost('lintas_hari') == '1' ? 1 : 0,
            'toleransi_masuk'  => $this->request->getPost('toleransi_masuk'),
            'toleransi_pulang' => $this->request->getPost('toleransi_pulang'),
            'hari_khusus'      => $hariAktifCsv,
            'keterangan'       => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('admin/shift')->with('success', 'Shift berhasil ditambahkan');
    }

    // EDIT
    public function edit($id)
    {
        $row = $this->shift->find($id);
        if (!$row) {
            return redirect()->to('admin/shift')->with('error', 'Data tidak ditemukan');
        }

        return view('Modules\Absensi\Views\shift\form', [
            'title' => 'Edit Shift',
            'action' => site_url('admin/shift/update/'.$id),
            'data' => $row
        ]);
    }

    // UPDATE
    public function update($id)
    {
        $rules = [
            'nama_shift'       => 'required',
            'prioritas'       => 'required',
            'jam_masuk'        => 'required',
            'jam_pulang'       => 'required',
            'toleransi_masuk'  => 'required|integer',
            'toleransi_pulang' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hariAktifCsv = $this->buildHariAktifCsv();
        if ($hariAktifCsv === null) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal 1 hari aktif.');
        }

        $this->shift->update($id, [
            'nama_shift'       => $this->request->getPost('nama_shift'),
            'prioritas'       => $this->request->getPost('prioritas'),
            'jam_masuk'        => $this->request->getPost('jam_masuk'),
            'jam_pulang'       => $this->request->getPost('jam_pulang'),
            'lintas_hari'      => $this->request->getPost('lintas_hari') == '1' ? 1 : 0,
            'toleransi_masuk'  => $this->request->getPost('toleransi_masuk'),
            'toleransi_pulang' => $this->request->getPost('toleransi_pulang'),
            'hari_khusus'      => $hariAktifCsv,
            'keterangan'       => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/admin/shift')->with('success', 'Shift berhasil diupdate');
    }

    // DELETE
    public function delete($id)
    {
        $terkait = $this->pegawaiShift->where('shift_id', (int) $id)->countAllResults();
        if ($terkait > 0) {
            return redirect()->back()->with(
                'error',
                "Shift tidak dapat dihapus karena masih terkait dengan {$terkait} data pegawai."
            );
        }

        $this->shift->delete($id);
        return redirect()->back()->with('success', 'Shift berhasil dihapus');
    }

    private function buildHariAktifCsv(): ?string
    {
        $hariAktif = $this->request->getPost('hari_aktif');

        if (!is_array($hariAktif)) {
            $legacyHari = $this->request->getPost('hari_khusus');
            if (!empty($legacyHari)) {
                $hariAktif = [$legacyHari];
            }
        }

        if (!is_array($hariAktif)) {
            return null;
        }

        $hariAktif = array_values(array_unique(array_filter($hariAktif, function ($h) {
            return in_array($h, self::HARI_VALID, true);
        })));

        return empty($hariAktif) ? null : implode(',', $hariAktif);
    }
}
