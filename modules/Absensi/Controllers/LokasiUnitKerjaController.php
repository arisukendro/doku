<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\UnitKerjaModel;

class LokasiUnitKerjaController extends BaseController
{
    protected $unit;

    public function __construct()
    {
        $this->unit = new UnitKerjaModel();
    }

    public function index()
    {
        $q = trim($this->request->getGet('q'));
        $jenis = $this->request->getGet('jenis');

        $builder = $this->unit;

        // Filter jenis
        if (!empty($jenis)) {
            $builder->where('jenis', $jenis);
        }

        // Pencarian multi kata
        if (!empty($q)) {
            $keywords = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($keywords as $word) {
                $builder->groupStart()
                    ->like('nama', $word)
                    ->orLike('singkatan', $word)
                    ->groupEnd();
            }
        }

        $data['units'] = $builder
            ->orderBy('nama', 'ASC')
            ->paginate(15, 'unitlokasi');
            
        // Ambil daftar jenis unik dari tabel
        $data['jenisList'] = $this->unit
            ->select('jenis')
            ->where('jenis IS NOT NULL')
            ->where('jenis != ""')
            ->distinct()
            ->orderBy('jenis', 'ASC')
            ->findAll();


        $data['pager'] = $this->unit->pager;

        $data['title'] = "Pengaturan Lokasi Unit Kerja";
        $data['q'] = $q;
        $data['jenis'] = $jenis;

        return view('Modules\Absensi\Views\lokasi_unit_kerja', $data);
    }

    public function updateLokasi()
    {
        $id = $this->request->getPost('id');

        $data = [
            'latitude'  => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude'),
            'radius'    => $this->request->getPost('radius'),
        ];

        $this->unit->update($id, $data);

        return redirect()->back()->with('success', 'Lokasi unit kerja berhasil diperbarui.');
    }
}
