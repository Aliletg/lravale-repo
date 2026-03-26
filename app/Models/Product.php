<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'precio',
        'impuesto'
    ];

    protected $appends = ['precio_final'];

    public function getPrecioFinalAttribute()
    {
        $montoImpuesto = $this->precio * ($this->impuesto / 100);
        return round($this->precio + $montoImpuesto, 2);
    }
}