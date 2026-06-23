<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SplitMaterial extends Model
{
    use HasFactory;

    protected $table = 'split_materials';

    // Mengizinkan semua kolom diisi massal
    protected $guarded = ['id']; 

    // Relasi balik ke Incoming Material
    public function incomingMaterial()
    {
        return $this->belongsTo(IncomingMaterial::class, 'incoming_material_id');
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}