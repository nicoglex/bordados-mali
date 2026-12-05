<?php

namespace App\Http\Controllers;

use App\Models\Pedido;

class AdminPedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('cliente', 'tiposPrenda', 'logos')
            ->latest()
            ->get();

        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function marcarListo(Pedido $pedido)
    {
        $pedido->update(['estado' => 'listo']);

        return back()->with('status', 'Pedido marcado como listo.');
    }

}