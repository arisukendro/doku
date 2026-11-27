<?= $this->extend('\Modules\Core\Views\layout\master') ?>


<?= $this->section('head') ?>
<style>
    .ux-flat-card,
    .ux-menu-card {
        transform-style: preserve-3d;
        will-change: transform, box-shadow;
        transition: transform .24s cubic-bezier(.22,.61,.36,1), box-shadow .24s ease, border-color .2s ease;
    }
    .ux-flat-card {
        cursor: pointer;
        border: 1px solid transparent;
    }
    .ux-flat-card:hover {
        transform: perspective(900px) translateY(-6px) rotateX(3deg) scale(1.01);
        box-shadow: 0 14px 24px rgba(15, 23, 42, .14) !important;
        border-color: #d7e3f8;
    }
    .ux-menu-card { 
        cursor: pointer; 
        position: relative; 
        border-radius: 18px;
        border: 1px solid transparent;
    }
    .ux-menu-card:hover {
        transform: perspective(900px) translateY(-6px) rotateX(3deg) scale(1.01);
        box-shadow: 0 14px 24px rgba(15, 23, 42, .14);
    }
    .ux-menu-shell.is-open .ux-menu-card {
        border-color: #cfe2ff;
        background: linear-gradient(180deg, #ffffff 0%, #f7fbff 100%) !important;
        border-radius: 18px 18px 0 0;
        box-shadow: none;
    }

    .ux-arrow {
        position: absolute;
        right: 16px;
        top: 16px;
        font-size: 1.2rem;
        transition: transform .25s ease;
    }
    .ux-arrow.rotate { transform: rotate(180deg); }

    .ux-submenu {
        background: #f8f9fa;
        border-radius: 0 0 16px 16px;
        padding: 8px 12px 12px 12px;
        border: 1px solid #cfe2ff;
        border-top: none;
    }

    .ux-submenu a {
        display: block;
        padding: 11px 14px;
        color: #333;
        font-size: 0.98rem;
        font-weight: 600;
        border-radius: 10px;
        text-decoration: none;
        transition: all .2s ease;
    }
    @media (max-width: 768px) {
        .ux-submenu { padding: 10px 12px 14px 12px; }
        .ux-submenu a { padding: 12px 14px; font-size: 1.02rem; }
    }

    .ux-submenu a:hover {
        background: #e9f2ff;
        color: #0d6efd;
        transform: translateX(2px);
    }

    .ux-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        min-width: 36px;
        height: 22px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        letter-spacing: .03em;
        font-weight: 700;
        color: #fff;
        background: #dc3545;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        padding: 0 8px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>


<div class="container py-3">
    <!-- MENU PRIBADI -->
    <div class=" mb-2 fw-bold">Layanan Pribadi</div>

    <div class="row text-center g-3">

        <!-- Riwayat Absen -->
        <div class="col-4">
            <a href="/absensi" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-clipboard-check fs-2 text-info"></i>
                    <div class="mt-2 small fw-semibold text-dark">Absensi</div>
                </div>
            </a>
        </div>

        <!-- laporan harian -->
        <div class="col-4">
            <a href="/laporan-harian" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-journal-text fs-2 text-warning"></i>
                    <div class="mt-2 small fw-semibold text-dark">Laporan Harian</div>
                </div>
            </a>
        </div>

        <!-- Disposisi -->
        <div class="col-4">
            <a href="/disposisi" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white position-relative ux-flat-card">
                    <?php if ((int) ($disposisiBaruCount ?? 0) > 0): ?>
                        <span class="ux-badge"><?= (int) $disposisiBaruCount ?></span>
                    <?php endif; ?>
                    <i class="bi bi-share fs-2 text-primary"></i>
                    <div class="mt-2 small fw-semibold text-dark">Disposisi</div>
                </div>
            </a>
        </div>
        
        <!-- Cuti -->
        <div class="col-4">
            <a href="/cuti" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-calendar2-check fs-2 text-success"></i>
                    <div class="mt-2 small fw-semibold text-dark">Cuti</div>
                </div>
            </a>
        </div>

        <!-- Ganti Perangkat -->
        <div class="col-4">
            <a href="/perangkat-hp" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-phone fs-2 text-danger"></i>
                    <div class="mt-2 small fw-semibold text-dark">Ganti HP</div>
                </div>
            </a>
        </div>

        <!-- Ganti Password -->
        <div class="col-4">
            <a class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalPassword">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-shield-lock fs-2 text-secondary"></i>
                    <div class="mt-2 small fw-semibold text-dark">Password</div>
                </div>
            </a>
        </div>

        <!-- Profil -->
        <div class="col-4">
            <a href="/profil" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-person-circle fs-2 text-primary"></i>
                    <div class="mt-2 small fw-semibold text-dark">Profil</div>
                </div>
            </a>
        </div>
    </div>

    <!-- MENU KHUSUS -->
    <?php $jabatanLevelEfektif = pegawai_jabatan_level_efektif(); ?>
    <?php if (in_array($jabatanLevelEfektif, ['pejabat_struktural', 'pimpinan'])): ?>
    <div class="mt-4 mb-2 fw-bold">Menu Khusus</div>
    <div class="row text-center g-3">

        <?php if ($jabatanLevelEfektif === "pejabat_struktural"): ?>
        <div class="col-4">
            <a href="/laporan-bawahan" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-journal-text fs-2 text-warning"></i>
                    <div class="mt-2 small fw-semibold text-dark">Laporan Bawahan</div>
                </div>
            </a>
        </div>

        <div class="col-4">
            <a href="/absen-bawahan" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                    <i class="bi bi-clipboard-data fs-2 text-info"></i>
                    <div class="mt-2 small fw-semibold text-dark">Absen Bawahan</div>
                </div>
            </a>
        </div>
        <?php endif; ?>

        <!-- Pertimbangan Cuti -->
        <?php if ($jabatanLevelEfektif === "pejabat_struktural"): ?>
        <div class="col-4">
            <a href="/cuti/persetujuan" class="text-decoration-none">
                <div class="p-3 shadow-sm rounded-4 bg-white position-relative ux-flat-card">
                    <?php if ((int) ($pendingCutiCount ?? 0) > 0): ?>
                        <span class="ux-badge"><?= (int) $pendingCutiCount ?></span>
                    <?php endif; ?>
                    <i class="bi bi-shield-lock fs-2 text-secondary"></i>
                    <div class="mt-2 small fw-semibold text-dark">Pertimbangan Cuti</div>
                </div>
            </a>
        </div>
        <?php endif; ?>

    </div>
    <?php endif; ?>

    </div>

</div>


<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const collapseIds = ['uxTools'];

    collapseIds.forEach(function (id) {
        const target = document.getElementById(id);
        if (!target) return;

        const shell = target.closest('.ux-menu-shell');
        const arrow = shell ? shell.querySelector('.ux-arrow') : null;

        target.addEventListener('show.bs.collapse', function () {
            collapseIds.forEach(function (otherId) {
                if (otherId === id) return;
                const otherEl = document.getElementById(otherId);
                if (otherEl && otherEl.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(otherEl).hide();
                }
            });
            if (shell) shell.classList.add('is-open');
            if (arrow) arrow.classList.add('rotate');
        });

        target.addEventListener('hide.bs.collapse', function () {
            if (shell) shell.classList.remove('is-open');
            if (arrow) arrow.classList.remove('rotate');
        });
    });
});
</script>
<?= $this->endSection() ?>
