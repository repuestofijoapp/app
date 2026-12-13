<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getBool($key, $default = false)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? (bool) $setting->value : $default;
    }

    public static function setBool($key, $value)
    {
        self::updateOrCreate(['key' => $key], ['value' => $value ? '1' : '0']);
    }

    /**
     * Retrieve the list of disabled vehicle makes (all uppercase).
     */
    public static function getDisabledMakes(): array
    {
        return Cache::remember('disabled_vehicle_makes', 3600, function () {
            $setting = self::where('key', 'disabled_vehicle_makes')->first();
            if (!$setting || empty($setting->value)) {
                return [];
            }
            $decoded = json_decode($setting->value, true);
            return is_array($decoded) ? array_values(array_unique(array_filter(array_map('strtoupper', array_map('trim', $decoded))))) : [];
        });
    }

    /**
     * Set the list of disabled vehicle makes and clear public search caches.
     */
    public static function setDisabledMakes(array $makes): void
    {
        $normalized = array_values(array_unique(array_filter(array_map('strtoupper', array_map('trim', $makes)))));
        self::updateOrCreate(
            ['key' => 'disabled_vehicle_makes'],
            ['value' => json_encode($normalized)]
        );

        Cache::forget('disabled_vehicle_makes');
        Cache::forget('brands_with_products');
        Cache::forget('all_makes_names');
    }

    /**
     * Get a generic string setting value.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a generic string setting value.
     */
    public static function set(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Default 4 category cards for the 2x2 Home grid.
     */
    public static function defaultHomeCategoryCards(): array
    {
        return [
            [
                'title' => 'LUBRICANTES',
                'subtitle' => 'Aceites de motor, ATF/CVT, caja y fluidos ROWE',
                'category_id' => 61,
                'image_path' => 'images/categorias/Aceites_liquidos.png',
                'enabled' => true,
            ],
            [
                'title' => 'PISTONES DE MOTOR',
                'subtitle' => 'Pistones estándar y sobremedida para todo motor',
                'category_id' => 2,
                'image_path' => 'images/categorias/Motor.png',
                'enabled' => true,
            ],
            [
                'title' => 'ANILLOS DE PISTÓN',
                'subtitle' => 'Anillos cromados STD / 025 / 050 de alta duración',
                'category_id' => 3,
                'image_path' => 'images/categorias/Kits_reparacion.png',
                'enabled' => true,
            ],
            [
                'title' => 'METALES DE MOTOR',
                'subtitle' => 'Biela, bancada, levas, separadores y bocinas',
                'category_id' => 53,
                'image_path' => 'images/categorias/Rodamientos.png',
                'enabled' => true,
            ],
        ];
    }

    public static function getHomeCategoryCards(): array
    {
        return Cache::remember('home_category_cards', 3600, function () {
            $setting = self::where('key', 'home_category_cards')->first();
            $defaults = self::defaultHomeCategoryCards();
            if (!$setting || empty($setting->value)) {
                return $defaults;
            }
            $decoded = json_decode($setting->value, true);
            if (!is_array($decoded) || count($decoded) === 0) {
                return $defaults;
            }
            foreach ($defaults as $idx => $def) {
                if (!isset($decoded[$idx])) {
                    $decoded[$idx] = $def;
                } else {
                    $decoded[$idx] = array_merge($def, $decoded[$idx]);
                }
            }
            return array_slice($decoded, 0, 4);
        });
    }

    public static function setHomeCategoryCards(array $cards): void
    {
        self::updateOrCreate(
            ['key' => 'home_category_cards'],
            ['value' => json_encode(array_values(array_slice($cards, 0, 4)))]
        );
        Cache::forget('home_category_cards');
    }

    /**
     * Check if a specific make is disabled.
     */
    public static function isMakeDisabled(?string $make): bool
    {
        if (empty($make)) {
            return false;
        }
        $disabled = self::getDisabledMakes();
        return in_array(strtoupper(trim($make)), $disabled, true);
    }
}

