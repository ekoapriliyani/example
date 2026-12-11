<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MechanicalTestStandard extends Model
{
    protected $fillable = [
        'standard_tensile',
        'standard_coatingweight',
        'standard_puntir',
    ];

    /**
     * Ambil baris setting standard global (dibuat otomatis bila belum ada).
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }
}
