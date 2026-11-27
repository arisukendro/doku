<style>
  table { width: 100%; border-collapse: collapse; font-size: 8.2pt; }
  th, td { border: 1px solid #222; padding: 5px; vertical-align: top; }
  thead th { background: #ececec; text-align: center; font-weight: bold; }
  .title { text-align: center; font-weight: bold; line-height: 1.25; margin-bottom: 8px; }
  .row-section td { background: #f1f1f1; text-align: center; font-weight: bold; }
  .row-group td { background: #f7f7f7; font-weight: bold; }
  .row-subgroup td { background: #fbfbfb; font-weight: bold; }
</style>

<div class="title">
  DAFTAR INFORMASI PUBLIK<br>
  KOMISI PEMILIHAN UMUM KABUPATEN CILACAP<br>
  TAHUN <?= esc((string) ($tahun ?? date('Y'))) ?> <br>
</div>

<table>
  <thead>
    <tr>
      <th width="4%">No</th>
      <th width="14%">Nama Dokumen</th>
      <th width="20%">Ringkasan Isi informasi Publik</th>
      <th width="10%">Unit Yang Menguasai Informasi Publik</th>      
      <th width="12%">Penanggung Jawab Pembuatan atau Peneribitan Informasi Publik</th>
      <th width="10%">Waktu dan Tempat Pembuatan Informasi Publik</th>
      <th width="8%">Bentuk Informasi Publik Yang Tersedia</th>
      <th width="11%">Jangka Waktu Penyimpanan Dan Retensi Arsip</th>
      <th width="11%">Keterangan/Catatan Informasi Publik</th>
    </tr>
  </thead>
  <tbody>
    <tr class="row-section">
      <td colspan="9">DAFTAR INFORMASI BERKALA</td>
    </tr>

    <?php
      $children = $childrenByParent ?? [];
      $itemsMap = $itemsByGrup ?? [];
      $groupCounter = 0;

      $printItemRow = static function (array $item, int $no): void {
          $retensi = '-';
          if (($item['retensi_mulai_dari'] ?? '') === 'custom' && !empty($item['retensi_keterangan_manual'])) {
              $retensi = (string) $item['retensi_keterangan_manual'];
          } else {
              $aktif = $item['retensi_aktif_tahun'] !== null ? ((int) $item['retensi_aktif_tahun'] . ' Tahun') : '-';
              $inaktif = $item['retensi_inaktif_tahun'] !== null ? ((int) $item['retensi_inaktif_tahun'] . ' Tahun') : '-';
              $retensi = 'Aktif: ' . $aktif . "\nInaktif: " . $inaktif;
          }

          echo '<tr>';
          echo '<td width="4%" align="center">' . $no . '</td>';
          echo '<td width="14%">' . esc((string) ($item['nama_dokumen'] ?? '-')) . '</td>';
          echo '<td width="20%">' . esc((string) ($item['ringkasan'] ?? '-')) . '</td>';
          echo '<td width="10%">' . esc((string) ($item['unit_penguasa_label'] ?? ($item['unit_penguasa'] ?? '-'))) . '</td>';
          echo '<td width="12%">' . esc((string) ($item['penanggung_jawab'] ?? '-')) . '</td>';
          echo '<td width="10%">' . esc((string) ($item['waktu_tempat'] ?? '-')) . '</td>';
          echo '<td width="8%">' . esc((string) ($item['bentuk_informasi'] ?? '-')) . '</td>';
          echo '<td width="11%" style="white-space:pre-line">' . esc($retensi) . '</td>';
          echo '<td width="11%">' . esc((string) ($item['catatan'] ?? '-')) . '</td>';
          echo '</tr>';
      };

      $renderGrup = function ($parentKey = 'root', $depth = 0) use (&$renderGrup, &$children, &$itemsMap, &$groupCounter, $printItemRow) {
          if (empty($children[$parentKey])) {
              return;
          }

          foreach ($children[$parentKey] as $k) {
              $grupId = (string) $k['id'];
              $isTopGroup = $depth === 0;
              $hasChildren = !empty($children[$grupId]);
              $hasItems = !empty($itemsMap[$grupId]);

              if ($isTopGroup) {
                  $groupCounter++;
                  $label = chr(64 + $groupCounter) . '.';
                  echo '<tr class="row-group"><td  width="4%" align="center">' . esc($label) . '</td><td colspan="8">' . esc((string) $k['nama']) . '</td></tr>';
              } else {
                  echo '<tr class="row-subgroup"><td></td><td colspan="8">' . esc((string) $k['nama']) . '</td></tr>';
              }

              if ($hasItems) {
                  $no = 1;
                  foreach ($itemsMap[$grupId] as $item) {
                      $printItemRow($item, $no);
                      $no++;
                  }
              }

              if ($hasChildren) {
                  $renderGrup($grupId, $depth + 1);
              }
          }
      };

      $renderGrup('root', 0);

      if (!empty($itemsMap['tanpa-grup'])) {
          echo '<tr class="row-group"><td></td><td colspan="8">TANPA GRUP</td></tr>';
          $no = 1;
          foreach ($itemsMap['tanpa-grup'] as $item) {
              $printItemRow($item, $no);
              $no++;
          }
      }
    ?>
  </tbody>
</table>
