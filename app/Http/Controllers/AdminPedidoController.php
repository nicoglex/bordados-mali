<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Support\Facades\Storage;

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

    public function destroy(Pedido $pedido)
    {
        // Borra primero las imágenes de los logos
        foreach ($pedido->logos as $logo) {
            if ($logo->imagen) {
                Storage::disk('public')->delete($logo->imagen);
            }
        }

        $pedido->delete();

        return back()->with('status', 'Pedido eliminado.');
    }
}