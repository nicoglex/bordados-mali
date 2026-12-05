<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Logo extends Model
{
    use HasFactory;

    protected $fillable = ['pedido_id', 'nombre', 'imagen', 'ubicacion'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}
