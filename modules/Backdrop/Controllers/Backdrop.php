<?php

namespace Modules\Backdrop\Controllers;

use Throwable;
use Modules\Core\Controllers\BaseController;
use Modules\Backdrop\Models\BackdropModel;

class Backdrop extends BaseController
{
    private const BACKDROP_DIR = FCPATH . 'uploads/backdrop';
    private const MAX_UPLOAD_BYTES = 5242880; // 5 MB

    protected BackdropModel $model;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->model = new BackdropModel();
    }

    public function index()
    {
        $this->ensureBackdropTableExists();

        $setting = $this->model->first();
        $data['setting'] = array_merge($this->getDefaultSetting(), is_array($setting) ? $setting : []);
        $data['templateFiles'] = $this->getTemplateFiles();

        if (!empty($data['setting']['background'])) {
            $data['background'] = 'uploads/backdrop/' . $data['setting']['background'];
        } elseif (!empty($data['setting']['template'])) {
            $tpl = (string) $data['setting']['template'];
            $data['background'] = str_starts_with($tpl, 'preset:') ? $tpl : ('uploads/backdrop/' . $tpl);
        } else {
            $data['background'] = '';
        }
        $data['multiBackgroundItems'] = $this->resolveMultiBackgroundItems($data['setting']);
        $data['builtinPresets'] = $this->getBuiltinPresets();
        $data['canManageAdminTemplates'] = $this->isAdmin();
        $data['logoOptions'] = $this->getLogoOptions();

        $data['title'] = 'Backdrop';
        return view('Modules\Backdrop\Views\index', $data);
    }

    public function save()
    {
        $this->ensureBackdropTableExists();

        $existing = $this->model->first();
        $data = $this->request->getPost();
        $errors = [];
        $postTooLargeError = $this->detectPostTooLargeError();
        if ($postTooLargeError !== null) {
            log_message('error', '[Backdrop] Request upload melebihi post_max_size. content_length={contentLength}, post_max_size={postMax}', [
                'contentLength' => (int) ($_SERVER['CONTENT_LENGTH'] ?? 0),
                'postMax' => (string) ini_get('post_max_size'),
            ]);
            return redirect()
                ->to(site_url('backdrop'))
                ->with('error', 'Upload gagal.')
                ->with('errors', [$postTooLargeError]);
        }

        $this->ensureBackdropDirectory($errors);

        // Template replacement per slot
        $templateUploadResult = $this->replaceTemplatesFromForm();
        $errors = array_merge($errors, $templateUploadResult['errors']);

        // Background sekarang hanya dari template (tanpa upload langsung).
        $data['background'] = null;
        if (!empty($data['template'])) {
            $normalizedTemplate = $this->normalizeSelectedTemplate((string) $data['template'], $templateUploadResult['uploaded']);
            if ($normalizedTemplate !== null) {
                $data['template'] = $normalizedTemplate;
            } else {
                $errors[] = 'Template yang dipilih tidak ditemukan di server.';
                log_message('error', '[Backdrop] Template terpilih tidak ditemukan. posted={template}', [
                    'template' => (string) $data['template'],
                ]);
            }
        }

        if (empty($data['template']) && !empty($existing['template'])) {
            $data['template'] = $existing['template'];
        }

        $data['multi_background_enabled'] = $this->request->getPost('multi_background_enabled') ? 1 : 0;
        $data['multi_background_interval'] = max(3, min(120, (int) ($this->request->getPost('multi_background_interval') ?? 10)));
        $data['multi_background_transition'] = $this->sanitizeMultiBackgroundTransition((string) ($this->request->getPost('multi_background_transition') ?? 'page_flip'));
        $data['multi_background_items'] = json_encode($this->collectMultiBackgroundItems($data), JSON_UNESCAPED_SLASHES);

        // Text styles
        for ($i = 1; $i <= 6; $i++) {
            $data['bold' . $i] = isset($data['bold' . $i]) ? 1 : 0;
            $data['italic' . $i] = isset($data['italic' . $i]) ? 1 : 0;
            $data['line_height' . $i] = (string) ($existing['line_height' . $i] ?? '1.2');
            $data['margin' . $i] = (string) max(-200, min(800, (int) ($this->request->getPost('margin' . $i) ?? 10)));
            $data['text_effect' . $i] = $this->sanitizeTextEffect((string) ($this->request->getPost('text_effect' . $i) ?: 'shadow'));
            $data['text_intensity' . $i] = (int) ($existing['text_intensity' . $i] ?? 35);
            $data['color' . $i] = $this->sanitizeColor((string) ($this->request->getPost('color' . $i) ?: '#ffffff'));
            $data['outline_color' . $i] = $this->sanitizeColor((string) ($this->request->getPost('outline_color' . $i) ?: '#000000'));
            $data['outline_size' . $i] = max(0, min(20, (int) ($this->request->getPost('outline_size' . $i) ?: 1)));
        }
        $data['margin_top'] = (string) ($existing['margin_top'] ?? '0');

        // Logo visibility
        $data['show_logo_left'] = $this->request->getPost('show_logo_left') ? 1 : 0;
        $data['show_logo_center'] = $this->request->getPost('show_logo_center') ? 1 : 0;
        $data['show_logo_right'] = $this->request->getPost('show_logo_right') ? 1 : 0;
        $data['show_logo_bottom'] = $this->request->getPost('show_logo_bottom') ? 1 : 0;
        $data['logo_left_height'] = max(20, min(400, (int) ($this->request->getPost('logo_left_height') ?? 80)));
        $data['logo_center_height'] = max(20, min(400, (int) ($this->request->getPost('logo_center_height') ?? 120)));
        $data['logo_right_height'] = max(20, min(400, (int) ($this->request->getPost('logo_right_height') ?? 80)));
        $data['logo_bottom_height'] = max(20, min(400, (int) ($this->request->getPost('logo_bottom_height') ?? 70)));

        // Effects
        $data['background_effect'] = $this->sanitizeBackgroundEffect((string) ($this->request->getPost('background_effect') ?? 'none'));
        $data['background_overlay_color'] = (string) ($this->request->getPost('background_overlay_color') ?? '#000000');
        $data['background_overlay_opacity'] = (int) ($this->request->getPost('background_overlay_opacity') ?? 0);
        $data['background_blur'] = (int) ($this->request->getPost('background_blur') ?? 0);
        $data['background_brightness'] = (int) ($this->request->getPost('background_brightness') ?? 100);
        $data['background_contrast'] = (int) ($this->request->getPost('background_contrast') ?? 100);
        $data['text_effect'] = $this->sanitizeTextEffect((string) ($this->request->getPost('text_effect') ?? 'shadow'));
        $data['text_shadow_intensity'] = (int) ($this->request->getPost('text_shadow_intensity') ?? 35);
        $data['logo_left_effect'] = $this->sanitizeLogoEffect((string) ($this->request->getPost('logo_left_effect') ?? 'none'));
        $data['logo_center_effect'] = $this->sanitizeLogoEffect((string) ($this->request->getPost('logo_center_effect') ?? 'none'));
        $data['logo_right_effect'] = $this->sanitizeLogoEffect((string) ($this->request->getPost('logo_right_effect') ?? 'none'));
        $data['logo_bottom_effect'] = $this->sanitizeLogoEffect((string) ($this->request->getPost('logo_bottom_effect') ?? 'none'));

        // Gunakan pilihan logo existing jika dipilih dan tidak upload baru
        foreach (['logo_left', 'logo_center', 'logo_right', 'logo_bottom'] as $logoField) {
            $selected = basename((string) ($this->request->getPost($logoField . '_select') ?? ''));
            if ($selected !== '' && is_file(self::BACKDROP_DIR . '/' . $selected)) {
                $data[$logoField] = $selected;
            }

            $deleteSelected = $this->request->getPost($logoField . '_delete_selected');
            if ($deleteSelected) {
                $target = basename((string) ($this->request->getPost($logoField . '_select') ?? ''));
                if ($target !== '' && is_file(self::BACKDROP_DIR . '/' . $target)) {
                    @unlink(self::BACKDROP_DIR . '/' . $target);
                    if (($data[$logoField] ?? '') === $target) {
                        $data[$logoField] = null;
                    }
                }
            }
        }

        // Kelola galeri logo (hapus/upload langsung dari galeri)
        $galleryDeleteFiles = $this->request->getPost('gallery_delete_files');
        if (is_array($galleryDeleteFiles)) {
            foreach ($galleryDeleteFiles as $deleteFile) {
                $target = basename((string) $deleteFile);
                if ($target === '') {
                    continue;
                }
                $targetPath = self::BACKDROP_DIR . '/' . $target;
                if (is_file($targetPath)) {
                    @unlink($targetPath);
                    foreach (['logo_left', 'logo_center', 'logo_right', 'logo_bottom'] as $logoField) {
                        if (($data[$logoField] ?? '') === $target || (($existing[$logoField] ?? '') === $target && !isset($data[$logoField]))) {
                            $data[$logoField] = null;
                        }
                    }
                }
            }
        }

        $galleryUploads = $this->request->getFileMultiple('logo_gallery_upload');
        if (is_array($galleryUploads)) {
            foreach ($galleryUploads as $galleryUpload) {
                if (!$galleryUpload) {
                    continue;
                }
                $uploadError = (int) $galleryUpload->getError();
                if ($uploadError === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if ($uploadError !== UPLOAD_ERR_OK || !$galleryUpload->isValid()) {
                    $errors[] = 'Upload galeri logo gagal: ' . $this->humanizeUploadError($uploadError);
                    continue;
                }
                if (!$this->validateMaxUploadSize($galleryUpload, 'logo_gallery_upload', $errors)) {
                    continue;
                }
                $ext = strtolower((string) $galleryUpload->getExtension());
                if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
                    $errors[] = 'Format file logo galeri tidak didukung. Gunakan PNG/JPG/JPEG/WEBP/SVG.';
                    continue;
                }
                $newName = $this->getNextLogoName($ext);
                try {
                    $galleryUpload->move(self::BACKDROP_DIR, $newName);
                } catch (Throwable $e) {
                    $errors[] = 'Upload galeri logo gagal: ' . $e->getMessage();
                }
            }
        }

        // Upload logo
        $data = $this->handleLogoUpload($data, $existing, 'logo_left', $errors);
        $data = $this->handleLogoUpload($data, $existing, 'logo_center', $errors);
        $data = $this->handleLogoUpload($data, $existing, 'logo_right', $errors);
        $data = $this->handleLogoUpload($data, $existing, 'logo_bottom', $errors);

        if ($existing) {
            $this->model->update((int) $existing['id'], $data);
        } else {
            $this->model->insert(array_merge($this->getDefaultSetting(), $data));
        }

        if ($errors !== []) {
            return redirect()
                ->to(site_url('backdrop'))
                ->with('error', 'Sebagian perubahan disimpan, tetapi ada file yang gagal diproses.')
                ->with('errors', array_values(array_unique($errors)));
        }

        return redirect()->to(site_url('backdrop'))->with('success', 'Pengaturan Backdrop berhasil disimpan.');
    }

    public function screen()
    {
        $this->ensureBackdropTableExists();

        $setting = $this->model->first();
        $merged = array_merge($this->getDefaultSetting(), is_array($setting) ? $setting : []);

        return view('Modules\Backdrop\Views\screen', $this->buildScreenViewData($merged));
    }

    /**
     * Render preview layar langsung dari input form tanpa menyimpan ke database.
     */
    public function preview()
    {
        $this->ensureBackdropTableExists();

        $existing = $this->model->first();
        $base = array_merge($this->getDefaultSetting(), is_array($existing) ? $existing : []);
        $post = $this->request->getPost();

        if (!is_array($post) || $post === []) {
            return view('Modules\Backdrop\Views\screen', $this->buildScreenViewData($base));
        }

        $previewSetting = $base;

        // Template / Background
        $previewSetting['background'] = null;
        if (!empty($post['template'])) {
            $normalized = $this->normalizeSelectedTemplate((string) $post['template'], []);
            if ($normalized !== null) {
                $previewSetting['template'] = $normalized;
            }
        }

        $previewSetting['multi_background_enabled'] = !empty($post['multi_background_enabled']) ? 1 : 0;
        $previewSetting['multi_background_interval'] = max(3, min(120, (int) ($post['multi_background_interval'] ?? 10)));
        $previewSetting['multi_background_transition'] = $this->sanitizeMultiBackgroundTransition((string) ($post['multi_background_transition'] ?? 'page_flip'));
        $previewSetting['multi_background_items'] = json_encode($this->collectMultiBackgroundItems($previewSetting), JSON_UNESCAPED_SLASHES);

        // Text lines & styles
        for ($i = 1; $i <= 6; $i++) {
            if (array_key_exists('line' . $i, $post)) {
                $previewSetting['line' . $i] = (string) $post['line' . $i];
            }
            if (!empty($post['font' . $i])) {
                $previewSetting['font' . $i] = (string) $post['font' . $i];
            }
            if (isset($post['size' . $i])) {
                $previewSetting['size' . $i] = max(10, min(180, (int) $post['size' . $i]));
            }
            $previewSetting['bold' . $i] = isset($post['bold' . $i]) ? 1 : 0;
            $previewSetting['italic' . $i] = isset($post['italic' . $i]) ? 1 : 0;
            $previewSetting['margin' . $i] = (string) max(-200, min(800, (int) ($post['margin' . $i] ?? ($base['margin' . $i] ?? 10))));
            $previewSetting['text_effect' . $i] = $this->sanitizeTextEffect((string) ($post['text_effect' . $i] ?? 'shadow'));
            $previewSetting['color' . $i] = $this->sanitizeColor((string) ($post['color' . $i] ?? '#ffffff'));
            $previewSetting['outline_color' . $i] = $this->sanitizeColor((string) ($post['outline_color' . $i] ?? '#000000'));
            $previewSetting['outline_size' . $i] = max(0, min(20, (int) ($post['outline_size' . $i] ?? 1)));
        }

        // Logo visibility, height, selection & effects
        $previewSetting['show_logo_left'] = !empty($post['show_logo_left']) ? 1 : 0;
        $previewSetting['show_logo_center'] = !empty($post['show_logo_center']) ? 1 : 0;
        $previewSetting['show_logo_right'] = !empty($post['show_logo_right']) ? 1 : 0;
        $previewSetting['show_logo_bottom'] = !empty($post['show_logo_bottom']) ? 1 : 0;
        $previewSetting['logo_left_height'] = max(20, min(400, (int) ($post['logo_left_height'] ?? 80)));
        $previewSetting['logo_center_height'] = max(20, min(400, (int) ($post['logo_center_height'] ?? 120)));
        $previewSetting['logo_right_height'] = max(20, min(400, (int) ($post['logo_right_height'] ?? 80)));
        $previewSetting['logo_bottom_height'] = max(20, min(400, (int) ($post['logo_bottom_height'] ?? 70)));

        foreach (['left', 'center', 'right', 'bottom'] as $pos) {
            if (array_key_exists('logo_' . $pos . '_select', $post)) {
                $selLogo = basename(trim((string) $post['logo_' . $pos . '_select']));
                $previewSetting['logo_' . $pos] = ($selLogo !== '' && is_file(self::BACKDROP_DIR . '/' . $selLogo)) ? $selLogo : null;
            }
            if (isset($post['logo_' . $pos . '_effect'])) {
                $previewSetting['logo_' . $pos . '_effect'] = $this->sanitizeLogoEffect((string) $post['logo_' . $pos . '_effect']);
            }
        }

        // Background effects & filters
        $previewSetting['background_effect'] = $this->sanitizeBackgroundEffect((string) ($post['background_effect'] ?? 'none'));
        $previewSetting['background_overlay_color'] = $this->sanitizeColor((string) ($post['background_overlay_color'] ?? '#000000'));
        $previewSetting['background_overlay_opacity'] = max(0, min(100, (int) ($post['background_overlay_opacity'] ?? 0)));
        $previewSetting['background_blur'] = max(0, min(20, (int) ($post['background_blur'] ?? 0)));
        $previewSetting['background_brightness'] = max(50, min(200, (int) ($post['background_brightness'] ?? 100)));
        $previewSetting['background_contrast'] = max(50, min(200, (int) ($post['background_contrast'] ?? 100)));

        return view('Modules\Backdrop\Views\screen', $this->buildScreenViewData($previewSetting));
    }

    private function buildScreenViewData(array $setting): array
    {
        $background = '';
        if (!empty($setting['background'])) {
            $background = 'uploads/backdrop/' . $setting['background'];
        } elseif (!empty($setting['template'])) {
            $tpl = (string) $setting['template'];
            $background = str_starts_with($tpl, 'preset:') ? $tpl : ('uploads/backdrop/' . $tpl);
        }

        return [
            'setting'        => $setting,
            'background'     => $background,
            'backgrounds'    => $this->resolveMultiBackgroundItems($setting),
            'builtinPresets' => $this->getBuiltinPresets(),
        ];
    }

    public function uploadLogoLive()
    {
        $this->ensureBackdropTableExists();
        $errors = [];
        if (!$this->ensureBackdropDirectory($errors)) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => $errors[0] ?? 'Direktori upload tidak siap.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $upload = $this->request->getFile('file');
        if (!$upload) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'File tidak ditemukan.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $uploadError = (int) $upload->getError();
        if ($uploadError !== UPLOAD_ERR_OK || !$upload->isValid()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Upload gagal: ' . $this->humanizeUploadError($uploadError),
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        if (!$this->validateMaxUploadSize($upload, 'logo', $errors)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => $errors[0] ?? 'Ukuran file terlalu besar.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $ext = strtolower((string) $upload->getExtension());
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Format file tidak didukung. Gunakan PNG/JPG/JPEG/WEBP/SVG.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $newName = $this->getNextLogoName($ext);
        try {
            $upload->move(self::BACKDROP_DIR, $newName);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan file: ' . $e->getMessage(),
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Logo berhasil diupload.',
            'item' => [
                'name' => $newName,
                'url' => base_url('uploads/backdrop/' . $newName),
            ],
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function deleteLogoLive()
    {
        $this->ensureBackdropTableExists();
        $filename = basename((string) ($this->request->getPost('filename') ?? ''));
        if ($filename === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'File logo tidak valid.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        if (!in_array($filename, $this->getLogoOptions(), true)) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'File logo tidak ditemukan.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $filePath = self::BACKDROP_DIR . '/' . $filename;
        if (!is_file($filePath) || !@unlink($filePath)) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus file logo.',
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $setting = $this->model->first();
        if (is_array($setting) && !empty($setting['id'])) {
            $updates = [];
            foreach (['logo_left', 'logo_center', 'logo_right', 'logo_bottom'] as $field) {
                if (($setting[$field] ?? '') === $filename) {
                    $updates[$field] = null;
                }
            }
            if ($updates !== []) {
                $this->model->update((int) $setting['id'], $updates);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Logo berhasil dihapus.',
            'deleted' => $filename,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    private function handleLogoUpload(array $data, ?array $existing, string $field, array &$errors): array
    {
        $upload = $this->request->getFile($field);
        if (!$upload) {
            return $data;
        }

        $uploadError = (int) $upload->getError();
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return $data;
        }
        if ($uploadError !== UPLOAD_ERR_OK || !$upload->isValid()) {
            $errors[] = 'Upload ' . $field . ' gagal: ' . $this->humanizeUploadError($uploadError);
            log_message('error', '[Backdrop] Upload logo gagal. field={field}, code={code}', [
                'field' => $field,
                'code' => $uploadError,
            ]);
            return $data;
        }
        if (!$this->validateMaxUploadSize($upload, $field, $errors)) {
            return $data;
        }

        if (!$this->ensureBackdropDirectory($errors)) {
            return $data;
        }

        if (!empty($existing[$field])) {
            $oldPath = self::BACKDROP_DIR . '/' . $existing[$field];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $ext = strtolower((string) $upload->getExtension());
        $newName = $this->getNextLogoName($ext);
        try {
            $upload->move(self::BACKDROP_DIR, $newName);
            $data[$field] = $newName;
            log_message('info', '[Backdrop] Logo berhasil diupload. field={field}, file={file}, size={size}', [
                'field' => $field,
                'file' => $newName,
                'size' => (int) $upload->getSize(),
            ]);
        } catch (Throwable $e) {
            $errors[] = 'Upload ' . $field . ' gagal: ' . $e->getMessage();
            log_message('error', '[Backdrop] Gagal move logo. field={field}, message={message}', [
                'field' => $field,
                'message' => $e->getMessage(),
            ]);
        }

        return $data;
    }

    private function replaceTemplatesFromForm(): array
    {
        $result = ['errors' => [], 'uploaded' => []];
        $errors = [];
        if (!$this->ensureBackdropDirectory($errors)) {
            $result['errors'] = $errors;
            return $result;
        }
        $canManageAdminTemplates = $this->isAdmin();

        for ($slot = 1; $slot <= 9; $slot++) {
            $upload = $this->request->getFile('template_upload_' . $slot);
            if (!$upload) {
                continue;
            }

            $uploadError = (int) $upload->getError();
            if ($uploadError === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if ($slot >= 7 && !$canManageAdminTemplates) {
                $result['errors'][] = 'Template slot ' . $slot . ' hanya dapat diganti oleh admin.';
                log_message('warning', '[Backdrop] Coba upload template admin-only oleh non-admin. slot={slot}', ['slot' => $slot]);
                continue;
            }

            if ($uploadError !== UPLOAD_ERR_OK || !$upload->isValid()) {
                $result['errors'][] = 'Upload template slot ' . $slot . ' gagal: ' . $this->humanizeUploadError($uploadError);
                log_message('error', '[Backdrop] Upload template gagal. slot={slot}, code={code}', [
                    'slot' => $slot,
                    'code' => $uploadError,
                ]);
                continue;
            }
            if (!$this->validateMaxUploadSize($upload, 'template slot ' . $slot, $result['errors'])) {
                continue;
            }

            $ext = strtolower((string) $upload->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $result['errors'][] = 'Template slot ' . $slot . ' memakai format tidak didukung.';
                log_message('warning', '[Backdrop] Format template tidak didukung. slot={slot}, ext={ext}', [
                    'slot' => $slot,
                    'ext' => $ext,
                ]);
                continue;
            }

            $oldPatterns = [
                self::BACKDROP_DIR . '/template_' . $slot . '.*',
                self::BACKDROP_DIR . '/template_' . $slot . '_*.*',
            ];
            $oldFiles = [];
            foreach ($oldPatterns as $oldPattern) {
                $oldFiles = array_merge($oldFiles, glob($oldPattern) ?: []);
            }
            foreach (array_values(array_unique($oldFiles)) as $oldTemplatePath) {
                if (is_file($oldTemplatePath)) {
                    @unlink($oldTemplatePath);
                }
            }

            $newName = 'template_' . $slot . '_' . time() . '.' . $ext;
            try {
                $upload->move(self::BACKDROP_DIR, $newName, true);
                $result['uploaded'][$slot] = $newName;
                log_message('info', '[Backdrop] Template berhasil diupload. slot={slot}, ext={ext}, size={size}', [
                    'slot' => $slot,
                    'ext' => $ext,
                    'size' => (int) $upload->getSize(),
                ]);
            } catch (Throwable $e) {
                $result['errors'][] = 'Template slot ' . $slot . ' gagal disimpan: ' . $e->getMessage();
                log_message('error', '[Backdrop] Gagal move template. slot={slot}, message={message}', [
                    'slot' => $slot,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return $result;
    }

    private function getTemplateFiles(): array
    {
        if (!is_dir(self::BACKDROP_DIR)) {
            mkdir(self::BACKDROP_DIR, 0755, true);
        }

        $slots = [];
        for ($slot = 1; $slot <= 9; $slot++) {
            $files = array_merge(
                glob(self::BACKDROP_DIR . '/template_' . $slot . '_*.*') ?: [],
                glob(self::BACKDROP_DIR . '/template_' . $slot . '.*') ?: []
            );
            $selectedFile = '';

            if ($files !== []) {
                usort($files, static fn($a, $b) => (filemtime($b) ?: 0) <=> (filemtime($a) ?: 0));
                $selectedFile = basename($files[0]);
            }

            if ($selectedFile === '') {
                $selectedFile = 'template_' . $slot . '.png';
            }

            $slots[] = [
                'slot' => $slot,
                'filename' => $selectedFile,
                'exists' => is_file(self::BACKDROP_DIR . '/' . $selectedFile),
            ];
        }

        return $slots;
    }

    private function ensureBackdropTableExists(): void
    {
        $db = db_connect();
        $db->query("
            CREATE TABLE IF NOT EXISTS `backdrop` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `background` VARCHAR(255) DEFAULT NULL,
                `template` VARCHAR(255) DEFAULT NULL,
                `line1` TEXT DEFAULT NULL,
                `line2` TEXT DEFAULT NULL,
                `line3` TEXT DEFAULT NULL,
                `line4` TEXT DEFAULT NULL,
                `line5` TEXT DEFAULT NULL,
                `line6` TEXT DEFAULT NULL,
                `font1` VARCHAR(100) DEFAULT 'Poppins',
                `font2` VARCHAR(100) DEFAULT 'Poppins',
                `font3` VARCHAR(100) DEFAULT 'Poppins',
                `font4` VARCHAR(100) DEFAULT 'Poppins',
                `font5` VARCHAR(100) DEFAULT 'Poppins',
                `font6` VARCHAR(100) DEFAULT 'Poppins',
                `size1` INT DEFAULT 32,
                `size2` INT DEFAULT 32,
                `size3` INT DEFAULT 32,
                `size4` INT DEFAULT 32,
                `size5` INT DEFAULT 32,
                `size6` INT DEFAULT 32,
                `bold1` TINYINT(1) DEFAULT 0,
                `bold2` TINYINT(1) DEFAULT 0,
                `bold3` TINYINT(1) DEFAULT 0,
                `bold4` TINYINT(1) DEFAULT 0,
                `bold5` TINYINT(1) DEFAULT 0,
                `bold6` TINYINT(1) DEFAULT 0,
                `italic1` TINYINT(1) DEFAULT 0,
                `italic2` TINYINT(1) DEFAULT 0,
                `italic3` TINYINT(1) DEFAULT 0,
                `italic4` TINYINT(1) DEFAULT 0,
                `italic5` TINYINT(1) DEFAULT 0,
                `italic6` TINYINT(1) DEFAULT 0,
                `line_height1` VARCHAR(20) DEFAULT '1.2',
                `line_height2` VARCHAR(20) DEFAULT '1.2',
                `line_height3` VARCHAR(20) DEFAULT '1.2',
                `line_height4` VARCHAR(20) DEFAULT '1.2',
                `line_height5` VARCHAR(20) DEFAULT '1.2',
                `line_height6` VARCHAR(20) DEFAULT '1.2',
                `margin_top` VARCHAR(20) DEFAULT '20px',
                `margin1` VARCHAR(20) DEFAULT '10px',
                `margin2` VARCHAR(20) DEFAULT '10px',
                `margin3` VARCHAR(20) DEFAULT '10px',
                `margin4` VARCHAR(20) DEFAULT '10px',
                `margin5` VARCHAR(20) DEFAULT '10px',
                `margin6` VARCHAR(20) DEFAULT '10px',
                `logo_left` VARCHAR(255) DEFAULT NULL,
                `logo_center` VARCHAR(255) DEFAULT NULL,
                `logo_right` VARCHAR(255) DEFAULT NULL,
                `logo_bottom` VARCHAR(255) DEFAULT NULL,
                `logo_left_height` INT DEFAULT 80,
                `logo_center_height` INT DEFAULT 120,
                `logo_right_height` INT DEFAULT 80,
                `logo_bottom_height` INT DEFAULT 70,
                `show_logo_left` TINYINT(1) DEFAULT 1,
                `show_logo_center` TINYINT(1) DEFAULT 1,
                `show_logo_right` TINYINT(1) DEFAULT 1,
                `show_logo_bottom` TINYINT(1) DEFAULT 1,
                `logo_left_effect` VARCHAR(20) DEFAULT 'none',
                `logo_center_effect` VARCHAR(20) DEFAULT 'none',
                `logo_right_effect` VARCHAR(20) DEFAULT 'none',
                `logo_bottom_effect` VARCHAR(20) DEFAULT 'none',
                `background_effect` VARCHAR(30) DEFAULT 'none',
                `background_overlay_color` VARCHAR(20) DEFAULT '#000000',
                `background_overlay_opacity` INT DEFAULT 0,
                `background_blur` INT DEFAULT 0,
                `background_brightness` INT DEFAULT 100,
                `background_contrast` INT DEFAULT 100,
                `multi_background_enabled` TINYINT(1) DEFAULT 0,
                `multi_background_items` TEXT DEFAULT NULL,
                `multi_background_interval` INT DEFAULT 10,
                `multi_background_transition` VARCHAR(30) DEFAULT 'page_flip',
                `text_effect` VARCHAR(20) DEFAULT 'shadow',
                `text_shadow_intensity` INT DEFAULT 35,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $oldTable = $db->query("SHOW TABLES LIKE 'wallpaper'");
        if ($oldTable->getNumRows() > 0) {
            $countResult = $db->query("SELECT COUNT(*) AS cnt FROM `backdrop`")->getRowArray();
            $count = (int) ($countResult['cnt'] ?? 0);
            if ($count === 0) {
                $db->query("
                    INSERT INTO `backdrop` (
                        background, template, line1, line2, line3, line4, line5, line6,
                        font1, font2, font3, font4, font5, font6,
                        size1, size2, size3, size4, size5, size6,
                        bold1, bold2, bold3, bold4, bold5, bold6,
                        italic1, italic2, italic3, italic4, italic5, italic6,
                        line_height1, line_height2, line_height3, line_height4, line_height5, line_height6,
                        margin_top, margin1, margin2, margin3, margin4, margin5, margin6,
                        logo_left, logo_center, logo_right,
                        show_logo_left, show_logo_center, show_logo_right,
                        logo_left_effect, logo_center_effect, logo_right_effect,
                        background_effect, background_overlay_color, background_overlay_opacity,
                        background_blur, background_brightness, background_contrast,
                        multi_background_enabled, multi_background_items, multi_background_interval, multi_background_transition,
                        text_effect, text_shadow_intensity, created_at, updated_at
                    )
                    SELECT
                        background, template, line1, line2, line3, line4, line5, line6,
                        font1, font2, font3, font4, font5, font6,
                        size1, size2, size3, size4, size5, size6,
                        bold1, bold2, bold3, bold4, bold5, bold6,
                        italic1, italic2, italic3, italic4, italic5, italic6,
                        line_height1, line_height2, line_height3, line_height4, line_height5, line_height6,
                        margin_top, margin1, margin2, margin3, margin4, margin5, margin6,
                        logo_left, logo_center, logo_right,
                        show_logo_left, show_logo_center, show_logo_right,
                        logo_left_effect, logo_center_effect, logo_right_effect,
                        background_effect, background_overlay_color, background_overlay_opacity,
                        background_blur, background_brightness, background_contrast,
                        0, NULL, 10, 'page_flip',
                        text_effect, text_shadow_intensity, created_at, updated_at
                    FROM `wallpaper`
                ");
            }
        }

        for ($i = 1; $i <= 6; $i++) {
            $this->ensureBackdropColumnExists($db, 'text_effect' . $i, "VARCHAR(20) DEFAULT 'shadow'");
            $this->ensureBackdropColumnExists($db, 'text_intensity' . $i, "INT DEFAULT 35");
            $this->ensureBackdropColumnExists($db, 'outline_color' . $i, "VARCHAR(20) DEFAULT '#000000'");
            $this->ensureBackdropColumnExists($db, 'outline_size' . $i, "INT DEFAULT 1");
        }
        $this->ensureBackdropColumnExists($db, 'multi_background_enabled', "TINYINT(1) DEFAULT 0");
        $this->ensureBackdropColumnExists($db, 'multi_background_items', "TEXT DEFAULT NULL");
        $this->ensureBackdropColumnExists($db, 'multi_background_interval', "INT DEFAULT 10");
        $this->ensureBackdropColumnExists($db, 'multi_background_transition', "VARCHAR(30) DEFAULT 'page_flip'");
        $this->ensureBackdropColumnExists($db, 'logo_left_height', "INT DEFAULT 80");
        $this->ensureBackdropColumnExists($db, 'logo_center_height', "INT DEFAULT 120");
        $this->ensureBackdropColumnExists($db, 'logo_right_height', "INT DEFAULT 80");
        $this->ensureBackdropColumnExists($db, 'logo_bottom', "VARCHAR(255) DEFAULT NULL");
        $this->ensureBackdropColumnExists($db, 'logo_bottom_height', "INT DEFAULT 70");
        $this->ensureBackdropColumnExists($db, 'show_logo_bottom', "TINYINT(1) DEFAULT 1");
        $this->ensureBackdropColumnExists($db, 'logo_bottom_effect', "VARCHAR(20) DEFAULT 'none'");
        for ($i = 1; $i <= 6; $i++) {
            $this->ensureBackdropColumnExists($db, 'color' . $i, "VARCHAR(20) DEFAULT '#ffffff'");
        }
    }

    private function getDefaultSetting(): array
    {
        $defaults = [
            'background' => null,
            'template' => null,
            'line1' => '',
            'line2' => '',
            'line3' => '',
            'line4' => '',
            'line5' => '',
            'line6' => '',
            'font1' => 'Poppins',
            'font2' => 'Poppins',
            'font3' => 'Poppins',
            'font4' => 'Poppins',
            'font5' => 'Poppins',
            'font6' => 'Poppins',
            'size1' => 32,
            'size2' => 32,
            'size3' => 32,
            'size4' => 32,
            'size5' => 32,
            'size6' => 32,
            'bold1' => 0,
            'bold2' => 0,
            'bold3' => 0,
            'bold4' => 0,
            'bold5' => 0,
            'bold6' => 0,
            'italic1' => 0,
            'italic2' => 0,
            'italic3' => 0,
            'italic4' => 0,
            'italic5' => 0,
            'italic6' => 0,
            'line_height1' => '1.2',
            'line_height2' => '1.2',
            'line_height3' => '1.2',
            'line_height4' => '1.2',
            'line_height5' => '1.2',
            'line_height6' => '1.2',
            'margin_top' => '0',
            'margin1' => '10',
            'margin2' => '10',
            'margin3' => '10',
            'margin4' => '10',
            'margin5' => '10',
            'margin6' => '10',
            'logo_left' => null,
            'logo_center' => null,
            'logo_right' => null,
            'logo_bottom' => null,
            'logo_left_height' => 80,
            'logo_center_height' => 120,
            'logo_right_height' => 80,
            'logo_bottom_height' => 70,
            'show_logo_left' => 1,
            'show_logo_center' => 1,
            'show_logo_right' => 1,
            'show_logo_bottom' => 1,
            'logo_left_effect' => 'none',
            'logo_center_effect' => 'none',
            'logo_right_effect' => 'none',
            'logo_bottom_effect' => 'none',
            'background_effect' => 'none',
            'background_overlay_color' => '#000000',
            'background_overlay_opacity' => 0,
            'background_blur' => 0,
            'background_brightness' => 100,
            'background_contrast' => 100,
            'multi_background_enabled' => 0,
            'multi_background_items' => null,
            'multi_background_interval' => 10,
            'multi_background_transition' => 'page_flip',
            'text_effect' => 'shadow',
            'text_shadow_intensity' => 35,
        ];

        for ($i = 1; $i <= 6; $i++) {
            if ($i === 1) {
                $defaults['text_effect' . $i] = 'stagger';
            } elseif ($i === 6) {
                $defaults['text_effect' . $i] = 'outline';
            } else {
                $defaults['text_effect' . $i] = 'soft';
            }
            $defaults['text_intensity' . $i] = 35;
            $defaults['color' . $i] = '#ffffff';
            $defaults['outline_color' . $i] = '#000000';
            $defaults['outline_size' . $i] = 1;
        }

        return $defaults;
    }

    private function getBuiltinPresets(): array
    {
        return [
            'merah_putih_podium' => ['label' => 'Merah Putih Podium', 'desc' => 'Resmi KPU merah-putih berombak'],
            'aurora_borealis'    => ['label' => 'Aurora Borealis', 'desc' => 'Gelombang cahaya hijau-biru-ungu'],
            'royal_navy_gold'    => ['label' => 'Royal Navy & Gold', 'desc' => 'Biru dongker mewah beraksen emas'],
            'deep_crimson_stage' => ['label' => 'Deep Crimson Stage', 'desc' => 'Panggung merah marun elegan'],
            'cyber_grid_3d'      => ['label' => 'Cyber Grid 3D', 'desc' => 'Horizon teknologi futuristik'],
            'nebula_mesh'        => ['label' => 'Nebula Mesh', 'desc' => 'Gradasi warna dinamis multi-titik'],
            'starfield_warp'     => ['label' => 'Starfield Cosmos', 'desc' => 'Latar malam galaksi berbintang'],
            'dark_slate_elegance'=> ['label' => 'Minimalist Dark Slate', 'desc' => 'Gelap modern kontras tinggi'],
        ];
    }

    private function sanitizeBackgroundEffect(string $effect): string
    {
        $allowed = [
            'none', 'zoom', 'snow', 'pan', 'rain', 'sparkle', 'dust', 'molecule',
            'spotlight', 'light_rays', 'kenburns',
            'fireworks', 'confetti', 'stage_lasers', 'bokeh_gold',
            'aurora_wave', 'embers', 'meteors', 'cyber_grid',
        ];
        return in_array($effect, $allowed, true) ? $effect : 'none';
    }

    private function sanitizeColor(string $color): string
    {
        $color = trim($color);
        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1 ? strtolower($color) : '#ffffff';
    }

    private function sanitizeTextEffect(string $effect): string
    {
        $allowed = [
            'none', 'shadow', 'glow', 'outline', 'neon', 'lift', 'soft',
            'electric', 'wave', 'stagger', 'typewriter',
            'gold_shimmer', '3d_extrude', 'gradient_flow', 'glitch', 'cinematic_zoom',
        ];
        return in_array($effect, $allowed, true) ? $effect : 'shadow';
    }

    private function sanitizeLogoEffect(string $effect): string
    {
        $allowed = ['none', 'shadow', 'glow', 'float', 'pulse', 'breathe', 'spin_180', 'spin_1880'];
        return in_array($effect, $allowed, true) ? $effect : 'none';
    }

    private function sanitizeMultiBackgroundTransition(string $transition): string
    {
        $allowed = [
            'page_flip', 'crossfade', 'slide_left', 'slide_roll', 'zoom_fade',
            'cube_3d', 'curtain_split', 'iris_circle',
        ];
        return in_array($transition, $allowed, true) ? $transition : 'page_flip';
    }

    private function collectMultiBackgroundItems(array $currentData): array
    {
        $selectedItems = $this->request->getPost('multi_background_items');
        $selectedItems = is_array($selectedItems) ? $selectedItems : [];

        $resolved = [];
        $templateMap = [];
        foreach ($this->getTemplateFiles() as $template) {
            $slot = (int) ($template['slot'] ?? 0);
            $filename = (string) ($template['filename'] ?? '');
            if ($slot > 0 && $filename !== '' && is_file(self::BACKDROP_DIR . '/' . $filename)) {
                $templateMap[$slot] = $filename;
            }
        }

        $presets = $this->getBuiltinPresets();
        foreach ($selectedItems as $item) {
            $value = (string) $item;
            if (strpos($value, 'preset:') === 0) {
                $presetKey = substr($value, 7);
                if (isset($presets[$presetKey])) {
                    $resolved[] = 'preset:' . $presetKey;
                }
                continue;
            }
            if (strpos($value, 'slot:') === 0) {
                $slot = (int) substr($value, 5);
                if ($slot > 0 && isset($templateMap[$slot])) {
                    $resolved[] = $templateMap[$slot];
                }
                continue;
            }

            if ($value === 'upload') {
                $uploaded = (string) ($currentData['background'] ?? '');
                if ($uploaded !== '' && is_file(self::BACKDROP_DIR . '/' . $uploaded)) {
                    $resolved[] = $uploaded;
                }
            }
        }

        return array_values(array_unique($resolved));
    }

    private function resolveMultiBackgroundItems(array $setting): array
    {
        $itemsRaw = $setting['multi_background_items'] ?? null;
        $items = [];
        if (is_string($itemsRaw) && $itemsRaw !== '') {
            $decoded = json_decode($itemsRaw, true);
            if (is_array($decoded)) {
                $items = $decoded;
            }
        } elseif (is_array($itemsRaw)) {
            $items = $itemsRaw;
        }

        $presets = $this->getBuiltinPresets();
        $resolved = [];
        foreach ($items as $item) {
            $rawItem = (string) $item;
            if (str_starts_with($rawItem, 'preset:')) {
                $presetKey = substr($rawItem, 7);
                if (isset($presets[$presetKey])) {
                    $resolved[] = 'preset:' . $presetKey;
                }
                continue;
            }

            $filename = basename($rawItem);
            if ($filename === '') {
                continue;
            }

            $ext = strtolower((string) pathinfo($filename, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }

            if (!is_file(self::BACKDROP_DIR . '/' . $filename)) {
                continue;
            }

            $resolved[] = 'uploads/backdrop/' . $filename;
        }

        if ($resolved === []) {
            if (!empty($setting['background'])) {
                $resolved[] = 'uploads/backdrop/' . $setting['background'];
            } elseif (!empty($setting['template'])) {
                $tpl = (string) $setting['template'];
                $resolved[] = str_starts_with($tpl, 'preset:') ? $tpl : ('uploads/backdrop/' . $tpl);
            }
        }

        return array_values(array_unique($resolved));
    }

    private function ensureBackdropColumnExists($db, string $column, string $definition): void
    {
        $result = $db->query("SHOW COLUMNS FROM `backdrop` LIKE " . $db->escape($column));
        if ($result->getNumRows() > 0) {
            return;
        }

        $db->query("ALTER TABLE `backdrop` ADD COLUMN `$column` $definition");
    }

    private function isAdmin(): bool
    {
        return (string) (session('level') ?? '') === 'admin';
    }

    private function ensureBackdropDirectory(array &$errors): bool
    {
        if (!is_dir(self::BACKDROP_DIR) && !@mkdir(self::BACKDROP_DIR, 0755, true) && !is_dir(self::BACKDROP_DIR)) {
            $errors[] = 'Direktori upload backdrop gagal dibuat: ' . self::BACKDROP_DIR;
            log_message('error', '[Backdrop] Direktori backdrop gagal dibuat: {dir}', ['dir' => self::BACKDROP_DIR]);
            return false;
        }

        if (!is_writable(self::BACKDROP_DIR)) {
            $errors[] = 'Direktori upload backdrop tidak writable: ' . self::BACKDROP_DIR;
            log_message('error', '[Backdrop] Direktori backdrop tidak writable: {dir}', ['dir' => self::BACKDROP_DIR]);
            return false;
        }

        return true;
    }

    private function humanizeUploadError(int $errorCode): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'ukuran file terlalu besar',
            UPLOAD_ERR_PARTIAL => 'file hanya terunggah sebagian',
            UPLOAD_ERR_NO_FILE => 'tidak ada file yang diunggah',
            UPLOAD_ERR_NO_TMP_DIR => 'folder temporary upload tidak tersedia',
            UPLOAD_ERR_CANT_WRITE => 'gagal menulis file ke disk',
            UPLOAD_ERR_EXTENSION => 'upload dihentikan oleh ekstensi PHP',
            default => 'terjadi kesalahan upload (kode ' . $errorCode . ')',
        };
    }

    private function detectPostTooLargeError(): ?string
    {
        $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        $postMaxBytes = $this->parseIniSizeToBytes((string) ini_get('post_max_size'));
        if ($contentLength <= 0 || $postMaxBytes <= 0) {
            return null;
        }
        if ($contentLength <= $postMaxBytes) {
            return null;
        }

        $uploadLimit = (string) ini_get('upload_max_filesize');
        $postLimit = (string) ini_get('post_max_size');
        return 'Ukuran total upload melebihi batas server (upload_max_filesize=' . $uploadLimit . ', post_max_size=' . $postLimit . ').';
    }

    private function parseIniSizeToBytes(string $value): int
    {
        $value = trim($value);
        if ($value === '') {
            return 0;
        }

        $unit = strtolower(substr($value, -1));
        $number = (float) $value;
        $multiplier = match ($unit) {
            'g' => 1024 * 1024 * 1024,
            'm' => 1024 * 1024,
            'k' => 1024,
            default => 1,
        };

        return (int) round($number * $multiplier);
    }

    private function validateMaxUploadSize($upload, string $label, array &$errors): bool
    {
        $size = (int) $upload->getSize();
        if ($size <= 0 || $size <= self::MAX_UPLOAD_BYTES) {
            return true;
        }

        $limitText = $this->formatBytes(self::MAX_UPLOAD_BYTES);
        $actualText = $this->formatBytes($size);
        $errors[] = ucfirst($label) . ' melebihi batas aplikasi ' . $limitText . ' (ukuran file: ' . $actualText . ').';
        log_message('warning', '[Backdrop] Upload melebihi batas aplikasi. label={label}, size={size}, limit={limit}', [
            'label' => $label,
            'size' => $size,
            'limit' => self::MAX_UPLOAD_BYTES,
        ]);
        return false;
    }

    private function formatBytes(int $bytes): string
    {
        $mb = $bytes / (1024 * 1024);
        return rtrim(rtrim(number_format($mb, 2, '.', ''), '0'), '.') . ' MB';
    }

    private function getNextLogoName(string $ext): string
    {
        $ext = strtolower(trim($ext));
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
            $ext = 'png';
        }

        $existing = glob(self::BACKDROP_DIR . '/logo_*.*') ?: [];
        $max = 0;
        foreach ($existing as $path) {
            $name = basename($path);
            if (preg_match('/^logo_(\d+)\.[a-z0-9]+$/i', $name, $m) === 1) {
                $num = (int) ($m[1] ?? 0);
                if ($num > $max) {
                    $max = $num;
                }
            }
        }

        return 'logo_' . ($max + 1) . '.' . $ext;
    }

    private function getLogoOptions(): array
    {
        if (!is_dir(self::BACKDROP_DIR)) {
            return [];
        }

        $files = glob(self::BACKDROP_DIR . '/*.{png,jpg,jpeg,webp,svg}', GLOB_BRACE) ?: [];
        $options = [];
        foreach ($files as $filePath) {
            $name = basename($filePath);
            if (
                str_starts_with($name, 'template_')
                || str_starts_with($name, 'backdrop_upload')
                || $name === 'index.html'
            ) {
                continue;
            }
            $options[] = $name;
        }

        sort($options);
        return $options;
    }

    private function normalizeSelectedTemplate(string $selected, array $uploadedSlots = []): ?string
    {
        $trimmed = trim($selected);
        if (str_starts_with($trimmed, 'preset:')) {
            $presetKey = substr($trimmed, 7);
            return isset($this->getBuiltinPresets()[$presetKey]) ? ('preset:' . $presetKey) : null;
        }

        $selected = basename($trimmed);
        if ($selected === '') {
            return null;
        }

        if (preg_match('/^slot:(\d+)$/', $selected, $slotMatch) === 1) {
            $slot = (int) ($slotMatch[1] ?? 0);
            if ($slot <= 0) {
                return null;
            }
            if (isset($uploadedSlots[$slot]) && is_string($uploadedSlots[$slot]) && $uploadedSlots[$slot] !== '') {
                return (string) $uploadedSlots[$slot];
            }

            $candidates = array_merge(
                glob(self::BACKDROP_DIR . '/template_' . $slot . '_*.*') ?: [],
                glob(self::BACKDROP_DIR . '/template_' . $slot . '.*') ?: []
            );
            if ($candidates === []) {
                return null;
            }
            usort($candidates, static fn($a, $b) => (filemtime($b) ?: 0) <=> (filemtime($a) ?: 0));
            return basename((string) $candidates[0]);
        }

        if (preg_match('/^template_(\d+)\.[a-z0-9]+$/i', $selected, $matches) !== 1) {
            return is_file(self::BACKDROP_DIR . '/' . $selected) ? $selected : null;
        }

        $slot = (int) ($matches[1] ?? 0);
        if ($slot <= 0) {
            return null;
        }

        $candidates = glob(self::BACKDROP_DIR . '/template_' . $slot . '.*') ?: [];
        if ($candidates === []) {
            return null;
        }

        foreach (['png', 'jpg', 'jpeg', 'webp'] as $extPriority) {
            foreach ($candidates as $candidatePath) {
                $name = basename($candidatePath);
                $ext = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
                if ($ext === $extPriority) {
                    return $name;
                }
            }
        }

        return basename((string) $candidates[0]);
    }
}
