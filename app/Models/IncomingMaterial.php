<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomingMaterial extends Model
{
    use HasFactory;

    protected $table = 'incoming_materials';
    protected $guarded = ['id'];

    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function partNumbers()
    {
        return $this->hasMany(PartNumber::class, 'incoming_material_id');
    }
}