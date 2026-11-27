<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Backdrop Screen</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Aclonica&family=Akaya+Telivigala&family=Aladin&family=Alex+Brush&family=Anton&family=Audiowide&family=Autour+One&family=Bagel+Fat+One&family=Bebas+Neue&family=Bellota:wght@400;700&family=Berkshire+Swash&family=Bodoni+Moda:wght@400;700&family=Bruno+Ace+SC&family=Bungee+Shade&family=Cairo:wght@400;700&family=Caveat:wght@400;700&family=Ceviche+One&family=Chango&family=Cinzel:wght@400;700&family=Cinzel+Decorative:wght@400;700&family=Concert+One&family=Cormorant+Garamond:wght@400;700&family=Dancing+Script:wght@400;700&family=Fascinate+Inline&family=Fondamento:ital@0;1&family=Gasoek+One&family=Great+Vibes&family=Gugi&family=Happy+Monkey&family=Jua&family=Kanit:wght@400;700&family=Lobster&family=Merriweather:wght@400;700&family=Metamorphous&family=Mitr:wght@400;700&family=Mogra&family=Montserrat:wght@400;700&family=Montserrat+Alternates:wght@400;700&family=Nunito:wght@400;700&family=Open+Sans:wght@400;700&family=Orbitron:wght@400;700&family=Oswald:wght@400;700&family=Outfit:wght@400;700&family=Pacifico&family=Passero+One&family=Permanent+Marker&family=Playfair+Display:wght@400;700&family=Plus+Jakarta+Sans:wght@400;700&family=Poppins:wght@400;700&family=Raleway:wght@400;700&family=Recursive:wght@400;700&family=Righteous&family=Roboto:wght@400;700&family=Rowdies:wght@300;400;700&family=Russo+One&family=Rye&family=Sacramento&family=Saira+Stencil+One&family=Satisfy&family=Secular+One&family=Sigmar&family=Space+Grotesk:wght@400;700&family=Syncopate:wght@400;700&family=Syne:wght@400;700&family=Tajawal:wght@400;700&family=Train+One&family=Ubuntu:wght@400;700&family=Uncial+Antiqua&family=Vampiro+One&family=Viga&family=Zen+Loop:ital,wght@0,400;0,700;1,400&family=Zhi+Mang+Xing&display=swap">

  <?php
    $setting = $setting ?? [];
    $bgOverlayColor = $setting['background_overlay_color'] ?? '#000000';
    $bgOverlayOpacity = max(0, min(100, (int) ($setting['background_overlay_opacity'] ?? 0)));
    $bgBlur = max(0, min(20, (int) ($setting['background_blur'] ?? 0)));
    $bgBrightness = max(50, min(200, (int) ($setting['background_brightness'] ?? 100)));
    $bgContrast = max(50, min(200, (int) ($setting['background_contrast'] ?? 100)));
    $bgEffect = (string) ($setting['background_effect'] ?? 'none');
    $backgroundList = [];
    if (!empty($backgrounds) && is_array($backgrounds)) {
      foreach ($backgrounds as $candidate) {
        if (is_string($candidate) && $candidate !== '') {
          $backgroundList[] = $candidate;
        }
      }
    }
    if ($backgroundList === [] && !empty($background)) {
      $backgroundList[] = (string) $background;
    }
    $multiBackgroundEnabled = !empty($setting['multi_background_enabled']) && count($backgroundList) > 1;
    $multiBackgroundInterval = max(3, min(120, (int) ($setting['multi_background_interval'] ?? 10)));
    $multiTransition = (string) ($setting['multi_background_transition'] ?? 'page_flip');
    if (!in_array($multiTransition, ['page_flip', 'crossfade', 'slide_left', 'slide_roll', 'zoom_fade', 'cube_3d', 'curtain_split', 'iris_circle'], true)) {
      $multiTransition = 'page_flip';
    }
    $backgroundUrls = [];
    foreach ($backgroundList as $bgItem) {
      $backgroundUrls[] = str_starts_with($bgItem, 'preset:') ? $bgItem : base_url($bgItem);
    }

    $logoLeft = $setting['logo_left'] ?? '';
    $logoCenter = $setting['logo_center'] ?? '';
    $logoRight = $setting['logo_right'] ?? '';
    $logoBottom = $setting['logo_bottom'] ?? '';
    $logoLeftHeight = max(20, min(400, (int) ($setting['logo_left_height'] ?? 80)));
    $logoCenterHeight = max(20, min(400, (int) ($setting['logo_center_height'] ?? 120)));
    $logoRightHeight = max(20, min(400, (int) ($setting['logo_right_height'] ?? 80)));
    $logoBottomHeight = max(20, min(400, (int) ($setting['logo_bottom_height'] ?? 70)));
    $showLogoLeft = !empty($setting['show_logo_left']);
    $showLogoCenter = !empty($setting['show_logo_center']);
    $showLogoRight = !empty($setting['show_logo_right']);
    $showLogoBottom = !empty($setting['show_logo_bottom']);
    $logoLeftEffect = in_array(($setting['logo_left_effect'] ?? 'none'), ['none', 'shadow', 'glow', 'float', 'pulse', 'breathe', 'spin_180', 'spin_1880'], true) ? $setting['logo_left_effect'] : 'none';
    $logoCenterEffect = in_array(($setting['logo_center_effect'] ?? 'none'), ['none', 'shadow', 'glow', 'float', 'pulse', 'breathe', 'spin_180', 'spin_1880'], true) ? $setting['logo_center_effect'] : 'none';
    $logoRightEffect = in_array(($setting['logo_right_effect'] ?? 'none'), ['none', 'shadow', 'glow', 'float', 'pulse', 'breathe', 'spin_180', 'spin_1880'], true) ? $setting['logo_right_effect'] : 'none';
    $logoBottomEffect = in_array(($setting['logo_bottom_effect'] ?? 'none'), ['none', 'shadow', 'glow', 'float', 'pulse', 'breathe', 'spin_180', 'spin_1880'], true) ? $setting['logo_bottom_effect'] : 'none';
  ?>

  <style>
    * { box-sizing: border-box; }
    html, body {
      margin: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      font-family: 'Poppins', sans-serif;
      color: #fff;
      background: #111;
    }

    .screen-wrap {
      position: relative;
      width: 100vw;
      height: 100vh;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 2rem 2.5rem;
      text-align: center;
    }

    .bg-layer,
    .overlay-layer {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }

    .bg-layer {
      background-repeat: no-repeat;
      background-position: center center;
      background-size: cover;
      transform-origin: center;
      filter: blur(<?= $bgBlur ?>px) brightness(<?= $bgBrightness ?>%) contrast(<?= $bgContrast ?>%);
      opacity: 0;
      transition: opacity .85s ease, transform .85s ease;
      z-index: 0;
      will-change: transform, opacity;
      backface-visibility: hidden;
    }

    .bg-layer.is-active {
      opacity: 1;
      z-index: 1;
    }

    .screen-wrap.multi-transition-page_flip .bg-layer {
      transform-origin: left center;
      perspective: 1200px;
    }

    .screen-wrap.multi-transition-page_flip .bg-layer.is-enter-pre {
      transform: rotateY(72deg);
      opacity: 0;
    }

    .screen-wrap.multi-transition-page_flip .bg-layer.is-entering {
      transform: rotateY(0deg);
      opacity: 1;
    }

    .screen-wrap.multi-transition-page_flip .bg-layer.is-leaving {
      transform: rotateY(-72deg);
      opacity: 0;
    }

    .screen-wrap.multi-transition-slide_left .bg-layer.is-enter-pre {
      transform: translateX(8%);
      opacity: 0;
    }

    .screen-wrap.multi-transition-slide_left .bg-layer.is-entering {
      transform: translateX(0);
      opacity: 1;
    }

    .screen-wrap.multi-transition-slide_left .bg-layer.is-leaving {
      transform: translateX(-8%);
      opacity: 0;
    }

    .screen-wrap.multi-transition-slide_roll .bg-layer {
      transition: transform 1.05s cubic-bezier(.25, .55, .2, 1), opacity .35s linear;
    }

    .screen-wrap.multi-transition-slide_roll .bg-layer.is-enter-pre {
      transform: translateX(100%);
      opacity: 1;
    }

    .screen-wrap.multi-transition-slide_roll .bg-layer.is-entering {
      transform: translateX(0);
      opacity: 1;
    }

    .screen-wrap.multi-transition-slide_roll .bg-layer.is-leaving {
      transform: translateX(-100%);
      opacity: 1;
    }

    .screen-wrap.multi-transition-zoom_fade .bg-layer.is-enter-pre {
      transform: scale(1.08);
      opacity: 0;
    }

    .screen-wrap.multi-transition-zoom_fade .bg-layer.is-entering {
      transform: scale(1);
      opacity: 1;
    }

    .screen-wrap.multi-transition-zoom_fade .bg-layer.is-leaving {
      transform: scale(.94);
      opacity: 0;
    }

    .screen-wrap.multi-transition-crossfade .bg-layer.is-enter-pre {
      opacity: 0;
    }

    /* Transisi Tambahan: Cube 3D, Curtain Split, Iris Circle */
    .screen-wrap.multi-transition-cube_3d { perspective: 1400px; }
    .screen-wrap.multi-transition-cube_3d .bg-layer { transition: transform .95s cubic-bezier(.4,0,.2,1), opacity .6s ease; }
    .screen-wrap.multi-transition-cube_3d .bg-layer.is-enter-pre { transform: rotateY(90deg) scale(.92); opacity: 0; }
    .screen-wrap.multi-transition-cube_3d .bg-layer.is-entering { transform: rotateY(0deg) scale(1); opacity: 1; }
    .screen-wrap.multi-transition-cube_3d .bg-layer.is-leaving { transform: rotateY(-90deg) scale(.92); opacity: 0; }

    .screen-wrap.multi-transition-curtain_split .bg-layer { transition: clip-path .95s cubic-bezier(.2,.8,.2,1), opacity .5s ease; }
    .screen-wrap.multi-transition-curtain_split .bg-layer.is-enter-pre { clip-path: inset(0 50% 0 50%); opacity: 1; }
    .screen-wrap.multi-transition-curtain_split .bg-layer.is-entering { clip-path: inset(0 0 0 0); opacity: 1; }
    .screen-wrap.multi-transition-curtain_split .bg-layer.is-leaving { opacity: 0; }

    .screen-wrap.multi-transition-iris_circle .bg-layer { transition: clip-path .95s cubic-bezier(.2,.8,.2,1), opacity .5s ease; }
    .screen-wrap.multi-transition-iris_circle .bg-layer.is-enter-pre { clip-path: circle(0% at 50% 50%); opacity: 1; }
    .screen-wrap.multi-transition-iris_circle .bg-layer.is-entering { clip-path: circle(120% at 50% 50%); opacity: 1; }
    .screen-wrap.multi-transition-iris_circle .bg-layer.is-leaving { opacity: 0; }

    /* 8 Built-in Animated Background Presets */
    .bg-preset-merah_putih_podium {
      background: linear-gradient(-45deg, #450a0a, #991b1b, #dc2626, #f87171, #7f1d1d);
      background-size: 320% 320%;
      animation: presetGradFlow 16s ease infinite;
    }
    .bg-preset-aurora_borealis {
      background: linear-gradient(-45deg, #042f2e, #0f766e, #1d4ed8, #6d28d9, #065f46);
      background-size: 350% 350%;
      animation: presetGradFlow 18s ease infinite;
    }
    .bg-preset-royal_navy_gold {
      background: radial-gradient(circle at 20% 20%, rgba(251,191,36,.28), transparent 45%),
                  radial-gradient(circle at 80% 80%, rgba(217,119,6,.25), transparent 50%),
                  linear-gradient(135deg, #020617 0%, #0f172a 45%, #1e3a8a 100%);
      background-size: 220% 220%;
      animation: presetGradFlow 20s ease infinite;
    }
    .bg-preset-deep_crimson_stage {
      background: radial-gradient(circle at 50% 25%, rgba(239,68,68,.42), transparent 55%),
                  radial-gradient(circle at 50% 90%, rgba(185,28,28,.35), transparent 60%),
                  #1a0303;
      animation: presetPulseStage 9s ease-in-out infinite alternate;
    }
    .bg-preset-cyber_grid_3d {
      background: linear-gradient(180deg, #050816 0%, #0f172a 55%, #083344 100%);
    }
    .bg-preset-nebula_mesh {
      background: radial-gradient(circle at 18% 28%, rgba(236,72,153,.45), transparent 48%),
                  radial-gradient(circle at 82% 24%, rgba(56,189,248,.42), transparent 45%),
                  radial-gradient(circle at 52% 82%, rgba(139,92,246,.48), transparent 52%),
                  #090d16;
      background-size: 200% 200%;
      animation: presetGradFlow 15s ease infinite;
    }
    .bg-preset-starfield_warp {
      background: radial-gradient(ellipse at center, #1e293b 0%, #090d16 55%, #020617 100%);
    }
    .bg-preset-dark_slate_elegance {
      background: linear-gradient(135deg, #090d16 0%, #1e293b 50%, #0f172a 100%);
      background-size: 220% 220%;
      animation: presetGradFlow 22s ease infinite;
    }
    @keyframes presetGradFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    @keyframes presetPulseStage {
      0% { filter: brightness(95%) contrast(102%); }
      100% { filter: brightness(112%) contrast(108%); }
    }

    .screen-wrap.multi-transition-crossfade .bg-layer.is-entering {
      opacity: 1;
    }

    .screen-wrap.multi-transition-crossfade .bg-layer.is-leaving {
      opacity: 0;
    }

    .bg-layer.zoom {
      animation: bgZoom 26s ease-in-out infinite alternate;
    }

    .bg-layer.pan {
      animation: bgPan 35s ease-in-out infinite alternate;
    }

    .bg-layer.kenburns {
      animation: bgKenBurns 34s ease-in-out infinite alternate;
    }

    .overlay-layer {
      background: <?= esc($bgOverlayColor) ?>;
      opacity: <?= $bgOverlayOpacity / 100 ?>;
    }

    .beam-overlay {
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      overflow: hidden;
    }

    .beam {
      position: absolute;
      top: -20%;
      right: -28%;
      width: 78%;
      height: 120%;
      transform: rotate(-18deg);
      background: linear-gradient(
        120deg,
        rgba(255,255,255,0) 0%,
        rgba(255,245,190,0.06) 24%,
        rgba(255,255,255,0.18) 46%,
        rgba(255,255,255,0.22) 52%,
        rgba(255,245,190,0.08) 76%,
        rgba(255,255,255,0) 100%
      );
      mix-blend-mode: screen;
      filter: blur(8px);
      opacity: 0;
      animation: beamSweep 9s cubic-bezier(.32,.1,.25,1) infinite;
      will-change: transform, opacity;
    }

    .beam.beam-delayed {
      animation-delay: 4.2s;
      opacity: .45;
    }

    .content-layer {
      position: relative;
      z-index: 2;
      width: min(92vw, 1800px);
      padding-top: 150px;
    }

    .logo-row {
      position: fixed;
      top: 18px;
      left: 2.5rem;
      right: 2.5rem;
      display: grid;
      grid-template-columns: 1fr auto 1fr;
      align-items: center;
      margin-bottom: 0;
      min-height: 70px;
      gap: 1.2rem;
      transform: none;
      z-index: 6;
      pointer-events: none;
    }

    .logo-bottom {
      position: fixed;
      left: 50%;
      bottom: 42px;
      transform: translateX(-50%);
      z-index: 7;
      pointer-events: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo-cell { display: flex; align-items: center; }
    .logo-cell.left { justify-content: flex-start; }
    .logo-cell.center { justify-content: center; }
    .logo-cell.right { justify-content: flex-end; }

    .logo-cell img {
      width: auto;
      height: auto;
      object-fit: contain;
      filter:
        drop-shadow(0 0 3px rgba(255, 255, 255, .85))
        drop-shadow(0 0 8px rgba(255, 255, 255, .55))
        drop-shadow(0 0 14px rgba(0, 0, 0, .45));
    }

    .logo-cell.center img {
      margin-top: 2px;
    }

    .logo-effect-shadow {
      filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.45));
    }

    .logo-effect-glow {
      filter: drop-shadow(0 0 12px rgba(255, 255, 255, 0.85));
    }

    .logo-effect-float {
      animation: logoFloat 4s ease-in-out infinite;
    }

    .logo-effect-pulse {
      animation: logoPulse 2.8s ease-in-out infinite;
    }

    .logo-effect-breathe {
      animation: logoBreathe 5.2s ease-in-out infinite;
      transform-origin: center center;
    }

    .logo-spin-wrap {
      position: relative;
      display: inline-block;
      transform-style: preserve-3d;
      animation: logoSpinBurst 10s ease-in-out infinite;
    }

    .logo-spin-wrap img {
      display: block;
      backface-visibility: hidden;
      -webkit-backface-visibility: hidden;
    }

    .logo-spin-wrap .logo-spin-back {
      position: absolute;
      inset: 0;
      transform: rotateY(180deg);
    }

    .baris {
      display: block;
      width: 100%;
      line-height: 1.2;
    }

    .baris-tanggal {
      display: inline-block;
      width: auto;
      max-width: 100%;
      margin-left: auto;
      margin-right: auto;
      padding: .3em .9em;
      border-radius: 999px;
      background: linear-gradient(90deg, rgba(0, 0, 0, .42), rgba(255, 255, 255, .14));
      border: 1px solid rgba(255, 255, 255, .28);
      backdrop-filter: blur(2px);
    }

    .wave-bottom {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 160px;
      z-index: 2;
      overflow: hidden;
      pointer-events: none;
    }

    .wave {
      position: absolute;
      left: -25%;
      width: 150%;
      height: 160px;
      border-radius: 44%;
      opacity: .45;
      background: radial-gradient(ellipse at center, rgba(84, 171, 255, .72) 0%, rgba(28, 85, 174, .18) 70%, rgba(0, 0, 0, 0) 100%);
      bottom: -105px;
      animation: drift 14s linear infinite;
    }

    .wave.wave-2 {
      opacity: .3;
      animation-duration: 20s;
      bottom: -112px;
      background: radial-gradient(ellipse at center, rgba(160, 214, 255, .7) 0%, rgba(56, 116, 205, .22) 70%, rgba(0, 0, 0, 0) 100%);
    }

    #snowCanvas {
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      display: <?= in_array($bgEffect, ['snow', 'rain', 'sparkle', 'dust'], true) ? 'block' : 'none' ?>;
    }
    #moleculeLayer {
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      display: <?= $bgEffect === 'molecule' ? 'block' : 'none' ?>;
    }
    #moleculeLayer svg {
      width: 100%;
      height: 100%;
      display: block;
    }
    .molecule-line {
      stroke: rgba(255, 208, 182, .36);
      stroke-linecap: round;
    }
    .molecule-dot {
      fill: #ffd8c0;
      filter: drop-shadow(0 0 4px rgba(255, 214, 190, .35));
    }

    .textfx-electric {
      background: linear-gradient(90deg, #ffffff 0%, #6ee7ff 18%, #ffffff 36%, #69d7ff 52%, #ffffff 68%, #7bcfff 84%, #ffffff 100%);
      background-size: 240% 100%;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      -webkit-text-fill-color: transparent;
      animation: electricFlow 2.25s linear infinite, electricFlicker .275s steps(2, end) infinite;
    }

    .textfx-wave {
      animation: textWave 2.4s ease-in-out infinite;
    }

    .textfx-stagger {
      opacity: 0;
      transform: translateY(14px);
      animation: lineStaggerIn .72s cubic-bezier(.2, .8, .2, 1) forwards;
      animation-delay: calc((var(--line-index, 1) - 1) * 160ms);
    }

    .textfx-typewriter {
      display: inline-block;
      white-space: nowrap;
      overflow: hidden;
      border-right: .08em solid rgba(255,255,255,.85);
      animation: typeCaretBlink .85s steps(1, end) infinite;
      max-width: min(96vw, 1900px);
    }

    /* 5 Efek Teks Megah Baru */
    .textfx-gold_shimmer {
      background: linear-gradient(90deg, #b45309 0%, #fef08a 25%, #f59e0b 50%, #fef9c3 75%, #b45309 100%);
      background-size: 220% auto;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent !important;
      animation: textGoldShimmer 4.2s linear infinite;
      filter: drop-shadow(0 3px 10px rgba(245, 158, 11, .42));
    }
    @keyframes textGoldShimmer {
      to { background-position: 220% center; }
    }

    .textfx-3d_extrude {
      text-shadow:
        0 1px 0 rgba(15,23,42,.9),
        0 2px 0 rgba(15,23,42,.85),
        0 3px 0 rgba(15,23,42,.8),
        0 4px 0 rgba(15,23,42,.75),
        0 5px 0 rgba(15,23,42,.7),
        0 8px 18px rgba(0,0,0,.65) !important;
    }

    .textfx-gradient_flow {
      background: linear-gradient(90deg, #60a5fa, #34d399, #f472b6, #facc15, #60a5fa);
      background-size: 240% auto;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent !important;
      animation: textGoldShimmer 6s linear infinite;
      filter: drop-shadow(0 2px 10px rgba(0,0,0,.45));
    }

    .textfx-glitch {
      animation: textGlitch 3.5s infinite;
    }
    @keyframes textGlitch {
      0%, 92%, 100% { transform: translate(0, 0); text-shadow: 0 2px 10px rgba(0,0,0,.5); }
      93% { transform: translate(-2px, 1px); text-shadow: -2px 0 #22d3ee, 2px 0 #f43f5e; }
      95% { transform: translate(2px, -1px); text-shadow: 2px 0 #22d3ee, -2px 0 #f43f5e; }
      97% { transform: translate(-1px, 0); text-shadow: -1px 0 #22d3ee, 1px 0 #f43f5e; }
    }

    .textfx-cinematic_zoom {
      animation: textCinematicZoom 6.5s ease-in-out infinite alternate;
    }
    @keyframes textCinematicZoom {
      0% { transform: scale(1); letter-spacing: 0em; }
      100% { transform: scale(1.03); letter-spacing: .04em; }
    }

    /* Layer Efek Panggung Baru: Aurora Wave, Stage Lasers, 3D Cyber Grid */
    .aurora-wave-layer, .stage-lasers-layer, .cyber-grid-layer {
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      overflow: hidden;
    }
    .aurora-wave-layer {
      opacity: <?= $bgEffect === 'aurora_wave' ? '1' : '0' ?>;
      background:
        radial-gradient(ellipse 80% 45% at 25% 30%, rgba(16, 185, 129, .28), transparent 65%),
        radial-gradient(ellipse 75% 45% at 75% 65%, rgba(59, 130, 246, .28), transparent 65%),
        radial-gradient(ellipse 65% 40% at 50% 45%, rgba(168, 85, 247, .22), transparent 65%);
      filter: blur(28px);
      animation: auroraDrift 14s ease-in-out infinite alternate;
    }
    @keyframes auroraDrift {
      0% { transform: translate3d(-3%, -2%, 0) scale(1); }
      100% { transform: translate3d(3%, 2%, 0) scale(1.08); }
    }

    .stage-lasers-layer {
      opacity: <?= $bgEffect === 'stage_lasers' ? '1' : '0' ?>;
      mix-blend-mode: screen;
    }
    .stage-laser {
      position: absolute;
      bottom: -15%;
      width: 14vmax;
      height: 150vmax;
      background: linear-gradient(to top, rgba(251,191,36,.32), rgba(255,255,255,.12) 45%, transparent 88%);
      filter: blur(8px);
      transform-origin: bottom center;
    }
    .stage-laser.l1 { left: 14%; animation: laserSweepL 7s ease-in-out infinite alternate; }
    .stage-laser.l2 { right: 14%; animation: laserSweepR 8.2s ease-in-out infinite alternate; }
    .stage-laser.l3 { left: 45%; opacity: .55; animation: laserSweepL 10s ease-in-out infinite alternate-reverse; }
    @keyframes laserSweepL {
      0% { transform: rotate(-28deg); }
      100% { transform: rotate(22deg); }
    }
    @keyframes laserSweepR {
      0% { transform: rotate(28deg); }
      100% { transform: rotate(-22deg); }
    }

    .cyber-grid-layer {
      opacity: <?= $bgEffect === 'cyber_grid' ? '1' : '0' ?>;
      perspective: 520px;
    }
    .cyber-grid-plane {
      position: absolute;
      left: -50%;
      right: -50%;
      bottom: -25%;
      height: 85%;
      background-image:
        linear-gradient(to right, rgba(34, 211, 238, .26) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(34, 211, 238, .26) 1px, transparent 1px);
      background-size: 56px 56px;
      transform: rotateX(68deg);
      animation: cyberGridScroll 4s linear infinite;
      mask-image: linear-gradient(to top, rgba(0,0,0,.95) 15%, transparent 92%);
    }
    @keyframes cyberGridScroll {
      0% { background-position: 0 0; }
      100% { background-position: 0 56px; }
    }

    .spotlight-layer {
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      overflow: hidden;
      opacity: <?= $bgEffect === 'spotlight' ? '1' : '0' ?>;
      transition: opacity .4s ease;
    }

    .spotlight-layer::before {
      content: '';
      position: absolute;
      width: 58vw;
      height: 58vw;
      max-width: 760px;
      max-height: 760px;
      left: -16vw;
      top: -12vh;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,255,255,.24) 0%, rgba(255,255,255,.14) 20%, rgba(255,255,255,.06) 44%, rgba(255,255,255,0) 72%);
      filter: blur(2px);
      animation: spotlightDrift 16s ease-in-out infinite alternate;
      mix-blend-mode: screen;
    }

    .light-rays-layer {
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      overflow: hidden;
      opacity: <?= $bgEffect === 'light_rays' ? '1' : '0' ?>;
      transition: opacity .4s ease;
    }

    .light-ray {
      position: absolute;
      width: 180vmax;
      height: 44vmax;
      top: -28vmax;
      left: -62vmax;
      transform-origin: 0 0;
      background: linear-gradient(90deg, rgba(255,255,255,.00) 0%, rgba(255,248,190,.14) 32%, rgba(255,255,255,.26) 50%, rgba(255,248,190,.12) 66%, rgba(255,255,255,0) 100%);
      filter: blur(6px);
      mix-blend-mode: screen;
      animation: lightRaysSweep 14s ease-in-out infinite;
      opacity: .46;
    }

    .light-ray.ray-2 {
      top: -22vmax;
      left: -48vmax;
      opacity: .34;
      animation-duration: 19s;
      animation-delay: -4.5s;
    }


    @keyframes bgZoom {
      from { transform: scale(1); }
      to { transform: scale(1.08); }
    }

    @keyframes bgPan {
      from { transform: scale(1.06) translateX(-2%); }
      to { transform: scale(1.06) translateX(2%); }
    }

    @keyframes bgKenBurns {
      0% { transform: scale(1.06) translate3d(-1.2%, -1.6%, 0); }
      45% { transform: scale(1.12) translate3d(1.6%, 1.2%, 0); }
      100% { transform: scale(1.16) translate3d(-1.4%, .9%, 0); }
    }

    @keyframes logoFloat {
      0% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
      100% { transform: translateY(0); }
    }

    @keyframes logoPulse {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.07); opacity: 0.9; }
    }

    @keyframes logoBreathe {
      0%, 100% { transform: scale(1); opacity: .95; }
      50% { transform: scale(1.04); opacity: 1; }
    }

    @keyframes drift {
      from { transform: translateX(0); }
      to { transform: translateX(-20%); }
    }

    @keyframes logoSpinBurst {
      0% { transform: rotateY(0deg); }
      18% { transform: rotateY(180deg); }
      100% { transform: rotateY(180deg); }
    }

    @keyframes electricFlow {
      from { background-position: 0% 50%; }
      to { background-position: 200% 50%; }
    }

    @keyframes electricFlicker {
      0%, 100% { filter: drop-shadow(0 0 4px rgba(90, 210, 255, .55)); }
      50% { filter: drop-shadow(0 0 10px rgba(120, 235, 255, .95)); }
    }

    @keyframes textWave {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(calc(-1px - (var(--ti, 35) * 0.05px))); }
    }

    @keyframes lineStaggerIn {
      from { opacity: 0; transform: translateY(14px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes spotlightDrift {
      0% { transform: translate3d(0, 0, 0) scale(.95); opacity: .52; }
      50% { transform: translate3d(22vw, 8vh, 0) scale(1.05); opacity: .68; }
      100% { transform: translate3d(44vw, 15vh, 0) scale(1.12); opacity: .46; }
    }

    @keyframes lightRaysSweep {
      0% { transform: rotate(10deg) translate3d(0, 0, 0); }
      50% { transform: rotate(18deg) translate3d(16vmax, 5vmax, 0); }
      100% { transform: rotate(8deg) translate3d(32vmax, 10vmax, 0); }
    }

    @keyframes typeCaretBlink {
      0%, 49% { border-right-color: rgba(255,255,255,.85); }
      50%, 100% { border-right-color: transparent; }
    }

    @keyframes beamSweep {
      0% {
        transform: translate3d(0, -2vh, 0) rotate(-18deg) scaleX(.9);
        opacity: 0;
      }
      10% {
        opacity: .32;
      }
      45% {
        transform: translate3d(-56vw, 28vh, 0) rotate(-18deg) scaleX(1);
        opacity: .5;
      }
      78% {
        opacity: .2;
      }
      100% {
        transform: translate3d(-122vw, 62vh, 0) rotate(-18deg) scaleX(1.06);
        opacity: 0;
      }
    }

    .fullscreen-btn {
      position: fixed;
      left: 16px;
      bottom: 16px;
      z-index: 30;
      border: 0;
      border-radius: 10px;
      background: rgba(0, 0, 0, 0.55);
      color: #fff;
      padding: 10px 14px;
      font-size: 13px;
      cursor: pointer;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.32);
      backdrop-filter: blur(3px);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 42px;
      height: 42px;
      padding: 0;
    }

    .fullscreen-btn:hover {
      background: rgba(0, 0, 0, 0.72);
    }

    .fullscreen-btn svg {
      width: 20px;
      height: 20px;
      fill: currentColor;
    }
  </style>
</head>
<body>
<?php
  $firstBgItem = (string) ($backgroundList[0] ?? '');
  $firstBgIsPreset = str_starts_with($firstBgItem, 'preset:');
  $firstPresetClass = $firstBgIsPreset ? ('bg-preset-' . substr($firstBgItem, 7)) : '';
  $firstBgStyle = (!$firstBgIsPreset && $firstBgItem !== '') ? "background-image:url('" . esc(base_url($firstBgItem), 'attr') . "');" : '';
  $effectClasses = trim(
    ($bgEffect === 'zoom' ? 'zoom ' : '')
    . ($bgEffect === 'pan' ? 'pan ' : '')
    . ($bgEffect === 'kenburns' ? 'kenburns' : '')
  );
?>
<div class="screen-wrap multi-transition-<?= esc($multiTransition) ?>">
  <div id="bgLayerA" class="bg-layer is-active <?= esc($effectClasses) ?> <?= esc($firstPresetClass) ?>" style="<?= $firstBgStyle ?>"></div>
  <div id="bgLayerB" class="bg-layer <?= esc($effectClasses) ?>"></div>
  <div class="overlay-layer"></div>
  <div class="spotlight-layer"></div>
  <div class="light-rays-layer"><div class="light-ray"></div><div class="light-ray ray-2"></div></div>
  <div class="aurora-wave-layer"></div>
  <div class="stage-lasers-layer"><div class="stage-laser l1"></div><div class="stage-laser l2"></div><div class="stage-laser l3"></div></div>
  <div class="cyber-grid-layer"><div class="cyber-grid-plane"></div></div>
  <div class="beam-overlay">
    <div class="beam"></div>
    <div class="beam beam-delayed"></div>
  </div>
  <canvas id="snowCanvas"></canvas>
  <div id="moleculeLayer" aria-hidden="true"><svg viewBox="0 0 1200 700" preserveAspectRatio="none"></svg></div>

  <div class="content-layer">
    <div class="logo-row">
      <div class="logo-cell left">
        <?php if ($showLogoLeft && $logoLeft !== ''): ?>
          <?php if (in_array($logoLeftEffect, ['spin_180', 'spin_1880'], true)): ?>
            <span class="logo-spin-wrap">
              <img src="<?= base_url('uploads/backdrop/' . $logoLeft) ?>" alt="Logo kiri" style="max-height: <?= $logoLeftHeight ?>px;">
              <img class="logo-spin-back" src="<?= base_url('uploads/backdrop/' . $logoLeft) ?>" alt="Logo kiri" style="max-height: <?= $logoLeftHeight ?>px;">
            </span>
          <?php else: ?>
            <img class="logo-effect-<?= esc($logoLeftEffect) ?>" src="<?= base_url('uploads/backdrop/' . $logoLeft) ?>" alt="Logo kiri" style="max-height: <?= $logoLeftHeight ?>px;">
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <div class="logo-cell center">
        <?php if ($showLogoCenter && $logoCenter !== ''): ?>
          <?php if (in_array($logoCenterEffect, ['spin_180', 'spin_1880'], true)): ?>
            <span class="logo-spin-wrap">
              <img src="<?= base_url('uploads/backdrop/' . $logoCenter) ?>" alt="Logo tengah" style="max-height: <?= $logoCenterHeight ?>px;">
              <img class="logo-spin-back" src="<?= base_url('uploads/backdrop/' . $logoCenter) ?>" alt="Logo tengah" style="max-height: <?= $logoCenterHeight ?>px;">
            </span>
          <?php else: ?>
            <img class="logo-effect-<?= esc($logoCenterEffect) ?>" src="<?= base_url('uploads/backdrop/' . $logoCenter) ?>" alt="Logo tengah" style="max-height: <?= $logoCenterHeight ?>px;">
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <div class="logo-cell right">
        <?php if ($showLogoRight && $logoRight !== ''): ?>
          <?php if (in_array($logoRightEffect, ['spin_180', 'spin_1880'], true)): ?>
            <span class="logo-spin-wrap">
              <img src="<?= base_url('uploads/backdrop/' . $logoRight) ?>" alt="Logo kanan" style="max-height: <?= $logoRightHeight ?>px;">
              <img class="logo-spin-back" src="<?= base_url('uploads/backdrop/' . $logoRight) ?>" alt="Logo kanan" style="max-height: <?= $logoRightHeight ?>px;">
            </span>
          <?php else: ?>
            <img class="logo-effect-<?= esc($logoRightEffect) ?>" src="<?= base_url('uploads/backdrop/' . $logoRight) ?>" alt="Logo kanan" style="max-height: <?= $logoRightHeight ?>px;">
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($showLogoBottom && $logoBottom !== ''): ?>
      <div class="logo-bottom">
        <?php if (in_array($logoBottomEffect, ['spin_180', 'spin_1880'], true)): ?>
          <span class="logo-spin-wrap">
            <img src="<?= base_url('uploads/backdrop/' . $logoBottom) ?>" alt="Logo bawah" style="max-height: <?= $logoBottomHeight ?>px;">
            <img class="logo-spin-back" src="<?= base_url('uploads/backdrop/' . $logoBottom) ?>" alt="Logo bawah" style="max-height: <?= $logoBottomHeight ?>px;">
          </span>
        <?php else: ?>
          <img class="logo-effect-<?= esc($logoBottomEffect) ?>" src="<?= base_url('uploads/backdrop/' . $logoBottom) ?>" alt="Logo bawah" style="max-height: <?= $logoBottomHeight ?>px;">
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php for ($i = 1; $i <= 6; $i++): ?>
      <?php
        $bold   = !empty($setting['bold' . $i]) ? 'bold' : 'normal';
        $italic = !empty($setting['italic' . $i]) ? 'italic' : 'normal';
        $font   = $setting['font' . $i] ?? 'Poppins';
        $size   = $setting['size' . $i] ?? 32;
        $text   = trim((string) ($setting['line' . $i] ?? ''));
        $marginRaw = (string) ($setting['margin' . $i] ?? '10');
        $marginPx = (int) preg_replace('/[^-\d]/', '', $marginRaw);
        $marginPx = max(-200, min(800, $marginPx));
        $lineHeight = $setting['line_height' . $i] ?? '1.2';
        $lineEffect = (string) ($setting['text_effect' . $i] ?? ($setting['text_effect'] ?? 'shadow'));
        $lineIntensity = max(0, min(100, (int) ($setting['text_intensity' . $i] ?? ($setting['text_shadow_intensity'] ?? 35))));
        $lineColor = (string) ($setting['color' . $i] ?? '#ffffff');
        $outlineColor = (string) ($setting['outline_color' . $i] ?? '#000000');
        $outlineSize = max(0, min(20, (int) ($setting['outline_size' . $i] ?? 1)));
        $outlineShadows = [];
        if ($outlineSize > 0) {
            for ($ox = -$outlineSize; $ox <= $outlineSize; $ox++) {
                for ($oy = -$outlineSize; $oy <= $outlineSize; $oy++) {
                    if ($ox === 0 && $oy === 0) {
                        continue;
                    }
                    $outlineShadows[] = $ox . 'px ' . $oy . 'px 0 ' . $outlineColor;
                }
            }
        }
        $outlineCss = $outlineShadows === [] ? '' : 'text-shadow:' . implode(',', $outlineShadows) . ';';
        $lineEffectCss = '';
        $lineEffectClass = '';
        if ($lineEffect === 'glow') {
            $lineEffectCss = 'filter: drop-shadow(0 0 ' . max(6, (int) ($lineIntensity / 2)) . 'px rgba(255,255,255,' . min(0.95, $lineIntensity / 100) . '));';
        } elseif ($lineEffect === 'outline') {
            $lineEffectCss = '';
        } elseif ($lineEffect === 'neon') {
            $lineEffectCss = 'filter: drop-shadow(0 0 4px rgba(255,255,255,.9)) drop-shadow(0 0 ' . max(10, (int) ($lineIntensity / 1.8)) . 'px rgba(0,220,255,.9)) drop-shadow(0 0 ' . max(16, (int) ($lineIntensity / 1.2)) . 'px rgba(0,130,255,.8));';
        } elseif ($lineEffect === 'lift') {
            $lineEffectCss = 'filter: drop-shadow(0 1px 0 rgba(255,255,255,.25)) drop-shadow(0 6px ' . max(8, (int) ($lineIntensity / 2)) . 'px rgba(0,0,0,.45));';
        } elseif ($lineEffect === 'soft') {
            $lineEffectCss = 'filter: drop-shadow(0 1px ' . max(4, (int) ($lineIntensity / 3)) . 'px rgba(0,0,0,.35));';
        } elseif ($lineEffect === 'shadow') {
            $lineEffectCss = 'filter: drop-shadow(0 2px ' . max(5, (int) ($lineIntensity / 2)) . 'px rgba(0,0,0,' . min(0.9, $lineIntensity / 100) . '));';
        } elseif ($lineEffect === 'electric') {
            $lineEffectClass = ' textfx-electric';
        } elseif ($lineEffect === 'wave') {
            $lineEffectClass = ' textfx-wave';
        } elseif ($lineEffect === 'stagger') {
            $lineEffectClass = ' textfx-stagger';
        } elseif ($lineEffect === 'typewriter') {
            $lineEffectClass = ' textfx-typewriter';
        }
      ?>

      <?php if ($text !== ''): ?>
        <div class="baris<?= $i === 6 ? ' baris-tanggal' : '' ?><?= $lineEffectClass ?>"
             data-line="<?= $i ?>"
             style="
               margin-top: <?= $marginPx ?>px;
               font-family: '<?= esc($font) ?>';
               font-size: <?= (int) $size ?>px;
               font-weight: <?= esc($bold) ?>;
               font-style: <?= esc($italic) ?>;
               color: <?= esc($lineColor) ?>;
               line-height: <?= esc($lineHeight) ?>;
               --ti: <?= (int) $lineIntensity ?>;
               --line-index: <?= (int) $i ?>;
               <?= $outlineCss ?>
               <?= $lineEffectCss ?>
             ">
          <?= esc($text) ?>
        </div>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
</div>
<button type="button" id="fullscreenBtn" class="fullscreen-btn" aria-label="Fullscreen" title="Fullscreen"></button>

<script>
(function () {
  const typedLines = Array.from(document.querySelectorAll('.textfx-typewriter'));
  if (!typedLines.length) return;

  typedLines.forEach((el, idx) => {
    const fullText = (el.textContent || '').trim();
    if (!fullText) return;

    el.textContent = '';
    const initialDelay = 260 + (idx * 220);
    const typingSpeed = Math.max(18, Math.min(70, Math.floor(1300 / Math.max(1, fullText.length))));

    window.setTimeout(() => {
      let cursor = 0;
      const timer = window.setInterval(() => {
        cursor += 1;
        el.textContent = fullText.slice(0, cursor);
        if (cursor >= fullText.length) {
          window.clearInterval(timer);
        }
      }, typingSpeed);
    }, initialDelay);
  });
})();

(function () {
  const backgrounds = <?= json_encode(array_values($backgroundUrls), JSON_UNESCAPED_SLASHES) ?>;
  const enabled = <?= $multiBackgroundEnabled ? 'true' : 'false' ?>;
  const intervalSeconds = <?= (int) $multiBackgroundInterval ?>;
  if (!enabled || backgrounds.length < 2) return;

  const layerA = document.getElementById('bgLayerA');
  const layerB = document.getElementById('bgLayerB');
  const root = document.querySelector('.screen-wrap');
  if (!layerA || !layerB) return;

  let activeLayer = layerA;
  let nextLayer = layerB;
  let currentIndex = 0;
  const isSlideRoll = !!(root && root.classList.contains('multi-transition-slide_roll'));
  const transitionDurationMs = isSlideRoll ? 1100 : 900;

  function setLayerBackground(layer, val) {
    layer.className = layer.className.replace(/\bbg-preset-[^\s]+/g, '').trim();
    if (typeof val === 'string' && val.startsWith('preset:')) {
      layer.style.backgroundImage = '';
      layer.classList.add('bg-preset-' + val.slice(7));
    } else {
      layer.style.backgroundImage = val ? `url('${val}')` : '';
    }
  }

  function switchBackground() {
    currentIndex = (currentIndex + 1) % backgrounds.length;
    setLayerBackground(nextLayer, backgrounds[currentIndex]);

    nextLayer.classList.remove('is-active', 'is-entering', 'is-leaving');
    nextLayer.classList.add('is-enter-pre');
    activeLayer.classList.remove('is-enter-pre', 'is-entering');
    activeLayer.classList.add('is-active');

    requestAnimationFrame(() => {
      nextLayer.classList.remove('is-enter-pre');
      nextLayer.classList.add('is-entering');
      activeLayer.classList.add('is-leaving');
    });

    window.setTimeout(() => {
      activeLayer.classList.remove('is-active', 'is-leaving');
      nextLayer.classList.remove('is-entering');
      nextLayer.classList.add('is-active');

      const temp = activeLayer;
      activeLayer = nextLayer;
      nextLayer = temp;
    }, transitionDurationMs);
  }

  window.setInterval(switchBackground, Math.max(3, intervalSeconds) * 1000);
})();

(function () {
  const canvas = document.getElementById('snowCanvas');
  if (!canvas || canvas.style.display === 'none') return;
  const effect = '<?= esc($bgEffect) ?>';
  const canvasEffects = ['snow', 'rain', 'sparkle', 'dust', 'fireworks', 'confetti', 'bokeh_gold', 'embers', 'meteors'];
  if (!canvasEffects.includes(effect)) return;

  const ctx = canvas.getContext('2d');
  let width = window.innerWidth;
  let height = window.innerHeight;
  canvas.width = width;
  canvas.height = height;

  const confettiColors = ['#fbbf24', '#f87171', '#38bdf8', '#34d399', '#f472b6', '#ffffff'];
  const fireworkSparks = [];

  function spawnFirework() {
    const cx = Math.random() * width * 0.8 + width * 0.1;
    const cy = Math.random() * height * 0.45 + height * 0.12;
    const hue = Math.floor(Math.random() * 360);
    const pieces = 38;
    for (let i = 0; i < pieces; i++) {
      const ang = (Math.PI * 2 * i) / pieces + Math.random() * 0.15;
      const spd = Math.random() * 3.2 + 1.4;
      fireworkSparks.push({
        x: cx, y: cy,
        vx: Math.cos(ang) * spd,
        vy: Math.sin(ang) * spd,
        alpha: 1,
        decay: Math.random() * 0.015 + 0.012,
        color: `hsl(${hue}, 95%, 68%)`,
        size: Math.random() * 2.2 + 1.4
      });
    }
  }

  const particles = [];
  const count = effect === 'rain' ? 170
    : (effect === 'sparkle' ? 120
    : (effect === 'confetti' ? 90
    : (effect === 'bokeh_gold' ? 36
    : (effect === 'meteors' ? 14
    : (effect === 'embers' ? 85 : 100)))));

  for (let i = 0; i < count; i++) {
    particles.push({
      x: Math.random() * width,
      y: Math.random() * height,
      radius: effect === 'rain' ? Math.random() * 1.4 + 0.6
        : (effect === 'bokeh_gold' ? Math.random() * 26 + 10
        : (effect === 'meteors' ? Math.random() * 1.6 + 1
        : (Math.random() * 3 + 1))),
      speed: effect === 'rain' ? ((Math.random() * 4 + 4.5) * 0.75)
        : (effect === 'meteors' ? Math.random() * 6 + 7
        : (effect === 'embers' ? -(Math.random() * 1.2 + 0.5)
        : (effect === 'bokeh_gold' ? -(Math.random() * 0.45 + 0.15)
        : (Math.random() * 1.2 + 0.35)))),
      drift: effect === 'rain' ? (Math.random() * 0.4 - 0.2)
        : (effect === 'meteors' ? (Math.random() * 4 + 5)
        : (Math.random() * 0.9 - 0.45)),
      alpha: effect === 'bokeh_gold' ? (Math.random() * 0.22 + 0.06) : (Math.random() * 0.6 + 0.2),
      color: confettiColors[i % confettiColors.length],
      rot: Math.random() * Math.PI * 2,
      rotSpeed: (Math.random() - 0.5) * 0.08
    });
  }

  let fwTimer = 0;
  function draw() {
    ctx.clearRect(0, 0, width, height);

    if (effect === 'fireworks') {
      fwTimer++;
      if (fwTimer % 52 === 1) spawnFirework();
      for (let i = fireworkSparks.length - 1; i >= 0; i--) {
        const s = fireworkSparks[i];
        s.x += s.vx;
        s.y += s.vy;
        s.vy += 0.04;
        s.alpha -= s.decay;
        if (s.alpha <= 0) {
          fireworkSparks.splice(i, 1);
          continue;
        }
        ctx.globalAlpha = s.alpha;
        ctx.fillStyle = s.color;
        ctx.beginPath();
        ctx.arc(s.x, s.y, s.size, 0, Math.PI * 2);
        ctx.fill();
      }
      ctx.globalAlpha = 1;
      requestAnimationFrame(draw);
      return;
    }

    if (effect === 'rain') {
      for (const p of particles) {
        ctx.strokeStyle = 'rgba(175, 220, 255, .38)';
        ctx.lineWidth = p.radius;
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        ctx.lineTo(p.x + p.drift * 2.5, p.y + p.speed * 2.4);
        ctx.stroke();
      }
    } else if (effect === 'meteors') {
      for (const p of particles) {
        ctx.strokeStyle = `rgba(255, 255, 255, ${p.alpha})`;
        ctx.lineWidth = p.radius;
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        ctx.lineTo(p.x - p.drift * 6, p.y - p.speed * 6);
        ctx.stroke();
      }
    } else if (effect === 'confetti') {
      for (const p of particles) {
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rot);
        ctx.fillStyle = p.color;
        ctx.globalAlpha = Math.min(0.85, p.alpha + 0.25);
        ctx.fillRect(-p.radius * 1.2, -p.radius * 0.6, p.radius * 2.4, p.radius * 1.2);
        ctx.restore();
        p.rot += p.rotSpeed;
      }
    } else if (effect === 'bokeh_gold') {
      for (const p of particles) {
        const g = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.radius);
        g.addColorStop(0, `rgba(253, 224, 71, ${p.alpha})`);
        g.addColorStop(1, 'rgba(253, 224, 71, 0)');
        ctx.fillStyle = g;
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fill();
      }
    } else if (effect === 'embers') {
      for (const p of particles) {
        ctx.fillStyle = `rgba(251, 191, 36, ${p.alpha})`;
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius * 0.85, 0, Math.PI * 2);
        ctx.fill();
      }
    } else if (effect === 'sparkle') {
      for (const p of particles) {
        ctx.fillStyle = `rgba(255,255,255,${p.alpha})`;
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius * 0.7, 0, Math.PI * 2);
        ctx.fill();
      }
    } else {
      ctx.fillStyle = effect === 'dust' ? 'rgba(240,230,190,.22)' : 'rgba(255,255,255,.35)';
      ctx.beginPath();
      for (const p of particles) {
        ctx.moveTo(p.x, p.y);
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
      }
      ctx.fill();
    }

    for (const p of particles) {
      p.y += p.speed;
      p.x += p.drift;
      if (p.speed > 0 && p.y > height + 30) {
        p.y = -20;
        p.x = Math.random() * width;
      } else if (p.speed < 0 && p.y < -30) {
        p.y = height + 20;
        p.x = Math.random() * width;
      }
      if (p.x > width + 30 || p.x < -30) {
        p.x = p.speed > 0 && effect === 'meteors' ? Math.random() * width * 0.5 : Math.random() * width;
      }
    }

    requestAnimationFrame(draw);
  }

  window.addEventListener('resize', () => {
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = width;
    canvas.height = height;
  });

  draw();
})();

(function () {
  const layer = document.getElementById('moleculeLayer');
  if (!layer || layer.style.display === 'none') return;
  const svg = layer.querySelector('svg');
  if (!svg) return;
  const effect = '<?= esc($bgEffect) ?>';
  if (effect !== 'molecule') return;

  const NS = 'http://www.w3.org/2000/svg';
  const clusterCount = 7;
  const desktopNodes = 34;
  const mobileNodes = 24;
  const maxLinks = 78;
  const minGapDesktop = 36;
  const minGapMobile = 28;

  let width = window.innerWidth;
  let height = window.innerHeight;
  let clusters = [];
  let nodes = [];
  let links = [];
  let lineEls = [];
  let dotEls = [];
  let rafId = 0;

  function rand(min, max) {
    return Math.random() * (max - min) + min;
  }

  function setSize() {
    width = Math.max(window.innerWidth, 320);
    height = Math.max(window.innerHeight, 260);
    svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
  }

  function respawnCluster(c) {
    const margin = Math.max(100, Math.min(width, height) * 0.22);
    const roll = Math.random();
    if (roll < 0.34) {
      const fromLeft = Math.random() < 0.5;
      c.mode = 'h';
      c.x = fromLeft ? -margin : width + margin;
      c.y = rand(height * 0.14, height * 0.86);
      c.vx = fromLeft ? rand(0.1, 0.2) : rand(-0.2, -0.1);
      c.vy = rand(-0.04, 0.04);
    } else if (roll < 0.68) {
      const fromTop = Math.random() < 0.5;
      c.mode = 'v';
      c.x = rand(width * 0.14, width * 0.86);
      c.y = fromTop ? -margin : height + margin;
      c.vx = rand(-0.04, 0.04);
      c.vy = fromTop ? rand(0.09, 0.18) : rand(-0.18, -0.09);
    } else {
      const fromLeft = Math.random() < 0.5;
      const fromTop = Math.random() < 0.5;
      c.mode = 'd';
      c.x = fromLeft ? -margin : width + margin;
      c.y = fromTop ? -margin : height + margin;
      c.vx = fromLeft ? rand(0.09, 0.16) : rand(-0.16, -0.09);
      c.vy = fromTop ? rand(0.07, 0.14) : rand(-0.14, -0.07);
    }
    c.phase = rand(0, Math.PI * 2);
    c.wobble = rand(0.01, 0.024);
  }

  function initClusters() {
    clusters = [];
    for (let i = 0; i < clusterCount; i++) {
      const c = { x: 0, y: 0, vx: 0, vy: 0, phase: 0, wobble: 0.02, mode: 'h' };
      respawnCluster(c);
      clusters.push(c);
    }
  }

  function initNodes() {
    const count = window.innerWidth < 768 ? mobileNodes : desktopNodes;
    const minGap = window.innerWidth < 768 ? minGapMobile : minGapDesktop;
    const minGapSq = minGap * minGap;
    nodes = [];

    for (let i = 0; i < count; i++) {
      const clusterId = i % clusters.length;
      const c = clusters[clusterId];
      const orbit = Math.random() < 0.38;
      const orbitRadius = rand(window.innerWidth < 768 ? 24 : 34, window.innerWidth < 768 ? 70 : 112);
      const orbitSpeed = rand(0.006, 0.016) * (Math.random() < 0.5 ? -1 : 1);
      const jitter = orbit ? orbitRadius : rand(window.innerWidth < 768 ? 44 : 62, window.innerWidth < 768 ? 116 : 170);
      let theta = rand(0, Math.PI * 2);
      let px = c.x + Math.cos(theta) * jitter;
      let py = c.y + Math.sin(theta) * jitter;

      for (let tries = 0; tries < 24; tries++) {
        let tooClose = false;
        for (let n = 0; n < nodes.length; n++) {
          const dx = nodes[n].x - px;
          const dy = nodes[n].y - py;
          if ((dx * dx) + (dy * dy) < minGapSq) {
            tooClose = true;
            break;
          }
        }
        if (!tooClose) break;
        theta = rand(0, Math.PI * 2);
        const spread = jitter + rand(minGap * 0.3, minGap * 1.2);
        px = c.x + Math.cos(theta) * spread;
        py = c.y + Math.sin(theta) * spread;
      }

      nodes.push({
        x: px,
        y: py,
        vx: rand(-0.48, 0.48),
        vy: rand(-0.4, 0.4),
        clusterId,
        orbit,
        orbitRadius,
        orbitAngle: rand(0, Math.PI * 2),
        orbitSpeed,
        pulsePhase: rand(0, Math.PI * 2),
        pulseSpeed: rand(0.04, 0.1),
        radius: rand(1.8, 3.4)
      });
    }
  }

  function rebuildSvg() {
    while (svg.firstChild) svg.removeChild(svg.firstChild);
    lineEls = [];
    dotEls = [];
    for (let i = 0; i < maxLinks; i++) {
      const ln = document.createElementNS(NS, 'line');
      ln.setAttribute('class', 'molecule-line');
      ln.setAttribute('stroke-width', '1.2');
      ln.style.opacity = '0';
      svg.appendChild(ln);
      lineEls.push(ln);
    }
    for (let i = 0; i < nodes.length; i++) {
      const dot = document.createElementNS(NS, 'circle');
      dot.setAttribute('class', 'molecule-dot');
      svg.appendChild(dot);
      dotEls.push(dot);
    }
  }

  function stepClusters(t) {
    clusters.forEach((c, i) => {
      const wobbleX = Math.sin((t * 0.0005) + c.phase + i) * (c.mode === 'v' ? 0.11 : 0.18);
      const wobbleY = Math.cos((t * 0.00045) + c.phase + i * 1.2) * (c.mode === 'h' ? 0.09 : 0.15);
      c.vx += wobbleX * c.wobble;
      c.vy += wobbleY * c.wobble;
      c.vx *= 0.997;
      c.vy *= 0.997;
      c.x += c.vx;
      c.y += c.vy;

      const margin = Math.max(120, Math.min(width, height) * 0.24);
      if (c.x < -margin || c.x > width + margin || c.y < -margin || c.y > height + margin) {
        respawnCluster(c);
      }
    });
  }

  function stepNodes() {
    const minGap = window.innerWidth < 768 ? minGapMobile : minGapDesktop;
    const minGapSq = minGap * minGap;

    for (let i = 0; i < nodes.length; i++) {
      const n = nodes[i];
      const c = clusters[n.clusterId];

      if (n.orbit) {
        n.orbitAngle += n.orbitSpeed;
        const tx = c.x + Math.cos(n.orbitAngle) * n.orbitRadius;
        const ty = c.y + Math.sin(n.orbitAngle) * n.orbitRadius;
        n.vx += (tx - n.x) * 0.027;
        n.vy += (ty - n.y) * 0.027;
      } else {
        n.vx += (c.x - n.x) * 0.0042 + rand(-0.026, 0.026);
        n.vy += (c.y - n.y) * 0.0042 + rand(-0.022, 0.022);
      }

      for (let j = i + 1; j < nodes.length; j++) {
        const o = nodes[j];
        const dx = o.x - n.x;
        const dy = o.y - n.y;
        const d2 = (dx * dx) + (dy * dy);
        if (d2 > 0 && d2 < 2200) {
          const nearBoost = d2 < minGapSq ? 2.2 : 1;
          const push = (0.08 * nearBoost) / d2;
          n.vx -= dx * push;
          n.vy -= dy * push;
          o.vx += dx * push;
          o.vy += dy * push;
        }
      }

      n.vx *= 0.986;
      n.vy *= 0.986;
      n.x += n.vx;
      n.y += n.vy;
    }
  }

  function buildLinks() {
    const maxDist = window.innerWidth < 768 ? 132 : 182;
    const maxDistSq = maxDist * maxDist;
    const temp = [];
    for (let i = 0; i < nodes.length; i++) {
      const near = [];
      for (let j = 0; j < nodes.length; j++) {
        if (i === j) continue;
        const dx = nodes[j].x - nodes[i].x;
        const dy = nodes[j].y - nodes[i].y;
        const d2 = (dx * dx) + (dy * dy);
        if (d2 <= maxDistSq) near.push({ j, d2 });
      }
      near.sort((a, b) => a.d2 - b.d2);
      const take = nodes[i].orbit ? 3 : 2;
      for (let k = 0; k < Math.min(take, near.length); k++) {
        const m = near[k].j;
        if (i < m) temp.push({ a: i, b: m, d2: near[k].d2 });
      }
    }
    temp.sort((a, b) => a.d2 - b.d2);
    links = temp.slice(0, maxLinks);
  }

  function render(t) {
    stepClusters(t);
    stepNodes();
    buildLinks();

    for (let i = 0; i < lineEls.length; i++) {
      const ln = lineEls[i];
      const l = links[i];
      if (!l) {
        ln.style.opacity = '0';
        continue;
      }
      const a = nodes[l.a];
      const b = nodes[l.b];
      const dist = Math.sqrt(l.d2);
      const alpha = Math.max(0.08, 1 - (dist / (window.innerWidth < 768 ? 140 : 190)));
      ln.setAttribute('x1', a.x.toFixed(2));
      ln.setAttribute('y1', a.y.toFixed(2));
      ln.setAttribute('x2', b.x.toFixed(2));
      ln.setAttribute('y2', b.y.toFixed(2));
      ln.style.opacity = (alpha * 0.72).toFixed(3);
    }

    for (let i = 0; i < dotEls.length; i++) {
      const n = nodes[i];
      n.pulsePhase += n.pulseSpeed;
      const r = n.radius + Math.sin(n.pulsePhase) * 0.62;
      dotEls[i].setAttribute('cx', n.x.toFixed(2));
      dotEls[i].setAttribute('cy', n.y.toFixed(2));
      dotEls[i].setAttribute('r', Math.max(1.4, r).toFixed(2));
      dotEls[i].style.opacity = n.orbit ? '0.72' : '0.58';
    }

    rafId = window.requestAnimationFrame(render);
  }

  function build() {
    if (rafId) window.cancelAnimationFrame(rafId);
    setSize();
    initClusters();
    initNodes();
    rebuildSvg();
    rafId = window.requestAnimationFrame(render);
  }

  let timer = null;
  window.addEventListener('resize', function () {
    window.clearTimeout(timer);
    timer = window.setTimeout(build, 180);
  });

  build();
})();

(function () {
  const btn = document.getElementById('fullscreenBtn');
  if (!btn) return;

  const root = document.documentElement;
  const request = root.requestFullscreen || root.webkitRequestFullscreen || root.msRequestFullscreen;
  const exit = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;
  const getFullscreenElement = () =>
    document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement;

  if (!request || !exit) {
    btn.textContent = 'Fullscreen tidak didukung';
    btn.disabled = true;
    btn.style.opacity = '0.6';
    btn.style.cursor = 'not-allowed';
    return;
  }

  const syncLabel = () => {
    if (getFullscreenElement()) {
      btn.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 10h5V5h-2v3.59L13.41 5 12 6.41 15.59 10H14zm-4 0L6.41 6.41 10 2.83 8.59 1.41 5 5v5h5zM10 14H5v5l3.59-3.59L10 17.17 6.41 20.76 7.83 22.17 11.41 18.59 10 17.17V14zm4 0v2.17l-1.41 1.42 3.58 3.58 1.42-1.41-3.59-3.59L19 19v-5h-5z"/></svg>';
      btn.setAttribute('aria-label', 'Keluar Fullscreen');
      btn.setAttribute('title', 'Keluar Fullscreen');
      return;
    }

    btn.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 14H5v5h5v-2H7v-3zm0-4h2V7h3V5H5v5h2zm10 7h-3v2h5v-5h-2v3zm0-12h-3v2h3v3h2V5h-2z"/></svg>';
    btn.setAttribute('aria-label', 'Fullscreen');
    btn.setAttribute('title', 'Fullscreen');
  };

  btn.addEventListener('click', () => {
    if (getFullscreenElement()) {
      exit.call(document);
      return;
    }
    request.call(root);
  });

  document.addEventListener('fullscreenchange', syncLabel);
  document.addEventListener('webkitfullscreenchange', syncLabel);
  document.addEventListener('MSFullscreenChange', syncLabel);
  syncLabel();
})();
</script>
</body>
</html>
