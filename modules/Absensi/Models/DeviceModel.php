<?php
namespace Modules\Absensi\Models;
use CodeIgniter\Model;

class DeviceModel extends Model
{
    protected $table = 'pegawai_device';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'pegawai_id','device_id','device_token_hash','user_agent','platform',
        'browser','device_memory','cpu_core','touch_points',
        'screen_width','screen_height','ip_register','ip_last',
        'status','created_at','updated_at','last_used_at'
    ];


}
