<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Layar Display</title>
  <style>
    * { box-sizing: border-box; }
    html, body {
      margin: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      background: #000;
      color: #fff;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif;
    }

    .screen {
      position: relative;
      width: 100vw;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #000;
    }

    .media-wrap {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0;
    }

    .media {
      width: 100%;
      height: 100%;
      object-fit: contain;
      background: #000;
      transform-origin: center center;
    }

    .layer {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity .8s ease, transform .8s ease;
      will-change: opacity, transform;
    }
    .layer.is-active {
      opacity: 1;
    }

    /* Effects */
    .effect-crossfade .layer {
      transform: scale(1);
    }

    .effect-slide_left .layer {
      transform: translateX(6%);
    }
    .effect-slide_left .layer.is-active {
      transform: translateX(0%);
    }

    .effect-zoom_fade .layer {
      transform: scale(1.06);
    }
    .effect-zoom_fade .layer.is-active {
      transform: scale(1.0);
    }

    .hint {
      position: absolute;
      bottom: 12px;
      right: 12px;
      font-size: 12px;
      opacity: .5;
      user-select: none;
    }

    .btn-fullscreen {
      position: absolute;
      top: 12px;
      right: 12px;
      z-index: 10;
      padding: 10px 12px;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,.25);
      background: rgba(0,0,0,.35);
      color: #fff;
      font-size: 13px;
      cursor: pointer;
      backdrop-filter: blur(6px);
    }
    .btn-fullscreen:hover { background: rgba(0,0,0,.55); }
  </style>
</head>
<body>
  <?php $effect = (string) ($effect ?? 'crossfade'); ?>
  <div class="screen effect-<?= esc($effect) ?>">
    <button id="btnFullscreen" class="btn-fullscreen" type="button">Fullscreen</button>
    <div id="mediaWrap" class="media-wrap">
      <div id="layerA" class="layer"></div>
      <div id="layerB" class="layer"></div>
    </div>
    <div class="hint">/layar_display</div>
  </div>

  <?php
    $items = $items ?? [];
    $payload = [];
    foreach ($items as $it) {
      if (empty($it['filename']) || empty($it['media_type'])) {
        continue;
      }
      $payload[] = [
        'type' => (string) $it['media_type'],
        'url' => base_url('uploads/layar_display/' . $it['filename']),
        'rotation' => (int) ($it['rotation'] ?? 0),
      ];
    }
  ?>

  <script>
    const items = <?= json_encode($payload, JSON_UNESCAPED_SLASHES) ?>;
    const intervalSec = <?= (int) ($interval ?? 8) ?>;

    const layerA = document.getElementById('layerA');
    const layerB = document.getElementById('layerB');
    let activeLayer = layerA;
    let idleLayer = layerB;
    let idx = 0;
    let timer = null;
    let videoEl = null;

    // Fullscreen
    const btnFullscreen = document.getElementById('btnFullscreen');
    function isFullscreen() {
      return !!document.fullscreenElement;
    }
    async function toggleFullscreen() {
      try {
        if (!isFullscreen()) {
          await document.documentElement.requestFullscreen();
        } else {
          await document.exitFullscreen();
        }
      } catch (e) {
        // ignore
      }
      if (btnFullscreen) {
        btnFullscreen.textContent = isFullscreen() ? 'Exit Fullscreen' : 'Fullscreen';
      }
    }
    if (btnFullscreen) {
      btnFullscreen.addEventListener('click', toggleFullscreen);
      document.addEventListener('fullscreenchange', () => {
        btnFullscreen.textContent = isFullscreen() ? 'Exit Fullscreen' : 'Fullscreen';
      });
    }

    function clearLayer(layer) {
      while (layer.firstChild) layer.removeChild(layer.firstChild);
    }

    function swapLayers() {
      const tmp = activeLayer;
      activeLayer = idleLayer;
      idleLayer = tmp;
    }

    function showItem(i) {
      if (!Array.isArray(items) || items.length === 0) {
        clearLayer(layerA);
        clearLayer(layerB);
        layerA.classList.add('is-active');
        layerB.classList.remove('is-active');
        const empty = document.createElement('div');
        empty.style.opacity = '0.7';
        empty.textContent = 'Belum ada media untuk ditampilkan.';
        layerA.appendChild(empty);
        return;
      }

      idx = ((i % items.length) + items.length) % items.length;
      const item = items[idx];
      clearTimeout(timer);
      if (videoEl) {
        try { videoEl.pause(); } catch (e) {}
        videoEl = null;
      }

      // Prepare idle layer
      clearLayer(idleLayer);
      idleLayer.classList.remove('is-active');

      const rot = (item.rotation || 0);
      const absRot = Math.abs(rot) % 180;
      const needsSwap = absRot === 90;
      const vw = Math.max(1, window.innerWidth || 1);
      const vh = Math.max(1, window.innerHeight || 1);
      const scale = needsSwap ? Math.min(vw / vh, vh / vw) : 1;

      if (item.type === 'video') {
        const v = document.createElement('video');
        v.className = 'media';
        v.src = item.url;
        v.autoplay = true;
        v.muted = true;
        v.playsInline = true;
        v.controls = false;
        v.preload = 'auto';
        v.style.transform = `rotate(${rot}deg) scale(${scale})`;
        v.onended = () => next();
        v.onerror = () => next();
        idleLayer.appendChild(v);
        videoEl = v;

        // Transition
        idleLayer.offsetHeight; // force reflow
        idleLayer.classList.add('is-active');
        activeLayer.classList.remove('is-active');
        swapLayers();

        const playPromise = v.play();
        if (playPromise && typeof playPromise.catch === 'function') {
          playPromise.catch(() => next());
        }
        return;
      }

      const img = document.createElement('img');
      img.className = 'media';
      img.src = item.url;
      img.alt = '';
      img.style.transform = `rotate(${rot}deg) scale(${scale})`;
      img.onload = () => {
        timer = setTimeout(() => next(), intervalSec * 1000);
      };
      img.onerror = () => next();
      idleLayer.appendChild(img);

      // Transition
      idleLayer.offsetHeight; // force reflow
      idleLayer.classList.add('is-active');
      activeLayer.classList.remove('is-active');
      swapLayers();
    }

    function next() {
      showItem(idx + 1);
    }

    // Mulai
    showItem(0);
  </script>
</body>
</html>
