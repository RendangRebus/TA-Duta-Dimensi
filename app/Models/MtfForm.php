<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtfForm extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Method untuk mengecek apakah PE Number ATAU No Drawing sudah pernah diinput
    public static function checkDuplicate($peNumber, $noDrawing)
    {
        return self::where(function($query) use ($peNumber, $noDrawing) {
            if (!empty($peNumber)) {
                $query->orWhere('pe_number', $peNumber);
            }
            if (!empty($noDrawing)) {
                $query->orWhere('no_drawing', $noDrawing);
            }
        })->exists();
    }

    public function partNumber()
    {
        return $this->belongsTo(PartNumber::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}