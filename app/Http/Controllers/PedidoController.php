<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoPrenda;

class PedidoController extends Controller
{
        public function index()
    {
        $pedidos = auth()->user()->pedidos()
            ->with('tiposPrenda', 'logos')
            ->latest()
            ->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $tipos = TipoPrenda::orderBy('nombre')->get();

        return view('pedidos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_entrega' => ['nullable', 'date', 'after_or_equal:today'],
            'notas' => ['nullable', 'string', 'max:1000'],
            'prendas' => ['required', 'array'],
            'prendas.*' => ['nullable', 'integer', 'min:0'],
            'logos' => ['required', 'array', 'min:1'],
            'logos.*.nombre' => ['required', 'string', 'max:255'],
            'logos.*.ubicacion' => ['required', 'string', 'max:255'],
            'logos.*.imagen' => ['nullable', 'image', 'max:2048'], 
        ]);

        // Nos quedamos solo con las prendas que tienen cantidad mayor a 0
        $prendas = collect($datos['prendas'])->filter(fn ($cantidad) => $cantidad > 0);

        if ($prendas->isEmpty()) {
            return back()
                ->withErrors(['prendas' => 'Agrega al menos una prenda.'])
                ->withInput();
        }

        $pedido = auth()->user()->pedidos()->create([
            'nombre' => $datos['nombre'],
            'fecha_entrega' => $datos['fecha_entrega'] ?? null,
            'notas' => $datos['notas'] ?? null,
        ]);

        // Guarda en la pivote: tipo_prenda_id => ['cantidad' => n]
        $pedido->tiposPrenda()->sync(
            $prendas->map(fn ($cantidad) => ['cantidad' => $cantidad])->all()
        );

        foreach ($datos['logos'] as $logo) {
            $ruta = isset($logo['imagen'])
                ? $logo['imagen']->store('logos', 'public')
                : null;

            $pedido->logos()->create([
                'nombre' => $logo['nombre'],
                'ubicacion' => $logo['ubicacion'],
                'imagen' => $ruta,
            ]);
        }

        return redirect()->route('pedidos.index')
            ->with('status', 'Pedido registrado correctamente.');
    }
}
