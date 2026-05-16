<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Modèle AppSetting – Paramètre global de l'application.
 *
 * Pattern Repository avec cache pour éviter N+1 requêtes.
 * Principe SRP : toute la logique d'accès aux settings est ici.
 *
 * @property int    $id
 * @property string $key
 * @property string $value
 * @property string $type   string | integer | boolean | file
 * @property string $label
 * @property string $group  general | threshold
 */
class AppSetting extends Model
{
    public const DEFAULT_TEACHER_GRADES = ['Assistant', 'Maitre-Assistant', 'Professeur'];
    public const DEFAULT_TEACHER_STATUSES = ['Permanent', 'Vacataire'];
    public const DEFAULT_TEACHER_DEPARTMENTS = ['Informatique', 'Sciences et technologies', 'Pedagogie numerique'];

    protected $fillable = ['key', 'value', 'type', 'label', 'group'];

    /** Durée du cache (5 minutes). */
    private const CACHE_TTL = 300;

    private const CACHE_KEY = 'app_settings_all';

    // ── Accesseurs typés ──────────────────────────────────────────────────

    /** Retourne la valeur castée selon le type. */
    public function getCastedValueAttribute(): mixed
    {
        return match ($this->type) {
            'integer' => (int) $this->value,
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            default   => $this->value,
        };
    }

    // ── API statique (DRY) ────────────────────────────────────────────────

    /**
     * Retourne la valeur d'un setting par clé.
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = self::getAllCached();
        $setting  = $settings->firstWhere('key', $key);

        if (! $setting) {
            return $default;
        }

        return $setting->casted_value ?? $default;
    }

    /**
     * Retourne une liste paramétrée depuis une valeur multi-lignes ou séparée par virgules.
     *
     * @param array<int, string> $default
     * @return array<int, string>
     */
    public static function getList(string $key, array $default = []): array
    {
        $value = (string) self::get($key, implode("\n", $default));

        $items = preg_split('/[\r\n,;]+/', $value) ?: [];

        $items = array_values(array_unique(array_filter(array_map(
            fn ($item) => trim($item),
            $items
        ))));

        return $items ?: $default;
    }

    /**
     * Met à jour ou crée un setting.
     */
    public static function set(string $key, mixed $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Retourne tous les settings groupés, avec cache.
     */
    public static function getAllCached()
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => self::all());
    }

    /**
     * Invalide le cache (appelé après sauvegarde).
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Retourne un tableau associatif clé → valeur castée.
     * Nommé toAssoc() pour ne pas entrer en conflit avec Model::toArray().
     *
     * @return array<string, mixed>
     */
    public static function toAssoc(): array
    {
        return self::getAllCached()
                   ->pluck('casted_value', 'key')
                   ->toArray();
    }
}
