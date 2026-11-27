<?php
namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Absensi\Models\JadwalSecurityModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Absensi\Models\ShiftModel;

class AdminJadwalSecurityController extends BaseController
{
    protected $model;
    protected $pegawai;
    protected $shift;

    public function __construct()
    {
        $this->model = new JadwalSecurityModel();
        $this->pegawai = new PegawaiModel();
        $this->shift = new ShiftModel();
    }

    public function index()
    {
        $q = $this->request->getGet('q');
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 20;

        $builder = $this->model
            ->select('jadwal_security.*, pegawai.nama AS nama_pegawai, shift.nama_shift')
            ->join('pegawai','pegawai.id = jadwal_security.pegawai_id','left')
            ->join('shift','shift.id = jadwal_security.shift_id','left')
            ->where('jadwal_security.tanggal', $tanggal);

        if ($q) $builder->like('pegawai.nama', $q);

        $data = [
            'list' => $builder->orderBy('jadwal_security.tanggal','ASC')->paginate($perPage),
            'pager' => $this->model->pager,
            'pegawaiList' => $this->pegawai->orderBy('nama','ASC')->findAll(),
            'shifts' => $this->shift->orderBy('nama_shift','ASC')->findAll(),
            'tanggal' => $tanggal,
            'q' => $q
        ];

        return view('Modules\Absensi\Views\admin\jadwal_security_index', $data);
    }

    public function store()
    {
        $post = $this->request->getPost();
        $this->model->insert([
            'tanggal' => $post['tanggal'],
            'pegawai_id' => $post['pegawai_id'],
            'shift_id' => $post['shift_id'],
            'keterangan' => $post['keterangan'] ?? null
        ]);
        return redirect()->back()->with('success','Jadwal security disimpan.');
    }

    public function edit($id)
    {
        $data['item'] = $this->model->find($id);
        $data['pegawaiList'] = $this->pegawai->orderBy('nama','ASC')->findAll();
        $data['shifts'] = $this->shift->orderBy('nama_shift','ASC')->findAll();
        return view('Modules\Absensi\Views\admin\jadwal_security_form', $data);
    }

    public function update($id)
    {
        $post = $this->request->getPost();
        $this->model->update($id, [
            'tanggal' => $post['tanggal'],
            'pegawai_id' => $post['pegawai_id'],
            'shift_id' => $post['shift_id'],
            'keterangan' => $post['keterangan'] ?? null
        ]);
        return redirect()->back()->with('success','Diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->back()->with('success','Dihapus.');
    }
}
