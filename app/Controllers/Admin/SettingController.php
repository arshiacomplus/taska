<?php
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        $app_settings = [];
        foreach ($settings as $setting) {
            $app_settings[$setting->setting_key] = $setting->setting_value;
        }
        $data = [ 'settings' => $app_settings ];
        $this->view('admin.settings.index', $data);
    }


    public function update()
    {
        $posted_settings = $_POST;

        if (!isset($posted_settings['registration_enabled'])) {
            $posted_settings['registration_enabled'] = '0';
        } else {
            $posted_settings['registration_enabled'] = '1';
        }

        if (!isset($posted_settings['enable_jalali_date'])) {
            $posted_settings['enable_jalali_date'] = '0';
        } else {
            $posted_settings['enable_jalali_date'] = '1';
        }

        foreach ($posted_settings as $key => $value) {
            $exists = Setting::find($key);
            if($exists) {
                Setting::update($key, ['setting_value' => $value]);
            } else {
                Setting::create(['setting_key' => $key, 'setting_value' => $value]);
            }
        }

        $_SESSION['flash_message'] = trans('settings_saved_successfully');
        header('Location: /admin/settings');
        exit();
    }
}