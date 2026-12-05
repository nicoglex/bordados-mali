<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoPrenda extends Model
{
    use HasFactory;

    protected $table = 'tipos_prenda';

    protected $fillable = ['nombre'];

    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class, 'pedido_tipo_prenda')
            ->withPivot('cantidad')
            ->withTimestamps();
    }
}
