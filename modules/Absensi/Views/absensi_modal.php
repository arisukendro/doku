<div class="modal fade" id="modalSelfie" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

          <div class="modal-header">
              <h5 class="modal-title">Ambil Selfie</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body text-center">

              <!-- Video kamera -->
              <video id="videoSelfie" autoplay playsinline style="
                    width:100%;
                    max-width:300px;
                    border-radius:12px;
                "></video>

              <!-- Canvas preview -->
              <canvas id="canvasSelfie" style="
                    display:none;
                    width:100%;
                    max-width:300px;
                    border-radius:12px;
                "></canvas>

          </div>

          <div class="modal-footer d-flex justify-content-between">
              <button type="button" id="btnAmbilFoto" class="btn btn-primary">
                    Ambil Foto
              </button>

              <button id="btnKirimFoto" class="btn btn-success">
                    Kirim Absen
              </button>
          </div>

      </div>
  </div>
</div>
