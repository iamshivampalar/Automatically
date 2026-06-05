<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'description',
    ];

    public function scopeByGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    public function getTypedValueAttribute()
    {
        return match ($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $this->value,
            'json' => json_decode($this->value, true),
            default => $this->value,
        };
    }

    public static function get(string $group, string $key, $default = null)
    {
        $setting = static::where('group', $group)->where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return $setting->typed_value;
    }

    public static function set(string $group, string $key, $value, string $type = 'string'): static
    {
        $storeValue = $type === 'json' ? json_encode($value) : (string) $value;

        return static::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => $storeValue, 'type' => $type]
        );
    }
}
