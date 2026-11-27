<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="d-flex" style="height:80vh;">

    <!-- MAP -->
    <div id="map-container" style="flex: 3; position:relative;">
        <div id="map" style="height:100%;"></div>
    </div>

    <!-- PANEL DETAIL (KANAN) -->
    <div id="detail-panel"
         style="flex:1; border-left:1px solid #ddd; background:#fff; display:none; flex-direction:column;">

        <div class="p-3 bg-primary text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0" id="panel-title">Detail Wilayah</h6>
            <button class="btn btn-sm btn-light" id="btn-close-panel">✕</button>
        </div>

        <div class="p-3 overflow-auto" id="panel-content" style="flex:1;">
            Klik wilayah untuk melihat detail.
        </div>

    </div>

</div>

<?= $this->endSection() ?>


<?= $this->section('script') ?>

<link rel="stylesheet"
      href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
.label-desa {
    background: rgba(0,0,0,0.8);
    color: #fff;
    border: none;
    font-size: 12px;
    padding: 4px 6px;
    border-radius: 4px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var map = L.map('map');

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap'
        }
    ).addTo(map);


    let geoLayer = null;
    let selectedLayer = null;

    const panel = document.getElementById('detail-panel');
    const panelTitle = document.getElementById('panel-title');
    const panelContent = document.getElementById('panel-content');
    const btnClose = document.getElementById('btn-close-panel');

    btnClose.addEventListener('click', function(){
        panel.style.display = 'none';
    });

    // WARNA PER KECAMATAN
    let kecamatanColors = {};

    function getColorByKecamatan(namaKec) {
        if (!kecamatanColors[namaKec]) {
            let index = Object.keys(kecamatanColors).length;
            let hue = (index * 37) % 360;
            kecamatanColors[namaKec] = `hsl(${hue},70%,60%)`;
        }
        return kecamatanColors[namaKec];
    }

    function styleDefault(feature) {
        return {
            color: "#fff",
            weight: 1,
            fillColor: getColorByKecamatan(feature.properties.WADMKC),
            fillOpacity: 0.7
        };
    }

    function clickFeature(e) {

        if (selectedLayer) {
            geoLayer.resetStyle(selectedLayer);
        }

        selectedLayer = e.target;

        selectedLayer.setStyle({
            weight: 3,
            color: "#fff",
            fillOpacity: 1
        });

        let desa = e.target.feature.properties.NAMOBJ || '-';
        let kec  = e.target.feature.properties.WADMKC || '-';

        panelTitle.innerHTML = desa;

        panelContent.innerHTML = `
            <table class="table table-sm">
                <tr><th>Kecamatan</th><td>${kec}</td></tr>
                <tr><th>Luas Wilayah</th><td>-</td></tr>
                <tr><th>Jumlah Pemilih</th><td>-</td></tr>
                <tr><th>Suara A</th><td>-</td></tr>
                <tr><th>Suara B</th><td>-</td></tr>
            </table>
        `;

        panel.style.display = 'flex';

        setTimeout(() => {
            map.invalidateSize();
        }, 300);
    }

    fetch('<?= base_url('assets/geo/cilacap.geojson') ?>')
        .then(res => res.json())
        .then(data => {

            geoLayer = L.geoJSON(data, {
                style: styleDefault,
                onEachFeature: function(feature, layer) {

                    layer.bindTooltip(
                        feature.properties.NAMOBJ,
                        {
                            direction: "center",
                            className: "label-desa"
                        }
                    );

                    layer.on({
                        click: clickFeature
                    });
                }
            }).addTo(map);

            map.fitBounds(geoLayer.getBounds());
        });

});
</script>

<?= $this->endSection() ?>
