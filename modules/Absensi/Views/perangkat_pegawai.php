<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.9); }
</style>

<div class="py-3">
    <?php
    $detectOs = static function (array $device): string {
        $ua = strtolower((string) ($device['user_agent'] ?? ''));
        $platform = strtolower((string) ($device['platform'] ?? ''));

        if (str_contains($ua, 'android')) return 'Android';
        if (str_contains($ua, 'iphone') || str_contains($ua, 'ipad') || str_contains($ua, 'ipod')) return 'iOS';
        if (str_contains($ua, 'cros')) return 'Chrome OS';
        if (str_contains($ua, 'windows nt') || str_contains($platform, 'win')) return 'Windows';
        if (str_contains($ua, 'mac os x') || str_contains($platform, 'mac')) return 'Mac OS';
        if (str_contains($ua, 'linux') || str_contains($platform, 'linux')) return 'Linux';

        if ($platform !== '') return strtoupper((string) ($device['platform'] ?? '-'));
        return '-';
    };

    $hariMap = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];
    $bulanMap = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];
    $formatTanggalDaftar = static function (?string $value) use ($hariMap, $bulanMap): string {
        if (empty($value)) {
            return '-';
        }
        try {
            $dt = new DateTime($value);
        } catch (Throwable $e) {
            return (string) $value;
        }
        $hari = $hariMap[(int) $dt->format('N')] ?? $dt->format('l');
        $tanggal = (int) $dt->format('j') . ' ' . ($bulanMap[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y');
        return $hari . ', ' . $tanggal;
    };
    ?>

    <div class="sm-head mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h5 class="mb-1 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-phone"></i>
                    <span>Perangkat Saya</span>
                </h5>
                <small class="sm-head-sub">Kelola perangkat yang dipakai untuk akses absensi.</small>
            </div>
            <div>
                <button id="btn-ajukan" class="btn btn-light" onclick="ajukanDeviceBaru()">
                    Ajukan Perangkat Baru
                </button>
            </div>
        </div>
    </div>

    <!-- STATUS DEVICE SEKARANG -->
    <div id="device-info" class="mb-3"></div>

    <div class="table-responsive bg-light rounded p-3 shadow-sm">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Didaftarkan</th>
                        <th>Device ID</th>
                        <th>OS</th>
                        <th>Platform</th>
                        <th>Browser</th>
                        <th>Memory</th>
                        <th>CPU</th>
                        <th>Layar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($devices)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada perangkat</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($devices as $d): ?>
                    <tr>
                        <td><?= esc($formatTanggalDaftar($d['created_at'] ?? null)) ?></td>
                        <td><?= esc($d['device_id']) ?></td>
                        <td><?= esc($detectOs($d)) ?></td>
                        <td><?= esc($d['platform']) ?></td>
                        <td><?= esc($d['browser']) ?></td>
                        <td><?= esc($d['device_memory']) ?> GB</td>
                        <td><?= esc($d['cpu_core']) ?> Core</td>
                        <td><?= esc($d['screen_width']) ?> × <?= esc($d['screen_height']) ?></td>
                        <td>
                            <?php
                                $badge = [
                                    'approved' => 'success',
                                    'pending'  => 'warning',
                                    'disabled' => 'secondary'
                                ];
                                $color = $badge[$d['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $color ?>"><?= esc($d['status']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
    </div>
    <div class="mt-3">
        <?= $pager->links('default', 'bootstrap') ?>
    </div>
</div>


<!-- ===================================================
     MODAL KONFIRMASI AJUKAN PERANGKAT
=================================================== -->
<div class="modal fade" id="modalAjukanDevice" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Pengajuan Perangkat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p class="mb-0">
          <b>Pengajuan perangkat baru akan menonaktifkan perangkat lama Anda.</b><br>
          Apakah Anda yakin ingin melanjutkan?
        </p>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" id="btn-modal-ajukan">Ya, Lanjutkan</button>
      </div>

    </div>
  </div>
</div>


<?= $this->endSection() ?>

<?= $this->section('script') ?>

<script>
function createDeviceId() {
    if (window.crypto && typeof window.crypto.randomUUID === "function") {
        return window.crypto.randomUUID();
    }

    return "dev-" + Date.now() + "-" + Math.random().toString(16).slice(2);
}

function getOrCreateDeviceId() {
    let deviceId = null;
    try {
        deviceId = localStorage.getItem("device_id");
    } catch (_) {
        deviceId = null;
    }

    if (!deviceId) {
        deviceId = createDeviceId();
        try {
            localStorage.setItem("device_id", deviceId);
        } catch (_) {}
    }

    return deviceId;
}

// CEK STATUS DEVICE SEKARANG
async function checkDeviceStatusForPage() {

    const device_id = getOrCreateDeviceId();

    const btn = document.getElementById("btn-ajukan");
    if (!btn) return;

    let json = { status: "error" };
    try {
        const res = await fetch("<?= site_url('/device/check') ?>", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ device_id })
        });

        json = await res.json();
    } catch (_) {
        btn.innerHTML = "Gagal cek perangkat";
        btn.classList.remove("btn-primary");
        btn.classList.add("btn-danger");
        btn.disabled = true;
        return;
    }

    // ==============================================
    //   DEVICE MILIK USER & STATUS APPROVED → DISABLE
    // ==============================================
    if (json.status === "owned_by_you" && json.device?.status === "approved") {
        btn.innerHTML = "Perangkat ini sudah terdaftar";
        btn.classList.remove("btn-primary");
        btn.classList.add("btn-secondary");
        btn.disabled = true;
        return;
    }

    if (json.status === "owned_by_you" && json.device?.status === "pending") {
        btn.innerHTML = "Sedang menunggu persetujuan admin";
        btn.classList.remove("btn-primary");
        btn.classList.add("btn-warning");
        btn.disabled = true;
        return;
    }

    if (json.status === "owned_by_other") {
        btn.innerHTML = "Perangkat ini milik " + (json.owner ?? "pegawai lain");
        btn.classList.remove("btn-primary");
        btn.classList.add("btn-danger");
        btn.disabled = true;
        return;
    }

    // DEFAULT: bisa ajukan
    btn.innerHTML = "Ajukan Perangkat Ini sebagai Perangkat Baru";
    btn.disabled = false;
}

document.addEventListener("DOMContentLoaded", checkDeviceStatusForPage);




// PENGAJUAN DEVICE BARU
// Ketika tombol ditekan → tampilkan modal
let pendingDeviceInfo = null;
function ajukanDeviceBaru() {
    const deviceId = getOrCreateDeviceId();

    pendingDeviceInfo = {
        device_id: deviceId,
        user_agent: navigator.userAgent,
        platform: navigator.platform,
        browser: navigator.userAgentData?.brands?.[0]?.brand ?? "Unknown",
        device_memory: navigator.deviceMemory ?? null,
        cpu_core: navigator.hardwareConcurrency ?? null,
        touch_points: navigator.maxTouchPoints,
        screen_width: screen.width,
        screen_height: screen.height,
    };

    if (!pendingDeviceInfo.device_id) {
        alert("Device ID tidak ditemukan!");
        return;
    }

    // Tampilkan modal
    let modal = new bootstrap.Modal(document.getElementById("modalAjukanDevice"));
    modal.show();
}

// Jika user klik tombol "Ya, Lanjutkan" → jalankan proses AJAX
document.getElementById("btn-modal-ajukan").addEventListener("click", async function () {

    if (!pendingDeviceInfo) return;

    try {
        const req = await fetch("<?= site_url('/perangkat-hp/ajukan') ?>", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(pendingDeviceInfo)
        });

        const res = await req.json();
        if (res.status === "success") {
            location.reload();
            return;
        }

        alert(res.message || "Gagal mengajukan perangkat baru.");
    } catch (_) {
        alert("Gagal mengajukan perangkat baru.");
    }
});
</script>


<?= $this->endSection() ?>
