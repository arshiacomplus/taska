<?php
namespace App\Models;
use App\Core\Model;

class Setting extends Model
{
    protected static $table = 'settings';
    protected static $primaryKey = 'setting_key';

    public static function get($key, $default = null)
    {
        $setting = self::find($key);
        return $setting ? $setting->setting_value : $default;
    }
}