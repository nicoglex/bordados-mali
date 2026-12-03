<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPrenda extends Model
{
    protected $table = 'tipos_prenda';

    protected $fillable = ['nombre'];

    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class, 'pedido_tipo_prenda')
            ->withPivot('cantidad')
            ->withTimestamps();
    }
}
