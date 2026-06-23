<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartNumber extends Model
{
    use HasFactory;

    protected $table = 'part_numbers';
    protected $guarded = ['id']; // Semua field bisa diisi massal kecuali ID

    // Relasi ke Incoming Material (induk)
    public function incomingMaterial()
    {
        return $this->belongsTo(IncomingMaterial::class, 'incoming_material_id');
    }
}