<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Mail\PedidoListo;
use Illuminate\Support\Facades\Mail;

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

        $pedido->load('cliente', 'tiposPrenda', 'logos');

        Mail::to($pedido->cliente->email)->send(new PedidoListo($pedido));

        return back()->with('status', 'Pedido marcado como listo y correo enviado al cliente.');
    }

}