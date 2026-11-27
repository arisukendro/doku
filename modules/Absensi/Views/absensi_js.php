<script>
/* ==========================================================
   GLOBAL STATE
   ========================================================== */
const SERVER = {
    fotoWajahAda: <?= json_encode((bool)$fotoWajahAda) ?>,
    shiftId: <?= json_encode($shiftToday['id'] ?? null) ?>,
    sudahAdaMasuk: <?= json_encode($adaMasuk) ?>,
    sudahAdaPulang: <?= json_encode($adaPulang) ?>,
    unitLatitude: <?= json_encode(isset($unit['latitude']) ? (float)$unit['latitude'] : null) ?>,
    unitLongitude: <?= json_encode(isset($unit['longitude']) ? (float)$unit['longitude'] : null) ?>,
    unitRadius: <?= json_encode((int)($unit['radius'] ?? 0)) ?>,
    effectiveRadius: <?= json_encode((int)($effectiveRadius ?? 0)) ?>,
    isBebasRadius: <?= json_encode((bool)($isBebasRadius ?? false)) ?>,
    modeAbsensiLokasi: <?= json_encode($modeAbsensiLokasi ?? 'jaringan_internet') ?>
};

const MODE_ABSENSI = (function normalizeMode(mode) {
    if (mode === "offline") return "jaringan_lokal";
    if (mode === "online") return "jaringan_internet";
    if (mode === "jaringan_lokal" || mode === "jaringan_internet") return mode;
    return "jaringan_internet";
})(SERVER.modeAbsensiLokasi);

const IS_OFFLINE_MODE = MODE_ABSENSI === "jaringan_lokal";
const ENFORCE_MOBILE_CLIENT_ONLY = true; // hanya APK Android (WebView) atau browser iOS/iPhone
const BYPASS_DEVICE_CHECK = false; // mode normal (darurat nonaktif)
const CSRF = {
    headerName: <?= json_encode(config('Security')->headerName) ?>,
    cookieName: <?= json_encode(config('Security')->cookieName) ?>
};

let state = {
    deviceId: null,
    deviceInfo: null,
    deviceStatus: null,
    userLat: null,
    userLng: null,
    userInArea: false,
    jarakUser: null,
    selfieData: null,
    cameraStream: null,
    gpsReady: false,
    isSubmitting: false,
    notice: {
        access: null,
        area: null,
        device: null,
        shift: null
    }
};

window.ABSEN = {
    labelAsli: "<?= $tombol ?>",
    tipe: "<?= $tipeBtn ?>",
    laporanAda: <?= json_encode((bool) ($laporanHariIni ?? null)) ?>
};

/* ==========================================================
   UTIL
   ========================================================== */
function el(id){ return document.getElementById(id); }

function getCookie(name) {
    const escaped = name.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    const match = document.cookie.match(new RegExp("(?:^|; )" + escaped + "=([^;]*)"));
    return match ? decodeURIComponent(match[1]) : null;
}

function withCsrfHeaders(headers = {}) {
    const token = getCookie(CSRF.cookieName);
    if (!token) return headers;
    return { ...headers, [CSRF.headerName]: token };
}

async function readJsonOrThrow(response, context = "request") {
    const contentType = (response.headers.get("content-type") || "").toLowerCase();

    if (!response.ok) {
        if (response.status === 401 || response.status === 403) {
            throw new Error("Sesi login habis atau akses ditolak.");
        }
        throw new Error("HTTP " + response.status + " saat " + context + ".");
    }

    if (!contentType.includes("application/json")) {
        const text = await response.text();
        if (text && text.trim().startsWith("<")) {
            throw new Error("Respon server bukan JSON (kemungkinan redirect/login).");
        }
        throw new Error("Format respon server tidak valid.");
    }

    return response.json();
}

function detectOsName() {
    const ua = (navigator.userAgent || "").toLowerCase();
    const platform = (navigator.platform || "").toLowerCase();

    if (ua.includes("cros")) return "Chrome OS";
    if (ua.includes("android")) return "Android";
    if (/iphone|ipad|ipod/.test(ua) || /iphone|ipad|ipod/.test(platform)) return "iOS";
    if (ua.includes("win") || platform.includes("win")) return "Windows";
    if (ua.includes("mac") || platform.includes("mac")) return "Mac OS";
    if (ua.includes("linux") || platform.includes("linux")) return "Linux";

    return "Lainnya";
}

function isIOSDevice() {
    const ua = (navigator.userAgent || "").toLowerCase();
    const platform = (navigator.platform || "").toLowerCase();
    const touchPoints = navigator.maxTouchPoints || 0;

    if (/iphone|ipad|ipod/.test(ua) || /iphone|ipad|ipod/.test(platform)) return true;
    // iPadOS desktop mode often reports MacIntel with touch.
    if (platform.includes("mac") && touchPoints > 1) return true;
    return false;
}

function isAndroidWebView() {
    if (window.IS_ANDROID_APP === true) return true;
    const ua = (navigator.userAgent || "").toLowerCase();
    return ua.includes("android") && /;\s*wv\)/.test(ua);
}

function isAllowedAbsensiClient() {
    if (!ENFORCE_MOBILE_CLIENT_ONLY) return true;
    return isAndroidWebView() || isIOSDevice();
}

function renderUserModeInfo() {
    const box = el("wfa-user-info");
    if (!box) return;

    if (SERVER.isBebasRadius) {
        box.innerHTML = `<span class="badge text-bg-warning">Mode WFA aktif</span>`;
        return;
    }

    box.innerHTML = "";
}

function levelPriority(level) {
    if (level === "danger") return 4;
    if (level === "warning") return 3;
    if (level === "info") return 2;
    if (level === "success") return 1;
    return 0;
}

function renderUnifiedNotice() {
    const box = el("absen-notice-card");
    if (!box) return;

    const notices = [
        state.notice.access,
        state.notice.shift,
        state.notice.area,
        state.notice.device
    ].filter(Boolean);

    if (!notices.length) {
        box.className = "absen-notice-card absen-notice--success mb-3";
        box.innerHTML = `
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <div class="small">Semua validasi absensi siap.</div>
            </div>
        `;
        return;
    }

    let topLevel = "info";
    notices.forEach((n) => {
        if (levelPriority(n.level) > levelPriority(topLevel)) {
            topLevel = n.level;
        }
    });

    const iconMap = {
        danger: "bi-exclamation-triangle-fill",
        warning: "bi-exclamation-diamond-fill",
        info: "bi-info-circle-fill",
        success: "bi-check-circle-fill"
    };

    box.className = `absen-notice-card absen-notice--${topLevel} mb-3`;
    box.innerHTML = `
        <div class="d-flex align-items-start gap-2">
            <i class="bi ${iconMap[topLevel] ?? iconMap.info}"></i>
            <div class="w-100">
                <div class="small fw-semibold mb-1">Informasi Absensi</div>
                <ul class="small mb-0 ps-3">
                    ${notices.map((n) => `<li>${n.html ?? n.text ?? ""}</li>`).join("")}
                </ul>
                ${
                    notices.some((n) => n.action === "register_device")
                        ? `<button class="btn btn-sm btn-primary mt-2" onclick="registerDevice()">Daftarkan Perangkat Ini</button>`
                        : ""
                }
            </div>
        </div>
    `;
}

function createDeviceId() {
    if (window.crypto && typeof window.crypto.randomUUID === "function") {
        return window.crypto.randomUUID();
    }

    // Fallback for older Android WebView/browser
    return "dev-" + Date.now() + "-" + Math.random().toString(16).slice(2);
}

function hitungJarak(lat1, lon1, lat2, lon2) {
    const R = 6371e3;
    const p1 = lat1 * Math.PI / 180;
    const p2 = lat2 * Math.PI / 180;
    const dp = (lat2 - lat1) * Math.PI / 180;
    const dl = (lon2 - lon1) * Math.PI / 180;

    const a = Math.sin(dp / 2) ** 2 + Math.cos(p1) * Math.cos(p2) * Math.sin(dl / 2) ** 2;
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return Math.round(R * c);
}

/* ==========================================================
   DEVICE HANDLING
   ========================================================== */
async function getDeviceInfo() {
    let id = null;
    try {
        id = localStorage.getItem("device_id");
    } catch (_) {
        id = null;
    }

    if (!id) {
        id = createDeviceId();
        try {
            localStorage.setItem("device_id", id);
        } catch (_) {}
    }
    state.deviceId = id;

    return {
        device_id: id,
        user_agent: navigator.userAgent,
        platform: navigator.platform,
        browser: navigator.userAgentData?.brands?.[0]?.brand ?? "Unknown",
        device_memory: navigator.deviceMemory ?? null,
        cpu_core: navigator.hardwareConcurrency ?? null,
        touch_points: navigator.maxTouchPoints,
        screen_width: screen.width,
        screen_height: screen.height
    };
}

async function checkDevice() {
    if (BYPASS_DEVICE_CHECK) {
        await getDeviceInfo();
        state.deviceStatus = "owned_by_you";
        state.deviceInfo = { status: "approved", bypass: true };
        state.notice.device = {
            level: "warning",
            text: "Mode darurat aktif: validasi perangkat dinonaktifkan sementara."
        };
        renderUnifiedNotice();
        syncUI();
        return;
    }

    try {
        const info = await getDeviceInfo();

        const req = await fetch("<?= site_url('/device/check') ?>", {
            method: "POST",
            headers: withCsrfHeaders({ "Content-Type": "application/json" }),
            credentials: "same-origin",
            body: JSON.stringify({ device_id: info.device_id })
        });

        const res = await readJsonOrThrow(req, "cek perangkat");
        state.deviceStatus = res.status;
        state.deviceInfo = res.device ?? null;

        renderDeviceNotice();
        syncUI();
    } catch (err) {
        state.notice.device = {
            level: "danger",
            text: "Gagal memuat status perangkat. " + (err?.message || "Coba refresh halaman.")
        };
        renderUnifiedNotice();
    }
}

async function registerDevice() {
    try {
        const info = await getDeviceInfo();

        const res = await fetch("<?= site_url('/device/register') ?>", {
            method: "POST",
            headers: withCsrfHeaders({ "Content-Type": "application/json" }),
            credentials: "same-origin",
            body: JSON.stringify(info)
        });

        const json = await readJsonOrThrow(res, "daftar perangkat");
        if (json.status === "success") {
            location.reload();
        } else {
            alert(json.message || "Gagal mendaftarkan perangkat");
        }
    } catch (_) {
        alert("Gagal mendaftarkan perangkat. Periksa koneksi lalu coba lagi.");
    }
}

function renderDeviceNotice() {
    if (state.deviceStatus === "owned_by_other") {
        state.notice.device = {
            level: "danger",
            text: "Perangkat ini terdaftar untuk pegawai lain."
        };
        renderUnifiedNotice();
        return;
    }

    if (state.deviceStatus === "not_your_registered_device") {
        state.notice.device = {
            level: "danger",
            text: "Ini bukan perangkat terdaftar Anda. Anda tidak dapat absen dari perangkat ini."
        };
        renderUnifiedNotice();
        return;
    }

    if (state.deviceStatus === "available_for_registration") {
        state.notice.device = {
            level: "warning",
            text: "Perangkat belum terdaftar.",
            action: "register_device"
        };
        renderUnifiedNotice();
        return;
    }

    if (state.deviceStatus === "owned_by_you") {
        if (state.deviceInfo?.status === "approved") {
            state.notice.device = null;
            renderUnifiedNotice();
            return;
        }

        state.notice.device = {
            level: "info",
            text: "Perangkat menunggu persetujuan admin."
        };
        renderUnifiedNotice();
        return;
    }

    state.notice.device = {
        level: "warning",
        text: "Status perangkat tidak diketahui."
    };
    renderUnifiedNotice();
}

/* ==========================================================
   GEOLOCATION
   ========================================================== */
function renderAreaNotice() {
    if (IS_OFFLINE_MODE) {
        state.notice.area = {
            level: "info",
            text: "Mode jaringan lokal aktif: GPS dan kamera dinonaktifkan."
        };
        renderUnifiedNotice();
        return;
    }

    if (SERVER.isBebasRadius) {
        state.notice.area = null;
        renderUnifiedNotice();
        return;
    }

    if (!state.gpsReady) {
        state.notice.area = {
            level: "info",
            text: "Mendapatkan lokasi..."
        };
        renderUnifiedNotice();
        return;
    }

    const jarak = state.jarakUser ?? 0;
    const tampil = jarak >= 1000 ? (jarak / 1000).toFixed(2) + " km" : jarak + " m";

    if (state.userInArea) {
        state.notice.area = {
            level: "success",
            text: "Anda di area kantor."
        };
        renderUnifiedNotice();
        return;
    }

    state.notice.area = {
        level: "danger",
        html: `Anda di <b>luar area</b> (${tampil}).`
    };
    renderUnifiedNotice();
}

function startGeolocation() {
    if (IS_OFFLINE_MODE) {
        state.userLat = 0;
        state.userLng = 0;
        state.jarakUser = 0;
        state.userInArea = true;
        state.gpsReady = true;

        renderAreaNotice();
        syncUI();
        return;
    }

    if (!navigator.geolocation) {
        state.gpsReady = false;
        state.notice.area = {
            level: "danger",
            text: "Browser tidak mendukung GPS/geolokasi."
        };
        renderUnifiedNotice();
        syncUI();
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (pos) => {
            state.userLat = pos.coords.latitude;
            state.userLng = pos.coords.longitude;

            if (SERVER.unitLatitude !== null && SERVER.unitLongitude !== null) {
                const jarak = hitungJarak(state.userLat, state.userLng, SERVER.unitLatitude, SERVER.unitLongitude);
                state.jarakUser = jarak;

                if (SERVER.isBebasRadius) {
                    // WFA: jarak tetap dicatat, tapi tidak dipakai untuk blokir absen.
                    state.userInArea = true;
                } else if (SERVER.effectiveRadius > 0) {
                    state.userInArea = jarak <= SERVER.effectiveRadius;
                } else {
                    state.userInArea = true;
                }
            } else {
                state.jarakUser = 0;
                state.userInArea = true;
            }

            state.gpsReady = true;
            renderAreaNotice();
            syncUI();
        },
        () => {
            state.gpsReady = false;
            state.notice.area = {
                level: "danger",
                text: "GPS gagal. Aktifkan GPS dan izinkan akses lokasi."
            };
            renderUnifiedNotice();
            syncUI();
        },
        { enableHighAccuracy: true }
    );
}

/* ==========================================================
   UI LOCK/UNLOCK
   ========================================================== */
function syncUI() {
    const btn = el("btn-absen");

    if (!btn) {
        renderUnifiedNotice();
        return;
    }

    btn.disabled = true;
    btn.style.display = "none";
    state.notice.shift = null;

    if (!SERVER.shiftId) {
        state.notice.shift = {
            level: "warning",
            html: "<b>Shift belum ditentukan.</b> Silakan hubungi admin."
        };
        renderUnifiedNotice();
        return;
    }

    if (state.deviceStatus !== "owned_by_you") {
        renderUnifiedNotice();
        return;
    }
    if (state.deviceInfo?.status !== "approved") {
        renderUnifiedNotice();
        return;
    }

    if (!state.gpsReady) {
        renderUnifiedNotice();
        return;
    }

    if (!isAllowedAbsensiClient()) {
        btn.style.display = "none";
        btn.disabled = true;
        updateAccessWarning();
        return;
    }

    btn.style.display = "inline-block";

    if (!IS_OFFLINE_MODE && !SERVER.isBebasRadius && !state.userInArea) {
        btn.disabled = true;
        btn.innerHTML = "Di luar area";
        renderUnifiedNotice();
        return;
    }

    if (window.ABSEN.tipe === "pulang" && !window.ABSEN.laporanAda) {
        btn.disabled = true;
        btn.innerHTML = "Isi laporan harian";
        renderUnifiedNotice();
        return;
    }

    btn.disabled = false;
    btn.innerHTML = window.ABSEN.labelAsli;
    renderUnifiedNotice();
}

/* ==========================================================
   SELFIE
   ========================================================== */
function resetSelfieState() {
    state.selfieData = null;

    const video = el("videoSelfie");
    const canvas = el("canvasSelfie");
    const btnAmbil = el("btnAmbilFoto");
    const btnKirim = el("btnKirimFoto");

    if (canvas) canvas.style.display = "none";
    if (video) video.style.display = "block";

    if (btnAmbil) btnAmbil.innerHTML = "Ambil Foto";
    if (btnKirim) btnKirim.disabled = true;

    if (state.cameraStream) {
        state.cameraStream.getTracks().forEach((t) => t.stop());
        state.cameraStream = null;
    }
}

function showSelfieModal() {
    resetSelfieState();
    const modalEl = el("modalSelfie");
    if (!modalEl) return;

    const modal = new bootstrap.Modal(modalEl);

    modalEl.addEventListener("shown.bs.modal", () => {
        startCamera();
    }, { once: true });

    modal.show();
}

async function startCamera() {
    const video = el("videoSelfie");
    const btnAmbil = el("btnAmbilFoto");
    const btnKirim = el("btnKirimFoto");

    if (!video || !navigator.mediaDevices?.getUserMedia) {
        alert("Perangkat tidak mendukung akses kamera.");
        return;
    }

    if (btnAmbil) btnAmbil.disabled = true;
    if (btnKirim) btnKirim.disabled = true;

    const constraintsList = [
        { video: { facingMode: { ideal: "user" }, width: { ideal: 1280 }, height: { ideal: 720 } } },
        { video: { facingMode: "user" } },
        { video: true }
    ];

    let stream = null;
    for (const constraints of constraintsList) {
        try {
            stream = await navigator.mediaDevices.getUserMedia(constraints);
            if (stream) break;
        } catch (_) {
            stream = null;
        }
    }

    if (!stream) {
        alert("Kamera tidak dapat diakses.");
        return;
    }

    state.cameraStream = stream;

    video.setAttribute("autoplay", "true");
    video.setAttribute("playsinline", "true");
    video.muted = true;
    video.srcObject = stream;

    try {
        await video.play();
    } catch (_) {
        // Will continue and verify readiness below.
    }

    const ready = await new Promise((resolve) => {
        let done = false;
        const finish = (ok) => {
            if (done) return;
            done = true;
            resolve(ok);
        };

        if (video.readyState >= 2 && video.videoWidth > 0 && video.videoHeight > 0) {
            finish(true);
            return;
        }

        video.addEventListener("loadeddata", () => finish(true), { once: true });
        setTimeout(() => finish(false), 2000);
    });

    if (!ready || video.videoWidth === 0 || video.videoHeight === 0) {
        alert("Kamera aktif tetapi gambar belum terbaca. Coba ulangi atau tutup aplikasi lain yang memakai kamera.");
        resetSelfieState();
        return;
    }

    if (btnAmbil) btnAmbil.disabled = false;
}

function ambilFoto() {
    const video = el("videoSelfie");
    const canvas = el("canvasSelfie");
    if (!video || !canvas) return;

    if (video.readyState < 2 || video.videoWidth === 0 || video.videoHeight === 0) {
        alert("Kamera belum siap. Tunggu sebentar lalu coba lagi.");
        return;
    }

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    const ctx = canvas.getContext("2d");
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    state.selfieData = canvas.toDataURL("image/jpeg");

    video.style.display = "none";
    canvas.style.display = "block";

    const btnAmbil = el("btnAmbilFoto");
    const btnKirim = el("btnKirimFoto");
    if (btnAmbil) btnAmbil.innerHTML = "Ulangi Foto";
    if (btnKirim) btnKirim.disabled = false;

    if (state.cameraStream) {
        state.cameraStream.getTracks().forEach((t) => t.stop());
        state.cameraStream = null;
    }
}

function ulangiFoto() {
    resetSelfieState();
    startCamera();
}

/* ==========================================================
   SUBMIT ABSEN
   ========================================================== */
async function kirimAbsen() {
    if (state.isSubmitting) return;
    if (!IS_OFFLINE_MODE && !state.selfieData) return;

    state.isSubmitting = true;
    const btnKirim = el("btnKirimFoto");
    const btnAbsen = el("btn-absen");
    const prevKirimHtml = btnKirim ? btnKirim.innerHTML : "";
    if (btnKirim) {
        btnKirim.disabled = true;
        btnKirim.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengirim...';
    }
    if (btnAbsen) {
        btnAbsen.disabled = true;
    }

    try {
        const payload = {
            tipe: window.ABSEN.tipe,
            lat: IS_OFFLINE_MODE ? 0 : state.userLat,
            lng: IS_OFFLINE_MODE ? 0 : state.userLng,
            jarak: IS_OFFLINE_MODE ? 0 : state.jarakUser,
            device_id: state.deviceId,
            shift_id: SERVER.shiftId,
            is_android_app: isAndroidWebView(),
            is_ios: isIOSDevice(),
            foto: IS_OFFLINE_MODE ? null : state.selfieData
        };

        const res = await fetch("<?= site_url('absensi/submit') ?>", {
            method: "POST",
            headers: withCsrfHeaders({ "Content-Type": "application/json" }),
            credentials: "same-origin",
            body: JSON.stringify(payload)
        });

        const json = await readJsonOrThrow(res, "submit absensi");
        if (json.status === "success") {
            location.reload();
            return;
        }
        alert(json.message || "Gagal menyimpan absensi.");
    } catch (err) {
        alert(err?.message || "Gagal mengirim absensi.");
    } finally {
        state.isSubmitting = false;
        if (btnKirim) {
            btnKirim.disabled = false;
            btnKirim.innerHTML = prevKirimHtml || "Kirim Absen";
        }
        if (btnAbsen) {
            syncUI();
        }
    }
}

function absen(tipe) {
    if (!isAllowedAbsensiClient()) {
        alert("Absensi hanya dapat dilakukan melalui APK Android (WebView) atau browser iOS / iPhone.");
        return;
    }
    window.absenTipe = tipe;
    if (IS_OFFLINE_MODE) {
        kirimAbsen();
        return;
    }
    showSelfieModal();
}

/* ==========================================================
   ACCESS WARNING
   ========================================================== */
function updateAccessWarning() {
    if (!ENFORCE_MOBILE_CLIENT_ONLY) {
        state.notice.access = null;
        renderUnifiedNotice();
        return;
    }

    if (!isAllowedAbsensiClient()) {
        const osName = detectOsName();
        state.notice.access = {
            level: "danger",
            html: "<b>Akses absensi dibatasi.</b> Tombol absensi hanya dapat diakses melalui <b>APK Android (WebView)</b> atau <b>browser iOS / iPhone</b>.<br><span class='small'>Perangkat/browser saat ini: <b>" + osName + "</b>.</span>"
        };
    } else {
        state.notice.access = null;
    }
    renderUnifiedNotice();
}

window.onAndroidReady = function () {
    updateAccessWarning();
    syncUI();
};

/* ==========================================================
   INIT
   ========================================================== */
document.addEventListener("hidden.bs.modal", function (e) {
    if (e.target.id === "modalSelfie") {
        resetSelfieState();
    }
});

document.addEventListener("DOMContentLoaded", () => {
    renderUserModeInfo();
    updateAccessWarning();
    startGeolocation();
    checkDevice();

    if (el("btnAmbilFoto")) {
        el("btnAmbilFoto").onclick = () => state.selfieData ? ulangiFoto() : ambilFoto();
    }

    if (el("btnKirimFoto")) {
        el("btnKirimFoto").onclick = kirimAbsen;
    }
});
</script>
