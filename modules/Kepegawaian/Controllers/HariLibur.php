<?php
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\HariLiburModel;

class HariLibur extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new HariLiburModel();
    }

    public function index()
    {
        helper([ 'Modules\Core\Helpers\text']);

        $tahunAktif = date('Y');
        $tahun = $this->request->getGet('tahun') ?? $tahunAktif;

        // Ambil daftar tahun yang tersedia di tabel
        $data['tahunList'] = $this->model
            ->select('YEAR(tanggal) as tahun')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->findAll();

        // Ambil data hari libur sesuai tahun, dengan paginasi
        $builder = $this->model->where("YEAR(tanggal)", $tahun);
        $data['list'] = $builder
            ->orderBy('tanggal', 'ASC')
            ->paginate(10, 'harilibur');

        $data['pager'] = $this->model->pager;
        $data['tahun'] = $tahun;
        $data['title'] = 'Hari Libur';

        return view('Modules\Kepegawaian\Views\hari_libur', $data);
    }

    public function store()
    {
        $id = $this->request->getPost('id');
        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        if ($id) {
            $this->model->update($id, $data);
            return redirect()->back()->with('success', 'Hari libur diperbarui.');
        } else {
            $this->model->insert($data);
            return redirect()->back()->with('success', 'Hari libur ditambahkan.');
        }
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->back()->with('success', 'Hari libur dihapus.');
    }
}
