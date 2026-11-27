<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Absensi\Models\PegawaiShiftModel;
use Modules\Absensi\Models\ShiftModel;
use Modules\Kepegawaian\Models\PegawaiModel; // asumsi letak model pegawai

class AdminPegawaiShiftController extends BaseController
{
    protected $pegawaiShiftModel;
    protected $shiftModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->pegawaiShiftModel = new PegawaiShiftModel();
        $this->shiftModel = new ShiftModel();
        $this->pegawaiModel = new PegawaiModel();
    }

    // ==========================================
    // LIST (paging + filter)
    // ==========================================
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->pegawaiShiftModel
            ->select('pegawai_shift.*, pegawai.nama AS pegawai_nama, shift.nama_shift')
            ->join('pegawai', 'pegawai.id = pegawai_shift.pegawai_id')
            ->join('shift', 'shift.id = pegawai_shift.shift_id');

        if ($keyword) {
            $builder->groupStart()
                ->like('pegawai.nama', $keyword)
                ->orLike('shift.nama_shift', $keyword)
                ->groupEnd();
        }

        $data = [
            'keyword' => $keyword,
            'data' => $builder->paginate(10, 'default'),
            'pager' => $builder->pager,
        ];

        return view('Modules\Absensi\Views\pegawai_shift/index', $data);
    }

    // ==========================================
    // CREATE – pilih shift + checklist pegawai
    // ==========================================
    public function create()
    {
        $data = [
            'shifts' => $this->shiftModel->findAll(),
            'pegawai' => $this->pegawaiModel->orderBy('nama', 'ASC')->findAll(),
        ];

        return view('Modules\Absensi\Views\pegawai_shift/create', $data);
    }

    // ==========================================
    // STORE — insert massal
    // ==========================================
    public function store()
    {
        $pegawai = $this->request->getPost('pegawai_id');
        $shiftId = $this->request->getPost('shift_id');

        if (!$pegawai) {
            return redirect()->back()->with('error', 'Pilih minimal 1 pegawai.');
        }

        $mulai = $this->request->getPost('berlaku_mulai');
        $sampai = $this->request->getPost('berlaku_sampai');

        foreach ($pegawai as $p) {
            $this->pegawaiShiftModel->insert([
                'pegawai_id'     => $p,
                'shift_id'       => $shiftId,
                'berlaku_mulai'  => $mulai,
                'berlaku_sampai' => $sampai,
            ]);
        }

        return redirect()->to('admin/pegawai-shift')
            ->with('success', 'Pegawai berhasil ditambahkan ke shift.');
    }

    // ==========================================
    // EDIT FORM
    // ==========================================
    public function edit($id)
    {
        $row = $this->pegawaiShiftModel
            ->select('pegawai_shift.*, pegawai.nama AS pegawai_nama')
            ->join('pegawai', 'pegawai.id = pegawai_shift.pegawai_id')
            ->where('pegawai_shift.id', $id)
            ->first();

        $data = [
            'row' => $row,
            'shifts' => $this->shiftModel->findAll(),
        ];

        return view('Modules\Absensi\Views\pegawai_shift/edit', $data);
    }

    // ==========================================
    // UPDATE
    // ==========================================
    public function update($id)
    {
        $this->pegawaiShiftModel->update($id, [
            'shift_id'       => $this->request->getPost('shift_id'),
            'berlaku_mulai'  => $this->request->getPost('berlaku_mulai'),
            'berlaku_sampai' => $this->request->getPost('berlaku_sampai'),
        ]);

        return redirect()->to('admin/pegawai-shift')->with('success', 'Data berhasil diupdate.');
    }

    // ==========================================
    // DELETE
    // ==========================================
    public function delete($id)
    {
        $this->pegawaiShiftModel->delete($id);

        return redirect()->to('admin/pegawai-shift')
            ->with('success', 'Data berhasil dihapus.');
    }
}
