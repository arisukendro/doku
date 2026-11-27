<?php

namespace Modules\Backdrop\Models;

use CodeIgniter\Model;

class BackdropModel extends Model
{
    protected $table = 'backdrop';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'background', 'template',
        'line1', 'line2', 'line3', 'line4', 'line5', 'line6',
        'font1', 'font2', 'font3', 'font4', 'font5', 'font6',
        'size1', 'size2', 'size3', 'size4', 'size5', 'size6',
        'bold1', 'bold2', 'bold3', 'bold4', 'bold5', 'bold6',
        'italic1', 'italic2', 'italic3', 'italic4', 'italic5', 'italic6',
        'color1', 'color2', 'color3', 'color4', 'color5', 'color6',
        'outline_color1', 'outline_color2', 'outline_color3', 'outline_color4', 'outline_color5', 'outline_color6',
        'outline_size1', 'outline_size2', 'outline_size3', 'outline_size4', 'outline_size5', 'outline_size6',
        'line_height1', 'line_height2', 'line_height3', 'line_height4', 'line_height5', 'line_height6',
        'margin_top', 'margin1', 'margin2', 'margin3', 'margin4', 'margin5', 'margin6',
        'logo_left', 'logo_center', 'logo_right', 'logo_bottom',
        'logo_left_height', 'logo_center_height', 'logo_right_height', 'logo_bottom_height',
        'show_logo_left', 'show_logo_center', 'show_logo_right', 'show_logo_bottom',
        'logo_left_effect', 'logo_center_effect', 'logo_right_effect', 'logo_bottom_effect',
        'background_effect', 'background_overlay_color', 'background_overlay_opacity',
        'background_blur', 'background_brightness', 'background_contrast',
        'multi_background_enabled', 'multi_background_items', 'multi_background_interval', 'multi_background_transition',
        'text_effect', 'text_shadow_intensity',
        'text_effect1', 'text_effect2', 'text_effect3', 'text_effect4', 'text_effect5', 'text_effect6',
        'text_intensity1', 'text_intensity2', 'text_intensity3', 'text_intensity4', 'text_intensity5', 'text_intensity6',
    ];

    protected $useTimestamps = true;
    protected $returnType = 'array';
}
