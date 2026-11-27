<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<?php
  $fonts = [
    'Abril Fatface',
    'Aclonica',
    'Akaya Telivigala',
    'Aladin',
    'Alex Brush',
    'Anton',
    'Arial',
    'Audiowide',
    'Autour One',
    'Bagel Fat One',
    'Bebas Neue',
    'Bellota',
    'Berkshire Swash',
    'Bodoni Moda',
    'BPMFHunin',
    'Bruno Ace SC',
    'Bungee Shade',
    'Cairo',
    'Caveat',
    'Ceviche One',
    'Chango',
    'Cinzel',
    'Cinzel Decorative',
    'Concert One',
    'Cormorant Garamond',
    'Dancing Script',
    'Fascinate Inline',
    'Fondamento',
    'Gasoek One',
    'Great Vibes',
    'Gugi',
    'Happy Monkey',
    'IdiqLat',
    'Jua',
    'Kanit',
    'Lobster',
    'Merriweather',
    'Metamorphous',
    'Mitr',
    'Mogra',
    'Montserrat',
    'Montserrat Alternates',
    'Nunito',
    'Open Sans',
    'Orbitron',
    'Oswald',
    'Outfit',
    'Pacifico',
    'Passero One',
    'Permanent Marker',
    'Playfair Display',
    'Plus Jakarta Sans',
    'Poppins',
    'Raleway',
    'Recursive',
    'Righteous',
    'Roboto',
    'Rowdies',
    'Russo One',
    'Rye',
    'Sacramento',
    'Saira Stencil One',
    'Sansation',
    'Satisfy',
    'Secular One',
    'Sigmar',
    'Space Grotesk',
    'Syncopate',
    'Syne',
    'Tahoma',
    'Tajawal',
    'Train One',
    'Ubuntu',
    'Uncial Antiqua',
    'Vampiro One',
    'Viga',
    'Zen Loop',
    'Zhi Mang Xing',
  ];
  $templateOptions = !empty($templateFiles ?? [])
    ? $templateFiles
    : array_map(static fn($i) => ['slot' => $i, 'filename' => 'template_' . $i . '.png', 'exists' => false], range(1, 9));
  $canManageAdminTemplates = !empty($canManageAdminTemplates);
  $multiItems = [];
  if (!empty($setting['multi_background_items']) && is_string($setting['multi_background_items'])) {
    $decodedMultiItems = json_decode($setting['multi_background_items'], true);
    if (is_array($decodedMultiItems)) {
      $multiItems = $decodedMultiItems;
    }
  }
  $selectedTemplateSlot = 0;
  $currentTemplate = (string) ($setting['template'] ?? '');
  if ($currentTemplate !== '') {
    foreach ($templateOptions as $candidateTemplate) {
      $candidateSlot = (int) ($candidateTemplate['slot'] ?? 0);
      $candidateFilename = (string) ($candidateTemplate['filename'] ?? '');
      if ($candidateSlot > 0 && $candidateFilename === $currentTemplate) {
        $selectedTemplateSlot = $candidateSlot;
        break;
      }
    }
    if ($selectedTemplateSlot === 0 && preg_match('/^template_(\d+)(?:_\d+)?\.[a-z0-9]+$/i', $currentTemplate, $match) === 1) {
      $selectedTemplateSlot = (int) ($match[1] ?? 0);
    }
  }
?>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Aclonica&family=Akaya+Telivigala&family=Aladin&family=Alex+Brush&family=Anton&family=Audiowide&family=Autour+One&family=Bagel+Fat+One&family=Bebas+Neue&family=Bellota:wght@400;700&family=Berkshire+Swash&family=Bodoni+Moda:wght@400;700&family=Bruno+Ace+SC&family=Bungee+Shade&family=Cairo:wght@400;700&family=Caveat:wght@400;700&family=Ceviche+One&family=Chango&family=Cinzel:wght@400;700&family=Cinzel+Decorative:wght@400;700&family=Concert+One&family=Cormorant+Garamond:wght@400;700&family=Dancing+Script:wght@400;700&family=Fascinate+Inline&family=Fondamento:ital@0;1&family=Gasoek+One&family=Great+Vibes&family=Gugi&family=Happy+Monkey&family=Jua&family=Kanit:wght@400;700&family=Lobster&family=Merriweather:wght@400;700&family=Metamorphous&family=Mitr:wght@400;700&family=Mogra&family=Montserrat:wght@400;700&family=Montserrat+Alternates:wght@400;700&family=Nunito:wght@400;700&family=Open+Sans:wght@400;700&family=Orbitron:wght@400;700&family=Oswald:wght@400;700&family=Outfit:wght@400;700&family=Pacifico&family=Passero+One&family=Permanent+Marker&family=Playfair+Display:wght@400;700&family=Plus+Jakarta+Sans:wght@400;700&family=Poppins:wght@400;700&family=Raleway:wght@400;700&family=Recursive:wght@400;700&family=Righteous&family=Roboto:wght@400;700&family=Rowdies:wght@300;400;700&family=Russo+One&family=Rye&family=Sacramento&family=Saira+Stencil+One&family=Satisfy&family=Secular+One&family=Sigmar&family=Space+Grotesk:wght@400;700&family=Syncopate:wght@400;700&family=Syne:wght@400;700&family=Tajawal:wght@400;700&family=Train+One&family=Ubuntu:wght@400;700&family=Uncial+Antiqua&family=Vampiro+One&family=Viga&family=Zen+Loop:ital,wght@0,400;0,700;1,400&family=Zhi+Mang+Xing&display=swap">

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
  .preset-thumb { height: 74px; border-radius: .5rem; border: 1px solid rgba(0,0,0,.15); position: relative; overflow: hidden; }
  .preset-thumb-merah_putih_podium { background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 45%, #ef4444 75%, #fca5a5 100%); }
  .preset-thumb-aurora_borealis { background: linear-gradient(135deg, #042f2e 0%, #0f766e 40%, #2563eb 75%, #7c3aed 100%); }
  .preset-thumb-royal_navy_gold { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 58%, #b45309 88%, #fbbf24 100%); }
  .preset-thumb-deep_crimson_stage { background: radial-gradient(circle at 50% 25%, #dc2626 0%, #7f1d1d 55%, #1c0505 100%); }
  .preset-thumb-cyber_grid_3d { background: linear-gradient(180deg, #090d24 0%, #1e1b4b 55%, #06b6d4 100%); }
  .preset-thumb-nebula_mesh { background: radial-gradient(circle at 20% 30%, #ec4899, transparent 50%), radial-gradient(circle at 80% 70%, #6366f1, transparent 50%), #0f172a; }
  .preset-thumb-starfield_warp { background: radial-gradient(circle at center, #1e293b 0%, #020617 100%); }
  .preset-thumb-dark_slate_elegance { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%); }
</style>

<form action="<?= site_url('backdrop/save') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
    <div>
      <h5 class="mb-1 d-inline-flex align-items-center gap-2">
        <i class="bi bi-image"></i>
        <span>Backdrop</span>
      </h5>
      <small class="sm-head-sub d-block">Pengaturan tampilan backdrop untuk layar acara</small>
    </div>
    <div class="d-flex align-items-center gap-2 mt-1">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan
      </button>
      <button type="button" id="btnLivePreview" class="btn btn-light" title="Preview perubahan tanpa menyimpan">
        <i class="bi bi-display"></i> Preview
      </button>
    </div>
  </div>

  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-text" type="button" role="tab">Isi Teks</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-background" type="button" role="tab">Background</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-logo" type="button" role="tab">Logo</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-margin" type="button" role="tab">Margin</button>
    </li>
  </ul>

  <div class="tab-content border rounded p-3 bg-light">
    <div class="tab-pane fade show active" id="tab-text" role="tabpanel">
      <div class="card mb-3 border-warning-subtle bg-white">
        <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div class="small fw-semibold text-muted">
            <i class="bi bi-stars text-warning me-1"></i> Preset Tema Acara (Sekali Klik):
          </div>
          <div class="d-flex flex-wrap gap-1">
            <button type="button" class="btn btn-sm btn-outline-danger btn-event-preset" data-preset="pleno">Rapat Pleno Resmi</button>
            <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-event-preset" data-preset="gala">Gala / Pelantikan Emas</button>
            <button type="button" class="btn btn-sm btn-outline-info text-dark btn-event-preset" data-preset="cyber">Teknologi &amp; Data</button>
            <button type="button" class="btn btn-sm btn-outline-dark btn-event-preset" data-preset="minimal">Minimalis Malam</button>
          </div>
        </div>
      </div>

      <div class="card mb-3 border-dark-subtle">
        <div id="inlinePreviewScreen" class="card-body text-center bg-dark text-white rounded position-relative overflow-hidden" style="background-size:cover;background-position:center;">
          <div id="inlinePreviewOverlay" style="position:absolute;inset:0;pointer-events:none;z-index:0;"></div>
          <div class="position-relative" style="z-index:1;">
          <div class="small text-uppercase text-white-50 mb-2">Preview Screen</div>
          <?php for ($i = 1; $i <= 6; $i++): ?>
            <?php
              $lineValue = trim((string) ($setting['line' . $i] ?? ''));
              $lineValue = $lineValue !== '' ? $lineValue : ($i === 1 ? 'Bismillah Event 2026' : '');
              $lineFont = (string) ($setting['font' . $i] ?? 'Poppins');
              $lineSize = (int) ($setting['size' . $i] ?? 32);
              $lineColor = (string) ($setting['color' . $i] ?? '#ffffff');
              $lineOutlineColor = (string) ($setting['outline_color' . $i] ?? '#000000');
              $lineOutlineSize = (int) ($setting['outline_size' . $i] ?? 1);
              $outlineShadow = [];
              for ($ox = -$lineOutlineSize; $ox <= $lineOutlineSize; $ox++) {
                for ($oy = -$lineOutlineSize; $oy <= $lineOutlineSize; $oy++) {
                  if ($ox === 0 && $oy === 0) {
                    continue;
                  }
                  $outlineShadow[] = $ox . 'px ' . $oy . 'px 0 ' . $lineOutlineColor;
                }
              }
            ?>
            <div class="preview-line"
                 data-line="<?= $i ?>"
                 style="font-family:'<?= esc($lineFont) ?>',sans-serif;font-size:<?= max(14, (int) round($lineSize * 0.38)) ?>px;font-weight:<?= !empty($setting['bold' . $i]) ? 700 : 400 ?>;font-style:<?= !empty($setting['italic' . $i]) ? 'italic' : 'normal' ?>;line-height:1.2;color:<?= esc($lineColor) ?>;text-shadow:<?= esc(implode(', ', $outlineShadow)) ?>;">
              <?= esc($lineValue) ?>
            </div>
          <?php endfor; ?>
          </div>
        </div>
      </div>

      <?php for ($i = 1; $i <= 6; $i++): ?>
        <?php
          $linePlaceholder = $i === 6 ? 'Tempat, Tanggal' : 'Isi teks baris ' . $i;
          $textEffectLine = $setting['text_effect' . $i] ?? ($setting['text_effect'] ?? 'shadow');
        ?>
        <div class="border rounded p-3 mb-3 bg-white">
          <div class="row g-2 align-items-end">
            <div class="col-md-4"><b><?= esc($linePlaceholder) ?></b>
              <input type="text" name="line<?= $i ?>" class="form-control line-input" data-line="<?= $i ?>"
                     value="<?= esc($setting['line' . $i] ?? '') ?>" placeholder="<?= esc($linePlaceholder) ?>">
            </div>
            <div class="col-md-2">
              <select name="font<?= $i ?>" class="form-select font-select" data-line="<?= $i ?>">
                <?php foreach ($fonts as $font): ?>
                  <option value="<?= $font ?>" <?= ($setting['font' . $i] ?? '') === $font ? 'selected' : '' ?>><?= $font ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-1">
              <input type="number" name="size<?= $i ?>" class="form-control font-size-input" data-line="<?= $i ?>" min="10" max="180"
                     value="<?= esc($setting['size' . $i] ?? 32) ?>">
            </div>
            <div class="col-md-1">
              <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input font-bold-input" data-line="<?= $i ?>" id="bold<?= $i ?>" name="bold<?= $i ?>" value="1" <?= !empty($setting['bold' . $i]) ? 'checked' : '' ?>>
                <label class="form-check-label" for="bold<?= $i ?>"><strong>B</strong></label>
              </div>
              <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input font-italic-input" data-line="<?= $i ?>" id="italic<?= $i ?>" name="italic<?= $i ?>" value="1" <?= !empty($setting['italic' . $i]) ? 'checked' : '' ?>>
                <label class="form-check-label" for="italic<?= $i ?>"><em>I</em></label>
              </div>
            </div>
            <div class="col-md-1">
              <div class="small text-muted mb-1">Fill</div>
              <input type="color" name="color<?= $i ?>" class="form-control form-control-color text-color-input" data-line="<?= $i ?>"
                     value="<?= esc($setting['color' . $i] ?? '#ffffff') ?>">
            </div>
            <div class="col-md-2">
              <div class="small text-muted mb-1">Outline</div>
              <div class="d-flex gap-1">
                <input type="color" name="outline_color<?= $i ?>" class="form-control form-control-color outline-color-input" data-line="<?= $i ?>"
                       value="<?= esc($setting['outline_color' . $i] ?? '#000000') ?>">
                <input type="number" min="0" max="20" name="outline_size<?= $i ?>" class="form-control outline-size-input" data-line="<?= $i ?>" style="max-width:72px"
                       value="<?= esc($setting['outline_size' . $i] ?? 1) ?>">
              </div>
            </div>
            <div class="col-md-1">
              <select name="text_effect<?= $i ?>" class="form-select form-select-sm text-effect-input" data-line="<?= $i ?>">
                <option value="none" <?= $textEffectLine === 'none' ? 'selected' : '' ?>>None</option>
                <option value="shadow" <?= $textEffectLine === 'shadow' ? 'selected' : '' ?>>Shadow</option>
                <option value="glow" <?= $textEffectLine === 'glow' ? 'selected' : '' ?>>Glow</option>
                <option value="outline" <?= $textEffectLine === 'outline' ? 'selected' : '' ?>>Outline</option>
                <option value="neon" <?= $textEffectLine === 'neon' ? 'selected' : '' ?>>Neon</option>
                <option value="lift" <?= $textEffectLine === 'lift' ? 'selected' : '' ?>>Lift</option>
                <option value="soft" <?= $textEffectLine === 'soft' ? 'selected' : '' ?>>Soft</option>
                <option value="electric" <?= $textEffectLine === 'electric' ? 'selected' : '' ?>>Electric Flow</option>
                <option value="wave" <?= $textEffectLine === 'wave' ? 'selected' : '' ?>>Wave Text</option>
                <option value="stagger" <?= $textEffectLine === 'stagger' ? 'selected' : '' ?>>Stagger In</option>
                <option value="typewriter" <?= $textEffectLine === 'typewriter' ? 'selected' : '' ?>>Typewriter</option>
                <option value="gold_shimmer" <?= $textEffectLine === 'gold_shimmer' ? 'selected' : '' ?>>Gold Foil Shimmer</option>
                <option value="3d_extrude" <?= $textEffectLine === '3d_extrude' ? 'selected' : '' ?>>3D Extrude</option>
                <option value="gradient_flow" <?= $textEffectLine === 'gradient_flow' ? 'selected' : '' ?>>Gradient Flow</option>
                <option value="glitch" <?= $textEffectLine === 'glitch' ? 'selected' : '' ?>>Digital Broadcast</option>
                <option value="cinematic_zoom" <?= $textEffectLine === 'cinematic_zoom' ? 'selected' : '' ?>>Cinematic Reveal</option>
              </select>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>


    <div class="tab-pane fade" id="tab-background" role="tabpanel">
      <?php
        $bgEffect = $setting['background_effect'] ?? 'none';
        $multiTransition = $setting['multi_background_transition'] ?? 'page_flip';
      ?>
      <div class="row g-3">
        <div class="col-md-4 order-2 order-md-1">
          <div class="card mb-3 border-primary-subtle">
            <div class="card-body">
              <h6 class="mb-3">Panel Kontrol Background</h6>


              <label class="form-label">Efek Background</label>
              <select name="background_effect" class="form-select mb-2">
                <option value="none" <?= $bgEffect === 'none' ? 'selected' : '' ?>>Tanpa Efek</option>
                <option value="zoom" <?= $bgEffect === 'zoom' ? 'selected' : '' ?>>Slow Zoom</option>
                <option value="snow" <?= $bgEffect === 'snow' ? 'selected' : '' ?>>Snow Particles</option>
                <option value="rain" <?= $bgEffect === 'rain' ? 'selected' : '' ?>>Rain Particles</option>
                <option value="sparkle" <?= $bgEffect === 'sparkle' ? 'selected' : '' ?>>Sparkle Particles</option>
                <option value="dust" <?= $bgEffect === 'dust' ? 'selected' : '' ?>>Dust Floating</option>
                <option value="pan" <?= $bgEffect === 'pan' ? 'selected' : '' ?>>Horizontal Pan</option>
                <option value="molecule" <?= $bgEffect === 'molecule' ? 'selected' : '' ?>>Molecule Network</option>
                <option value="spotlight" <?= $bgEffect === 'spotlight' ? 'selected' : '' ?>>Soft Spotlight</option>
                <option value="light_rays" <?= $bgEffect === 'light_rays' ? 'selected' : '' ?>>Light Rays</option>
                <option value="kenburns" <?= $bgEffect === 'kenburns' ? 'selected' : '' ?>>Ken Burns Plus</option>
                <option value="fireworks" <?= $bgEffect === 'fireworks' ? 'selected' : '' ?>>Fireworks (Kembang Api)</option>
                <option value="confetti" <?= $bgEffect === 'confetti' ? 'selected' : '' ?>>Golden Confetti</option>
                <option value="stage_lasers" <?= $bgEffect === 'stage_lasers' ? 'selected' : '' ?>>Stage Laser Sweep</option>
                <option value="bokeh_gold" <?= $bgEffect === 'bokeh_gold' ? 'selected' : '' ?>>Golden Bokeh</option>
                <option value="aurora_wave" <?= $bgEffect === 'aurora_wave' ? 'selected' : '' ?>>Aurora Silk Wave</option>
                <option value="embers" <?= $bgEffect === 'embers' ? 'selected' : '' ?>>Floating Embers</option>
                <option value="meteors" <?= $bgEffect === 'meteors' ? 'selected' : '' ?>>Meteor Shower</option>
                <option value="cyber_grid" <?= $bgEffect === 'cyber_grid' ? 'selected' : '' ?>>3D Cyber Horizon</option>
              </select>

              <div class="row g-2 mb-2">
                <div class="col-6">
                  <label class="form-label">Overlay Color</label>
                  <input type="color" name="background_overlay_color" class="form-control form-control-color"
                         value="<?= esc($setting['background_overlay_color'] ?? '#000000') ?>">
                </div>
                <div class="col-6">
                  <label class="form-label">Overlay (%)</label>
                  <input type="number" min="0" max="100" name="background_overlay_opacity" class="form-control"
                         value="<?= esc($setting['background_overlay_opacity'] ?? '0') ?>">
                </div>
                <div class="col-4">
                  <label class="form-label">Blur(px)</label>
                  <input type="number" min="0" max="20" name="background_blur" class="form-control"
                         value="<?= esc($setting['background_blur'] ?? '0') ?>">
                </div>
                <div class="col-4">
                  <label class="form-label">Bright(%)</label>
                  <input type="number" min="50" max="200" name="background_brightness" class="form-control"
                         value="<?= esc($setting['background_brightness'] ?? '100') ?>">
                </div>
                <div class="col-4">
                  <label class="form-label">Contrast(%)</label>
                  <input type="number" min="50" max="200" name="background_contrast" class="form-control"
                         value="<?= esc($setting['background_contrast'] ?? '100') ?>">
                </div>
              </div>

              <hr class="my-3">

              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="multi_background_enabled" value="1" id="multiBackgroundEnabled" <?= !empty($setting['multi_background_enabled']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="multiBackgroundEnabled">Aktifkan Multi Background Slideshow</label>
              </div>
              <div class="row g-2 mb-2">
                <div class="col-6">
                  <label class="form-label">Interval (detik)</label>
                  <input type="number" min="3" max="120" name="multi_background_interval" class="form-control"
                         value="<?= esc($setting['multi_background_interval'] ?? 10) ?>">
                </div>
                <div class="col-6">
                  <label class="form-label">Transisi</label>
                  <select name="multi_background_transition" class="form-select">
                    <option value="page_flip" <?= $multiTransition === 'page_flip' ? 'selected' : '' ?>>Page Flip</option>
                    <option value="crossfade" <?= $multiTransition === 'crossfade' ? 'selected' : '' ?>>Crossfade</option>
                    <option value="slide_left" <?= $multiTransition === 'slide_left' ? 'selected' : '' ?>>Slide Left</option>
                    <option value="slide_roll" <?= $multiTransition === 'slide_roll' ? 'selected' : '' ?>>Slide Roll Film</option>
                    <option value="zoom_fade" <?= $multiTransition === 'zoom_fade' ? 'selected' : '' ?>>Zoom Fade</option>
                    <option value="cube_3d" <?= $multiTransition === 'cube_3d' ? 'selected' : '' ?>>3D Cube Rotate</option>
                    <option value="curtain_split" <?= $multiTransition === 'curtain_split' ? 'selected' : '' ?>>Tirai Panggung</option>
                    <option value="iris_circle" <?= $multiTransition === 'iris_circle' ? 'selected' : '' ?>>Iris Lingkaran</option>
                  </select>
                </div>
              </div>

              <label class="form-label d-block">Sumber Slideshow</label>
              <small class="text-muted d-block mt-2">Centang minimal 2 background agar slideshow berjalan.</small>
            </div>
          </div>
        </div>

        <div class="col-md-8 order-1 order-md-2">
          <!-- Built-in Animated Backgrounds -->
          <div class="card border-success-subtle mb-3">
            <div class="card-body">
              <label class="form-label fw-semibold">Background Animasi Bawaan (Siap Pakai Tanpa Upload)</label>
              <small class="text-muted d-block mb-3">Pilih langsung tema latar animasi modern atau gabungkan ke dalam slideshow.</small>
              <div class="row g-2">
                <?php foreach (($builtinPresets ?? []) as $pKey => $pMeta): ?>
                  <?php
                    $presetVal = 'preset:' . $pKey;
                    $isPresetSelected = ($currentTemplate === $presetVal);
                    $isPresetMulti = in_array($presetVal, $multiItems, true);
                  ?>
                  <div class="col-6 col-md-3 text-center">
                    <label class="d-block border rounded p-2 h-100 bg-white" style="cursor:pointer;">
                      <input type="radio" name="template" value="<?= esc($presetVal) ?>" <?= $isPresetSelected ? 'checked' : '' ?>>
                      <div class="preset-thumb preset-thumb-<?= esc($pKey) ?> mt-1 mb-1"></div>
                      <div class="fw-semibold" style="font-size:.76rem;line-height:1.2;"><?= esc($pMeta['label']) ?></div>
                      <div class="text-muted" style="font-size:.68rem;line-height:1.2;"><?= esc($pMeta['desc']) ?></div>
                    </label>
                    <div class="form-check mt-1 text-start">
                      <input class="form-check-input" type="checkbox" name="multi_background_items[]" value="<?= esc($presetVal) ?>" id="multiPreset_<?= esc($pKey) ?>" <?= $isPresetMulti ? 'checked' : '' ?>>
                      <label class="form-check-label small" for="multiPreset_<?= esc($pKey) ?>">Slideshow</label>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="card border-secondary-subtle">
            <div class="card-body">
              <label class="form-label">Pilih Background Template (9 Slot)</label>
              <small class="text-muted d-block mb-3">Template 7-9 hanya admin yg bisa ganti. Maksimal ukuran 5 MB.</small>
              <div class="row">
                <?php foreach ($templateOptions as $template): ?>
                  <?php
                    $slot = (int) ($template['slot'] ?? 0);
                    $filename = (string) ($template['filename'] ?? '');
                    $exists = !empty($template['exists']);
                    $isAdminOnlySlot = $slot >= 7;
                    $canUploadThisSlot = !$isAdminOnlySlot || $canManageAdminTemplates;
                  ?>
                  <div class="col-md-4 col-6 mb-3 text-center">
                    <label class="d-block">
                      <input type="radio" name="template" value="slot:<?= $slot ?>" <?= $selectedTemplateSlot === $slot ? 'checked' : '' ?>>
                      <?php if ($exists): ?>
                        <?php $ver = @filemtime(FCPATH . 'uploads/backdrop/' . $filename) ?: time(); ?>
                        <img src="<?= base_url('uploads/backdrop/' . $filename) ?>?v=<?= $ver ?>" class="img-thumbnail mt-1" alt="<?= esc($filename) ?>">
                      <?php else: ?>
                        <div class="img-thumbnail mt-1 d-flex align-items-center justify-content-center text-muted" style="height:110px;">
                          Template <?= $slot ?> belum ada
                        </div>
                      <?php endif; ?>
                    </label>
                    <?php if ($exists): ?>
                      <?php $multiChecked = in_array($filename, $multiItems, true); ?>
                      <div class="form-check mt-2 text-start">
                        <input class="form-check-input" type="checkbox" name="multi_background_items[]" value="slot:<?= $slot ?>" id="multiSlot<?= $slot ?>" <?= $multiChecked ? 'checked' : '' ?>>
                        <label class="form-check-label" for="multiSlot<?= $slot ?>">Masukkan ke slideshow</label>
                      </div>
                    <?php endif; ?>
                    <?php if ($isAdminOnlySlot): ?>
                      <div class="mt-2">
                        <span class="badge bg-warning text-dark">Admin Only</span>
                      </div>
                    <?php endif; ?>
                    <input type="file"
                           name="template_upload_<?= $slot ?>"
                           class="form-control form-control-sm mt-2"
                           accept=".jpg,.jpeg,.png,.webp"
                           <?= $canUploadThisSlot ? '' : 'disabled' ?>>
                    <?php if (!$canUploadThisSlot): ?>
                      <small class="text-muted d-block mt-1">Slot ini hanya bisa diganti oleh admin.</small>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane fade" id="tab-logo" role="tabpanel">
      <div class="row g-3">
        <div class="col-12">
          <div class="border rounded bg-white p-3">
            <h6 class="mb-2">Galeri Logo</h6>
            <small class="text-muted d-block mb-2">Upload dan hapus logo realtime, tanpa klik tombol Simpan.</small>
            <div id="logoDropzone" class="dropzone border rounded p-3 bg-light mb-3">
              <div class="dz-message mb-0">Tarik file ke sini atau klik untuk upload logo</div>
            </div>
            <div class="row g-2" id="logoGalleryGrid">
              <?php if (!empty($logoOptions ?? [])): ?>
                <?php foreach (($logoOptions ?? []) as $opt): ?>
                  <div class="col-xl-2 col-lg-3 col-md-4 col-6 logo-gallery-item" data-filename="<?= esc($opt) ?>">
                    <div class="border rounded p-2 h-100">
                      <img src="<?= base_url('uploads/backdrop/' . $opt) ?>" class="img-thumbnail w-100" style="height:95px;object-fit:contain;" alt="<?= esc($opt) ?>">
                      <div class="small text-truncate mt-1" title="<?= esc($opt) ?>"><?= esc($opt) ?></div>
                      <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-delete-logo" data-filename="<?= esc($opt) ?>">Hapus</button>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            <div class="text-muted small mt-2 <?= !empty($logoOptions ?? []) ? 'd-none' : '' ?>" id="logoGalleryEmpty">Belum ada logo di galeri.</div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="border rounded bg-white p-3 h-100">
            <h6 class="mb-2">Logo Kiri</h6>
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="show_logo_left" value="1" id="showLogoLeft" <?= !empty($setting['show_logo_left']) ? 'checked' : '' ?>>
              <label class="form-check-label" for="showLogoLeft">Tampilkan logo kiri</label>
            </div>
            <select name="logo_left_select" class="form-select">
              <option value="">-- Pilih dari galeri --</option>
              <?php foreach (($logoOptions ?? []) as $opt): ?>
                <option value="<?= esc($opt) ?>" <?= (($setting['logo_left'] ?? '') === $opt) ? 'selected' : '' ?>><?= esc($opt) ?></option>
              <?php endforeach; ?>
            </select>
            <?php $logoLeftEffect = $setting['logo_left_effect'] ?? 'none'; ?>
            <select name="logo_left_effect" class="form-select mt-2">
              <option value="none" <?= $logoLeftEffect === 'none' ? 'selected' : '' ?>>Tanpa Efek</option>
              <option value="shadow" <?= $logoLeftEffect === 'shadow' ? 'selected' : '' ?>>Shadow</option>
              <option value="glow" <?= $logoLeftEffect === 'glow' ? 'selected' : '' ?>>Glow</option>
              <option value="float" <?= $logoLeftEffect === 'float' ? 'selected' : '' ?>>Floating</option>
              <option value="pulse" <?= $logoLeftEffect === 'pulse' ? 'selected' : '' ?>>Pulse</option>
              <option value="breathe" <?= $logoLeftEffect === 'breathe' ? 'selected' : '' ?>>Breathing</option>
              <option value="spin_180" <?= in_array($logoLeftEffect, ['spin_180', 'spin_1880'], true) ? 'selected' : '' ?>>Spin 180° Horizontal</option>
            </select>
            <label class="form-label mt-2">Tinggi Logo (px)</label>
            <input type="number" min="20" max="400" name="logo_left_height" class="form-control" value="<?= esc($setting['logo_left_height'] ?? 80) ?>">
            <div class="logo-preview-slot mt-2"></div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="border rounded bg-white p-3 h-100">
            <h6 class="mb-2">Logo Tengah</h6>
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="show_logo_center" value="1" id="showLogoCenter" <?= !empty($setting['show_logo_center']) ? 'checked' : '' ?>>
              <label class="form-check-label" for="showLogoCenter">Tampilkan logo tengah</label>
            </div>
            <select name="logo_center_select" class="form-select">
              <option value="">-- Pilih dari galeri --</option>
              <?php foreach (($logoOptions ?? []) as $opt): ?>
                <option value="<?= esc($opt) ?>" <?= (($setting['logo_center'] ?? '') === $opt) ? 'selected' : '' ?>><?= esc($opt) ?></option>
              <?php endforeach; ?>
            </select>
            <?php $logoCenterEffect = $setting['logo_center_effect'] ?? 'none'; ?>
            <select name="logo_center_effect" class="form-select mt-2">
              <option value="none" <?= $logoCenterEffect === 'none' ? 'selected' : '' ?>>Tanpa Efek</option>
              <option value="shadow" <?= $logoCenterEffect === 'shadow' ? 'selected' : '' ?>>Shadow</option>
              <option value="glow" <?= $logoCenterEffect === 'glow' ? 'selected' : '' ?>>Glow</option>
              <option value="float" <?= $logoCenterEffect === 'float' ? 'selected' : '' ?>>Floating</option>
              <option value="pulse" <?= $logoCenterEffect === 'pulse' ? 'selected' : '' ?>>Pulse</option>
              <option value="breathe" <?= $logoCenterEffect === 'breathe' ? 'selected' : '' ?>>Breathing</option>
              <option value="spin_180" <?= in_array($logoCenterEffect, ['spin_180', 'spin_1880'], true) ? 'selected' : '' ?>>Spin 180° Horizontal</option>
            </select>
            <label class="form-label mt-2">Tinggi Logo (px)</label>
            <input type="number" min="20" max="400" name="logo_center_height" class="form-control" value="<?= esc($setting['logo_center_height'] ?? 120) ?>">
            <div class="logo-preview-slot mt-2"></div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="border rounded bg-white p-3 h-100">
            <h6 class="mb-2">Logo Kanan</h6>
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="show_logo_right" value="1" id="showLogoRight" <?= !empty($setting['show_logo_right']) ? 'checked' : '' ?>>
              <label class="form-check-label" for="showLogoRight">Tampilkan logo kanan</label>
            </div>
            <select name="logo_right_select" class="form-select">
              <option value="">-- Pilih dari galeri --</option>
              <?php foreach (($logoOptions ?? []) as $opt): ?>
                <option value="<?= esc($opt) ?>" <?= (($setting['logo_right'] ?? '') === $opt) ? 'selected' : '' ?>><?= esc($opt) ?></option>
              <?php endforeach; ?>
            </select>
            <?php $logoRightEffect = $setting['logo_right_effect'] ?? 'none'; ?>
            <select name="logo_right_effect" class="form-select mt-2">
              <option value="none" <?= $logoRightEffect === 'none' ? 'selected' : '' ?>>Tanpa Efek</option>
              <option value="shadow" <?= $logoRightEffect === 'shadow' ? 'selected' : '' ?>>Shadow</option>
              <option value="glow" <?= $logoRightEffect === 'glow' ? 'selected' : '' ?>>Glow</option>
              <option value="float" <?= $logoRightEffect === 'float' ? 'selected' : '' ?>>Floating</option>
              <option value="pulse" <?= $logoRightEffect === 'pulse' ? 'selected' : '' ?>>Pulse</option>
              <option value="breathe" <?= $logoRightEffect === 'breathe' ? 'selected' : '' ?>>Breathing</option>
              <option value="spin_180" <?= in_array($logoRightEffect, ['spin_180', 'spin_1880'], true) ? 'selected' : '' ?>>Spin 180° Horizontal</option>
            </select>
            <label class="form-label mt-2">Tinggi Logo (px)</label>
            <input type="number" min="20" max="400" name="logo_right_height" class="form-control" value="<?= esc($setting['logo_right_height'] ?? 80) ?>">
            <div class="logo-preview-slot mt-2"></div>
          </div>
        </div>

        <div class="col-12">
          <div class="border rounded bg-white p-3">
            <h6 class="mb-2">Logo Bawah</h6>
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="show_logo_bottom" value="1" id="showLogoBottom" <?= !empty($setting['show_logo_bottom']) ? 'checked' : '' ?>>
              <label class="form-check-label" for="showLogoBottom">Tampilkan logo bawah</label>
            </div>
            <div class="row g-2">
              <div class="col-md-6">
                <select name="logo_bottom_select" class="form-select">
                  <option value="">-- Pilih dari galeri --</option>
                  <?php foreach (($logoOptions ?? []) as $opt): ?>
                    <option value="<?= esc($opt) ?>" <?= (($setting['logo_bottom'] ?? '') === $opt) ? 'selected' : '' ?>><?= esc($opt) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <?php $logoBottomEffect = $setting['logo_bottom_effect'] ?? 'none'; ?>
                <select name="logo_bottom_effect" class="form-select">
                  <option value="none" <?= $logoBottomEffect === 'none' ? 'selected' : '' ?>>Tanpa Efek</option>
                  <option value="shadow" <?= $logoBottomEffect === 'shadow' ? 'selected' : '' ?>>Shadow</option>
                  <option value="glow" <?= $logoBottomEffect === 'glow' ? 'selected' : '' ?>>Glow</option>
                  <option value="float" <?= $logoBottomEffect === 'float' ? 'selected' : '' ?>>Floating</option>
                  <option value="pulse" <?= $logoBottomEffect === 'pulse' ? 'selected' : '' ?>>Pulse</option>
                  <option value="breathe" <?= $logoBottomEffect === 'breathe' ? 'selected' : '' ?>>Breathing</option>
                  <option value="spin_180" <?= in_array($logoBottomEffect, ['spin_180', 'spin_1880'], true) ? 'selected' : '' ?>>Spin 180° Horizontal</option>
                </select>
              </div>
              <div class="col-md-2">
                <input type="number" min="20" max="400" name="logo_bottom_height" class="form-control" value="<?= esc($setting['logo_bottom_height'] ?? 70) ?>" placeholder="Tinggi px">
              </div>
            </div>
            <div class="logo-preview-slot mt-2"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="tab-margin" role="tabpanel">
      <small class="text-muted d-block mb-2">Margin digunakan untuk memberi jarak terhadap baris di atasnya.</small>
      <div class="card mb-3">
        <div class="card-body bg-dark text-white rounded">
          <div class="small text-uppercase text-secondary mb-2">Preview Margin</div>
          <?php for ($i = 1; $i <= 6; $i++): ?>
            <?php
              $marginRaw = (string) ($setting['margin' . $i] ?? '10');
              $marginPx = (int) preg_replace('/[^-\d]/', '', $marginRaw);
            ?>
            <div class="preview-line margin-preview-line"
                 data-line="<?= $i ?>"
                 style="margin-top:<?= $marginPx ?>px;font-family:'<?= esc($setting['font' . $i] ?? 'Poppins') ?>',sans-serif;font-size:<?= max(14, (int) round((int)($setting['size' . $i] ?? 32) * 0.35)) ?>px;color:<?= esc($setting['color' . $i] ?? '#ffffff') ?>;">
              <?= esc(trim((string) ($setting['line' . $i] ?? '')) ?: 'Baris ' . $i) ?>
            </div>
          <?php endfor; ?>
        </div>
      </div>
      <div class="row g-2">
        <?php for ($i = 1; $i <= 6; $i++): ?>
          <div class="col-md-2 col-6">
            <label class="form-label"><?= $i === 6 ? 'Margin Tanggal' : 'Margin Baris ' . $i ?></label>
            <input type="number" name="margin<?= $i ?>" class="form-control margin-input" data-line="<?= $i ?>" min="-200" max="800"
                   value="<?= esc($setting['margin' . $i] ?? '10') ?>" placeholder="10">
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>

</form>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  (function () {
    function buildOutlineShadow(size, color) {
      const s = Math.max(0, Math.min(20, Number(size || 0)));
      if (s <= 0) return 'none';
      const shadows = [];
      for (let x = -s; x <= s; x++) {
        for (let y = -s; y <= s; y++) {
          if (x === 0 && y === 0) continue;
          shadows.push(x + 'px ' + y + 'px 0 ' + color);
        }
      }
      return shadows.join(', ');
    }

    function updatePreview(line) {
      const lineInput = document.querySelector('.line-input[data-line="' + line + '"]');
      const fontSelect = document.querySelector('.font-select[data-line="' + line + '"]');
      const sizeInput = document.querySelector('.font-size-input[data-line="' + line + '"]');
      const boldInput = document.querySelector('.font-bold-input[data-line="' + line + '"]');
      const italicInput = document.querySelector('.font-italic-input[data-line="' + line + '"]');
      const colorInput = document.querySelector('.text-color-input[data-line="' + line + '"]');
      const outlineColorInput = document.querySelector('.outline-color-input[data-line="' + line + '"]');
      const outlineSizeInput = document.querySelector('.outline-size-input[data-line="' + line + '"]');
      const effectInput = document.querySelector('.text-effect-input[data-line="' + line + '"]');
      const marginInput = document.querySelector('.margin-input[data-line="' + line + '"]');
      const previews = document.querySelectorAll('.preview-line[data-line="' + line + '"]');
      if (!previews.length) return;

      const sample = (lineInput && lineInput.value.trim() !== '')
        ? lineInput.value
        : (line === 1 ? 'Bismillah Event 2026' : '');
      const baseSize = sizeInput ? Math.max(10, Number(sizeInput.value || 24)) : 24;
      const color = colorInput ? colorInput.value : '#ffffff';
      const outlineColor = outlineColorInput ? outlineColorInput.value : '#000000';
      const outlineSize = outlineSizeInput ? Math.max(0, Number(outlineSizeInput.value || 0)) : 0;
      const margin = marginInput ? marginInput.value : '10px';
      previews.forEach(function (preview) {
        preview.textContent = sample;
        preview.style.fontFamily = (fontSelect ? fontSelect.value : 'inherit') + ', sans-serif';
        preview.style.fontSize = Math.max(14, Math.round(baseSize * 0.38)) + 'px';
        preview.style.fontWeight = (boldInput && boldInput.checked) ? '700' : '400';
        preview.style.fontStyle = (italicInput && italicInput.checked) ? 'italic' : 'normal';
        preview.style.color = color;
        preview.style.webkitTextStroke = '0px transparent';
        preview.style.textShadow = buildOutlineShadow(outlineSize, outlineColor);
        preview.style.lineHeight = '1.2';
        preview.style.minHeight = '1.2em';
        if (preview.classList.contains('margin-preview-line')) {
          preview.style.marginTop = parseInt(margin || '10', 10) + 'px';
        }
      });
    }

    for (let i = 1; i <= 6; i++) {
      updatePreview(i);
    }

    document.querySelectorAll('.line-input, .font-select, .font-size-input, .font-bold-input, .font-italic-input, .text-color-input, .outline-color-input, .outline-size-input, .text-effect-input, .margin-input')
      .forEach(function (element) {
        const handler = function () {
          const line = element.dataset ? element.dataset.line : '';
          if (!line) return;
          updatePreview(line);
        };
        element.addEventListener('input', handler);
        element.addEventListener('change', handler);
      });

    function wireLogoSelect(selectName, previewAlt) {
      const select = document.querySelector('select[name="' + selectName + '"]');
      if (!select) return;
      const card = select.closest('.border.rounded');
      const wrapper = (card && card.querySelector('.logo-preview-slot')) ? card.querySelector('.logo-preview-slot') : select.parentElement;
      if (!wrapper) return;
      let preview = wrapper.querySelector('img.logo-select-preview');
      if (!preview) {
        preview = document.createElement('img');
        preview.className = 'img-thumbnail mt-2 logo-select-preview';
        preview.style.maxHeight = '80px';
        preview.style.width = 'auto';
        preview.style.height = 'auto';
        preview.alt = previewAlt;
        wrapper.appendChild(preview);
      }
      const update = function () {
        const val = (select.value || '').trim();
        if (!val) {
          preview.style.display = 'none';
          preview.removeAttribute('src');
          return;
        }
        preview.src = '<?= base_url('uploads/backdrop/') ?>' + encodeURIComponent(val);
        preview.style.display = 'block';
      };
      select.addEventListener('change', update);
      update();
    }

    wireLogoSelect('logo_left_select', 'Preview logo kiri');
    wireLogoSelect('logo_center_select', 'Preview logo tengah');
    wireLogoSelect('logo_right_select', 'Preview logo kanan');
    wireLogoSelect('logo_bottom_select', 'Preview logo bawah');

    const logoUploadUrl = '<?= site_url('backdrop/logo/upload-live') ?>';
    const logoDeleteUrl = '<?= site_url('backdrop/logo/delete-live') ?>';
    const logoBaseUrl = '<?= base_url('uploads/backdrop/') ?>';
    const galleryGrid = document.getElementById('logoGalleryGrid');
    const emptyGallery = document.getElementById('logoGalleryEmpty');
    const logoSelectNames = ['logo_left_select', 'logo_center_select', 'logo_right_select', 'logo_bottom_select'];

    function updateCsrfFields(csrfName, csrfHash) {
      if (!csrfName || !csrfHash) return;
      document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach(function (input) {
        input.name = csrfName;
        input.value = csrfHash;
      });
    }

    function getCsrfInput() {
      return document.querySelector('form[action$="backdrop/save"] input[type="hidden"][name^="csrf"]')
        || document.querySelector('input[type="hidden"][name^="csrf"]');
    }

    function toggleEmptyGallery() {
      if (!emptyGallery || !galleryGrid) return;
      const hasItem = galleryGrid.querySelector('.logo-gallery-item') !== null;
      emptyGallery.classList.toggle('d-none', hasItem);
    }

    function appendLogoOption(filename) {
      logoSelectNames.forEach(function (name) {
        const select = document.querySelector('select[name="' + name + '"]');
        if (!select) return;
        const exists = Array.from(select.options).some(function (opt) {
          return (opt.value || '') === filename;
        });
        if (exists) return;
        const option = document.createElement('option');
        option.value = filename;
        option.textContent = filename;
        select.appendChild(option);
      });
    }

    function removeLogoOption(filename) {
      logoSelectNames.forEach(function (name) {
        const select = document.querySelector('select[name="' + name + '"]');
        if (!select) return;
        Array.from(select.options).forEach(function (opt) {
          if ((opt.value || '') === filename) {
            opt.remove();
          }
        });
        if ((select.value || '') === filename) {
          select.value = '';
          select.dispatchEvent(new Event('change'));
        }
      });
    }

    function createLogoCard(filename, imageUrl) {
      const col = document.createElement('div');
      col.className = 'col-xl-2 col-lg-3 col-md-4 col-6 logo-gallery-item';
      col.dataset.filename = filename;
      col.innerHTML = '' +
        '<div class="border rounded p-2 h-100">' +
          '<img src="' + imageUrl + '" class="img-thumbnail w-100" style="height:95px;object-fit:contain;" alt="' + filename + '">' +
          '<div class="small text-truncate mt-1" title="' + filename + '">' + filename + '</div>' +
          '<div class="mt-2">' +
            '<button type="button" class="btn btn-sm btn-outline-danger w-100 btn-delete-logo" data-filename="' + filename + '">Hapus</button>' +
          '</div>' +
        '</div>';
      return col;
    }

    function findGalleryItemByFilename(filename) {
      if (!galleryGrid) return null;
      return Array.from(galleryGrid.querySelectorAll('.logo-gallery-item')).find(function (node) {
        return (node.dataset.filename || '') === filename;
      }) || null;
    }

    if (galleryGrid) {
      galleryGrid.addEventListener('click', function (event) {
        const button = event.target.closest('.btn-delete-logo');
        if (!button) return;
        const filename = (button.dataset.filename || '').trim();
        if (!filename) return;
        if (!window.confirm('Hapus logo "' + filename + '" dari galeri?')) return;

        const csrfInput = getCsrfInput();
        const formData = new FormData();
        formData.append('filename', filename);
        if (csrfInput) {
          formData.append(csrfInput.name, csrfInput.value);
        }

        button.disabled = true;
        fetch(logoDeleteUrl, {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
          .then(function (response) { return response.json(); })
          .then(function (res) {
            updateCsrfFields(res.csrf_name, res.csrf_hash);
            if (!res || res.success !== true) {
              throw new Error((res && res.message) ? res.message : 'Gagal menghapus logo.');
            }
            const item = findGalleryItemByFilename(filename);
            if (item) item.remove();
            removeLogoOption(filename);
            toggleEmptyGallery();
          })
          .catch(function (err) {
            alert(err && err.message ? err.message : 'Gagal menghapus logo.');
          })
          .finally(function () {
            button.disabled = false;
          });
      });
    }

    if (typeof Dropzone !== 'undefined' && document.getElementById('logoDropzone')) {
      Dropzone.autoDiscover = false;
      const dz = new Dropzone('#logoDropzone', {
        url: logoUploadUrl,
        paramName: 'file',
        maxFilesize: 5,
        acceptedFiles: '.png,.jpg,.jpeg,.webp,.svg,image/*',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        timeout: 180000,
        dictInvalidFileType: 'Format file tidak didukung.',
        init: function () {
          this.on('sending', function (_file, _xhr, formData) {
            const csrfInput = getCsrfInput();
            if (csrfInput) {
              formData.append(csrfInput.name, csrfInput.value);
            }
          });
          this.on('success', function (file, response) {
            updateCsrfFields(response && response.csrf_name, response && response.csrf_hash);
            if (!response || response.success !== true || !response.item || !response.item.name) {
              this.emit('error', file, (response && response.message) ? response.message : 'Upload gagal.');
              return;
            }
            const filename = response.item.name;
            const imageUrl = (response.item.url || (logoBaseUrl + encodeURIComponent(filename)));
            if (!findGalleryItemByFilename(filename)) {
              galleryGrid.prepend(createLogoCard(filename, imageUrl));
              appendLogoOption(filename);
              toggleEmptyGallery();
            }
          });
          this.on('error', function (_file, message, xhr) {
            if (xhr && xhr.responseText) {
              try {
                const payload = JSON.parse(xhr.responseText);
                updateCsrfFields(payload.csrf_name, payload.csrf_hash);
                if (payload && payload.message) {
                  alert(payload.message);
                  return;
                }
              } catch (e) {
                // ignore parse error
              }
            }
            const msg = typeof message === 'string' ? message : 'Upload logo gagal.';
            alert(msg);
          });
          this.on('complete', function (file) {
            this.removeFile(file);
          });
        }
      });
      void dz;
    }
    toggleEmptyGallery();
  })();

  // Preset Tema Acara (Sekali Klik)
  (function () {
    const presets = {
      pleno: {
        template: 'preset:merah_putih_podium',
        bgEffect: 'stage_lasers',
        font1: 'Cinzel', font2: 'Montserrat', font3: 'Poppins',
        color1: '#ffffff', color2: '#fde68a', color3: '#ffffff',
        fx1: '3d_extrude', fx2: 'gold_shimmer', fx3: 'shadow'
      },
      gala: {
        template: 'preset:royal_navy_gold',
        bgEffect: 'bokeh_gold',
        font1: 'Playfair Display', font2: 'Great Vibes', font3: 'Plus Jakarta Sans',
        color1: '#fef3c7', color2: '#fbbf24', color3: '#ffffff',
        fx1: 'gold_shimmer', fx2: 'glow', fx3: 'lift'
      },
      cyber: {
        template: 'preset:cyber_grid_3d',
        bgEffect: 'cyber_grid',
        font1: 'Orbitron', font2: 'Space Grotesk', font3: 'Outfit',
        color1: '#67e8f9', color2: '#ffffff', color3: '#a5f3fc',
        fx1: 'neon', fx2: 'gradient_flow', fx3: 'electric'
      },
      minimal: {
        template: 'preset:dark_slate_elegance',
        bgEffect: 'aurora_wave',
        font1: 'Syne', font2: 'Plus Jakarta Sans', font3: 'Poppins',
        color1: '#ffffff', color2: '#cbd5e1', color3: '#94a3b8',
        fx1: 'cinematic_zoom', fx2: 'soft', fx3: 'shadow'
      }
    };

    document.querySelectorAll('.btn-event-preset').forEach((btn) => {
      btn.addEventListener('click', () => {
        const p = presets[btn.dataset.preset];
        if (!p) return;

        const radio = document.querySelector(`input[name="template"][value="${p.template}"]`);
        if (radio) {
          radio.checked = true;
          radio.dispatchEvent(new Event('change'));
        }

        const bgSel = document.querySelector('select[name="background_effect"]');
        if (bgSel) bgSel.value = p.bgEffect;

        const setLine = (i, font, color, fx) => {
          const f = document.querySelector(`select[name="font${i}"]`);
          const c = document.querySelector(`input[name="color${i}"]`);
          const e = document.querySelector(`select[name="text_effect${i}"]`);
          if (f && font) { f.value = font; f.dispatchEvent(new Event('change')); }
          if (c && color) { c.value = color; c.dispatchEvent(new Event('input')); }
          if (e && fx) { e.value = fx; e.dispatchEvent(new Event('change')); }
        };
        setLine(1, p.font1, p.color1, p.fx1);
        setLine(2, p.font2, p.color2, p.fx2);
        setLine(3, p.font3, p.color3, p.fx3);
      });
    });
  })();

  // Live Preview tanpa menyimpan ke database
  (function () {
    const btnPreview = document.getElementById('btnLivePreview');
    const form = document.querySelector('form[action*="backdrop/save"]');
    if (!btnPreview || !form) return;

    function syncCsrfFromCookie() {
      const m = document.cookie.match(/(?:^|;\s*)csrf_cookie_name=([^;]+)/);
      if (!m) return;
      const token = decodeURIComponent(m[1]);
      document.querySelectorAll('input[type="hidden"][name="<?= csrf_token() ?>"]').forEach((inp) => {
        inp.value = token;
      });
    }

    form.addEventListener('submit', syncCsrfFromCookie);
    window.addEventListener('focus', syncCsrfFromCookie);

    btnPreview.addEventListener('click', () => {
      const origAction = form.getAttribute('action');
      const origTarget = form.getAttribute('target') || '';
      const fileInputs = Array.from(form.querySelectorAll('input[type="file"]:not(:disabled)'));

      fileInputs.forEach((inp) => { inp.disabled = true; });
      form.setAttribute('action', '<?= site_url('backdrop/preview') ?>');
      form.setAttribute('target', '_blank');
      form.submit();

      form.setAttribute('action', origAction);
      if (origTarget) {
        form.setAttribute('target', origTarget);
      } else {
        form.removeAttribute('target');
      }
      fileInputs.forEach((inp) => { inp.disabled = false; });
    });
  })();

  // Sinkronkan background & overlay ke kotak Preview Screen inline
  (function () {
    const box = document.getElementById('inlinePreviewScreen');
    const overlay = document.getElementById('inlinePreviewOverlay');
    if (!box) return;

    function syncInlineBg() {
      const checked = document.querySelector('input[name="template"]:checked');
      box.className = box.className.replace(/\bpreset-thumb-[^\s]+/g, '').trim();
      box.style.backgroundImage = '';

      if (checked) {
        const val = checked.value || '';
        if (val.startsWith('preset:')) {
          box.classList.add('preset-thumb-' + val.slice(7));
        } else if (val.startsWith('slot:')) {
          const img = checked.closest('label')?.querySelector('img');
          if (img && img.src) {
            box.style.backgroundImage = `url('${img.src}')`;
          }
        }
      }

      if (overlay) {
        const col = document.querySelector('input[name="background_overlay_color"]')?.value || '#000000';
        const op = Math.max(0, Math.min(100, parseInt(document.querySelector('input[name="background_overlay_opacity"]')?.value || '0', 10)));
        overlay.style.backgroundColor = col;
        overlay.style.opacity = (op / 100).toFixed(2);
      }
    }

    document.querySelectorAll('input[name="template"], input[name="background_overlay_color"], input[name="background_overlay_opacity"]').forEach((el) => {
      el.addEventListener('change', syncInlineBg);
      el.addEventListener('input', syncInlineBg);
    });
    syncInlineBg();
  })();
</script>
<?= $this->endSection() ?>
