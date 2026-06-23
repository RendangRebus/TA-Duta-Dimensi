<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materials';

    protected $fillable = [
        'material_name',
        'dimensi',
        'thk',
        'diameter',
        'satuan_ukur',
    ];

    protected $casts = [
        'thk'      => 'float',
        'diameter' => 'float',
    ];

    // ── Scope: search by material_name ──────────────────────────
    public function scopeSearch($query, $keyword)
    {
        return $query->where('material_name', 'like', '%' . $keyword . '%');
    }
}