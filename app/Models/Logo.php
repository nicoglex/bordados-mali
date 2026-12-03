<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logo extends Model
{
    protected $fillable = ['pedido_id', 'nombre', 'imagen', 'ubicacion'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}
