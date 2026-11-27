<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .pegawai-shift-head {
    background: linear-gradient(135deg, #334155 0%, #475569 58%, #64748b 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(51, 65, 85, 0.2);
  }
  .pegawai-shift-head-sub {
    color: rgba(255,255,255,.88);
  }
</style>

<div class="pegawai-shift-head mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= site_url('admin/pegawai-shift') ?>" class="text-decoration-none text-white">
            <h5 class="mb-1">Atur Shift Pegawai</h5>
            <small class="pegawai-shift-head-sub d-block">
                Tambahkan penugasan shift pegawai berdasarkan rentang waktu berlaku.
            </small>
        </a>
        <a href="<?= site_url('admin/pegawai-shift') ?>" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<form method="post" action="<?= site_url('admin/pegawai-shift/store') ?>">
    <?= csrf_field() ?>

    <div class="card mb-3">
        <div class="card-header fw-bold">Informasi Shift</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Shift</label>
                    <select name="shift_id" class="form-select" required>
                        <option value="">-- pilih shift --</option>
                        <?php foreach ($shifts as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= esc($s['nama_shift']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Berlaku Mulai</label>
                    <input type="date" name="berlaku_mulai" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Berlaku Sampai</label>
                    <input type="date" name="berlaku_sampai" class="form-control" required>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold d-flex justify-content-between align-items-center">
            <span>Pilih Pegawai</span>
            <div class="form-check m-0">
                <input type="checkbox" id="selectAll" class="form-check-input">
                <label for="selectAll" class="form-check-label">Pilih Semua</label>
            </div>
        </div>
        <div class="card-body">
            <label class="form-label">Daftar Pegawai</label>
            <select name="pegawai_id[]" id="pegawaiSelect" class="form-select" multiple required>
                <?php foreach ($pegawai as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?></option>
                <?php endforeach ?>
            </select>
            <small class="text-muted">Cari nama pegawai lalu centang.</small>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="<?= site_url('admin/pegawai-shift') ?>" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
    </div>
</form>

<?= $this->endSection() ?>


<?= $this->section('script') ?>

<!-- SELECT2 -->
<script>
$(document).ready(function() {

    // Render Select2 dengan checkbox
    $('#pegawaiSelect').select2({
        placeholder: "Pilih Pegawai",
        closeOnSelect: false,
        width: '100%',
        templateResult: formatCheckbox,
        templateSelection: formatSelection
    });

    // Tambahkan checkbox di dalam dropdown Select2
    function formatCheckbox(option) {
        if (!option.id) return option.text;

        const isSelected =
            ($('#pegawaiSelect').val() || []).includes(option.id);

        let checkbox = $('<span><input type="checkbox" ' + (isSelected ? 'checked' : '') +
            '> ' + option.text + '</span>');

        return checkbox;
    }

    function formatSelection(option) {
        return option.text;
    }

    // Sinkron checkbox ketika memilih pegawai
    $('#pegawaiSelect').on('select2:select select2:unselect', function() {
        syncSelectAllStatus();
    });

    // Checkbox master (Pilih Semua)
    $('#selectAll').on('change', function() {
        if (this.checked) {
            let allValues = [];
            $("#pegawaiSelect option").each(function() {
                allValues.push($(this).val());
            });
            $('#pegawaiSelect').val(allValues).trigger('change');
        } else {
            $('#pegawaiSelect').val(null).trigger('change');
        }
    });

    // Fungsi: jika user mengubah pilihan manual
    function syncSelectAllStatus() {
        let total = $("#pegawaiSelect option").length;
        let selected = ($('#pegawaiSelect').val() || []).length;

        $('#selectAll').prop('checked', selected === total);
    }

});
</script>

<?= $this->endSection() ?>
