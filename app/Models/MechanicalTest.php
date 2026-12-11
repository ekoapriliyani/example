<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MechanicalTest extends Model
{
    protected $fillable = [
        'incoming_bahan_baku_id',
        'user_id',
        'nomor_koil',
        'hasil_tensile',
        'hasil_coatingweight',
        'hasil_lilit',
        'hasil_puntir',
        'standard_tensile',
        'standard_coatingweight',
        'standard_puntir',
        'status',
        'description1',
        'description2',
        'lot_number',
        'files',
    ];

    protected $casts = [
        'files' => 'array',
    ];

    public function incomingBahanBaku()
    {
        return $this->belongsTo(IncomingBahanBaku::class, 'incoming_bahan_baku_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
