<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomingForm extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    
    // Relasi ke Part Numbers
    public function partNumbers()
    {
        // Pastikan migration part_numbers kamu nanti kolomnya menggunakan 'incoming_form_id'
        return $this->hasMany(PartNumber::class, 'incoming_form_id');
    }
}