<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UpgradePageSetting extends Model
{
    protected $table = 'upgrade_page_settings';
    protected $fillable = ['key', 'value'];

    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value)
    {
        return self::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function getFaqItems()
    {
        $faq = self::get('faq_items');
        return $faq ? json_decode($faq, true) : [];
    }

    public static function setFaqItems($items)
    {
        return self::set('faq_items', json_encode($items));
    }
}
