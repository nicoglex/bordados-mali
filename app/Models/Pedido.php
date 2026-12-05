<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pedido extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'nombre', 'estado', 'fecha_entrega', 'notas',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'date',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tiposPrenda()
    {
        return $this->belongsToMany(TipoPrenda::class, 'pedido_tipo_prenda')
            ->withPivot('cantidad')
            ->withTimestamps();
    }

    public function logos()
    {
        return $this->hasMany(Logo::class);
    }
}
