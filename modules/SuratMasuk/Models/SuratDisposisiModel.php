<?php

namespace Modules\SuratMasuk\Models;

use CodeIgniter\Model;

class SuratDisposisiModel extends Model
{
    protected $table      = 'surat_disposisi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'surat_masuk_id',
        'dari_user_id',
        'ke_user_id',
        'catatan',
        'status_baca',
        'created_at'
    ];

    protected $useTimestamps = false;

    public function getBySurat($suratId)
    {
        return $this->select("
                surat_disposisi.*,

                p1.nama AS dari_nama,
                j1.nama AS dari_jabatan,
                uk1.nama AS dari_unit,

                p2.nama AS ke_nama,
                j2.nama AS ke_jabatan,
                uk2.nama AS ke_unit
            ")
            ->join('users u1', 'u1.id = surat_disposisi.dari_user_id', 'left')
            ->join('users u2', 'u2.id = surat_disposisi.ke_user_id', 'left')

            ->join('pegawai p1', 'p1.id = u1.pegawai_id', 'left')
            ->join('pegawai p2', 'p2.id = u2.pegawai_id', 'left')

            ->join('jabatan j1', 'j1.id = p1.jabatan_id', 'left')
            ->join('jabatan j2', 'j2.id = p2.jabatan_id', 'left')

            ->join('unit_kerja uk1', 'uk1.id = p1.unit_id', 'left')
            ->join('unit_kerja uk2', 'uk2.id = p2.unit_id', 'left')

            ->where('surat_disposisi.surat_masuk_id', $suratId)
            ->orderBy('surat_disposisi.created_at', 'DESC')
            ->findAll();
    }



    public function getNotifikasiUntuk($userId)
    {
        return $this->select('surat_disposisi.*, surat_masuk.perihal')
                    ->join('surat_masuk', 'surat_masuk.id = surat_disposisi.surat_masuk_id')
                    ->where('ke_user_id', $userId)
                    ->where('status_baca', 'belum')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getInbox(int $userId): array
    {
        return $this->select("
                surat_disposisi.*,
                surat_masuk.no_agenda,
                surat_masuk.perihal,
                surat_masuk.nomor_surat,
                surat_masuk.tanggal_diterima,
                surat_masuk.berkas,
                p1.nama AS dari_nama,
                j1.nama AS dari_jabatan,
                uk1.nama AS dari_unit
            ")
            ->join('surat_masuk', 'surat_masuk.id = surat_disposisi.surat_masuk_id')
            ->join('users u1', 'u1.id = surat_disposisi.dari_user_id', 'left')
            ->join('pegawai p1', 'p1.id = u1.pegawai_id', 'left')
            ->join('jabatan j1', 'j1.id = p1.jabatan_id', 'left')
            ->join('unit_kerja uk1', 'uk1.id = p1.unit_id', 'left')
            ->where('surat_disposisi.ke_user_id', $userId)
            ->orderBy('surat_disposisi.created_at', 'DESC')
            ->findAll();
    }

    public function getInboxPaginated(int $userId, int $perPage = 10, string $group = 'default', bool $canViewRahasia = false): array
    {
        $builder = $this->select("
                surat_disposisi.*,
                surat_masuk.no_agenda,
                surat_masuk.perihal,
                surat_masuk.nomor_surat,
                surat_masuk.tanggal_diterima,
                surat_masuk.berkas,
                surat_masuk.sifat_surat,
                p1.nama AS dari_nama,
                j1.nama AS dari_jabatan,
                uk1.nama AS dari_unit
            ")
            ->join('surat_masuk', 'surat_masuk.id = surat_disposisi.surat_masuk_id')
            ->join('users u1', 'u1.id = surat_disposisi.dari_user_id', 'left')
            ->join('pegawai p1', 'p1.id = u1.pegawai_id', 'left')
            ->join('jabatan j1', 'j1.id = p1.jabatan_id', 'left')
            ->join('unit_kerja uk1', 'uk1.id = p1.unit_id', 'left')
            ->where('surat_disposisi.ke_user_id', $userId);

        if (!$canViewRahasia) {
            $builder->where("COALESCE(surat_masuk.sifat_surat, 'Biasa') !=", 'Rahasia');
        }

        return $builder->orderBy('surat_disposisi.created_at', 'DESC')
            ->paginate($perPage, $group);
    }

    public function markInboxRead(int $userId): void
    {
        $this->where('ke_user_id', $userId)
            ->where('status_baca', 'belum')
            ->set([
                'status_baca' => 'sudah',
            ])
            ->update();
    }

    public function markIdsRead(int $userId, array $ids): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $id): bool => $id > 0)));
        if ($userId < 1 || empty($ids)) {
            return;
        }

        $this->where('ke_user_id', $userId)
            ->whereIn('id', $ids)
            ->where('status_baca', 'belum')
            ->set([
                'status_baca' => 'sudah',
            ])
            ->update();
    }

    public function markSuratReadForUser(int $userId, int $suratId): void
    {
        if ($userId < 1 || $suratId < 1) {
            return;
        }

        $this->where('ke_user_id', $userId)
            ->where('surat_masuk_id', $suratId)
            ->where('status_baca', 'belum')
            ->set([
                'status_baca' => 'sudah',
            ])
            ->update();
    }

    public function isDuplicateRecent(int $suratId, int $dariUserId, int $keUserId, string $catatan, int $windowSeconds = 60): bool
    {
        $cutoff = date('Y-m-d H:i:s', time() - max(1, $windowSeconds));

        return $this->where('surat_masuk_id', $suratId)
            ->where('dari_user_id', $dariUserId)
            ->where('ke_user_id', $keUserId)
            ->where('catatan', $catatan)
            ->where('created_at >=', $cutoff)
            ->countAllResults() > 0;
    }

    public function hasSuratInInbox(int $userId, int $suratId): bool
    {
        return $this->where('ke_user_id', $userId)
            ->where('surat_masuk_id', $suratId)
            ->countAllResults() > 0;
    }
}
