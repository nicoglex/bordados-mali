<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\TipoPrenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        // Solo el admin ve la lista de clientes
        $clientes = auth()->user()->esAdmin()
            ? User::where('rol', 'cliente')->orderBy('name')->get()
            : null;

        return view('pedidos.create', compact('tipos', 'clientes'));
    }

    public function store(Request $request)
    {
        $esAdmin = auth()->user()->esAdmin();

        $reglas = [
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_entrega' => ['nullable', 'date', 'after_or_equal:today'],
            'notas' => ['nullable', 'string', 'max:1000'],
            'prendas' => ['required', 'array'],
            'prendas.*' => ['nullable', 'integer', 'min:0'],
            'logos' => ['required', 'array', 'min:1'],
            'logos.*.nombre' => ['required', 'string', 'max:255'],
            'logos.*.ubicacion' => ['required', 'string', 'max:255'],
            'logos.*.imagen' => ['nullable', 'image', 'max:2048'],
        ];

        if ($esAdmin) {
            $reglas['cliente_id'] = ['nullable', 'exists:users,id'];
            $reglas['cliente_nuevo_nombre'] = ['required_without:cliente_id', 'nullable', 'string', 'max:255'];
            $reglas['cliente_nuevo_email'] = ['required_without:cliente_id', 'nullable', 'email', 'max:255', 'unique:users,email'];
            $reglas['cliente_nuevo_telefono'] = ['nullable', 'string', 'max:20'];
        }

        $datos = $request->validate($reglas);

        // Nos quedamos solo con las prendas que tienen cantidad mayor a 0
        $prendas = collect($datos['prendas'])->filter(fn ($cantidad) => $cantidad > 0);

        if ($prendas->isEmpty()) {
            return back()
                ->withErrors(['prendas' => 'Agrega al menos una prenda.'])
                ->withInput();
        }

        // ¿A nombre de quién va el pedido?
        if ($esAdmin) {
            if (! empty($datos['cliente_id'])) {
                $cliente = User::findOrFail($datos['cliente_id']);
            } else {
                $cliente = User::create([
                    'name' => $datos['cliente_nuevo_nombre'],
                    'email' => $datos['cliente_nuevo_email'],
                    'telefono' => $datos['cliente_nuevo_telefono'] ?? null,
                    'password' => Hash::make(Str::random(16)),
                ]);
            }
        } else {
            $cliente = auth()->user();
        }

        $pedido = $cliente->pedidos()->create([
            'nombre' => $datos['nombre'],
            'fecha_entrega' => $datos['fecha_entrega'] ?? null,
            'notas' => $datos['notas'] ?? null,
        ]);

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

        return redirect()
            ->route($esAdmin ? 'admin.pedidos.index' : 'pedidos.index')
            ->with('status', 'Pedido registrado correctamente.');
    }

    public function edit(Pedido $pedido)
    {
        abort_unless($pedido->user_id === auth()->id(), 403);
        abort_if($pedido->estado === 'listo', 403, 'Este pedido ya está listo y no se puede modificar.');

        $pedido->load('tiposPrenda', 'logos');
        $tipos = TipoPrenda::orderBy('nombre')->get();
        $cantidades = $pedido->tiposPrenda->pluck('pivot.cantidad', 'id');

        return view('pedidos.edit', compact('pedido', 'tipos', 'cantidades'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        abort_unless($pedido->user_id === auth()->id(), 403);
        abort_if($pedido->estado === 'listo', 403, 'Este pedido ya está listo y no se puede modificar.');

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_entrega' => ['nullable', 'date'],
            'notas' => ['nullable', 'string', 'max:1000'],
            'prendas' => ['required', 'array'],
            'prendas.*' => ['nullable', 'integer', 'min:0'],
            'logos' => ['required', 'array', 'min:1'],
            'logos.*.nombre' => ['required', 'string', 'max:255'],
            'logos.*.ubicacion' => ['required', 'string', 'max:255'],
            'logos.*.imagen' => ['nullable', 'image', 'max:2048'],
            'logos.*.eliminar' => ['nullable', 'boolean'],
        ]);

        $prendas = collect($datos['prendas'])->filter(fn ($cantidad) => $cantidad > 0);

        if ($prendas->isEmpty()) {
            return back()
                ->withErrors(['prendas' => 'Agrega al menos una prenda.'])
                ->withInput();
        }

        // Debe quedar al menos un logo
        $pedido->load('logos');
        $quedan = $pedido->logos
            ->filter(fn ($logo) => empty($datos['logos'][$logo->id]['eliminar']))
            ->count();

        if ($quedan === 0) {
            return back()
                ->withErrors(['logos' => 'El pedido debe tener al menos un logo.'])
                ->withInput();
        }

        $pedido->update([
            'nombre' => $datos['nombre'],
            'fecha_entrega' => $datos['fecha_entrega'] ?? null,
            'notas' => $datos['notas'] ?? null,
        ]);

        $pedido->tiposPrenda()->sync(
            $prendas->map(fn ($cantidad) => ['cantidad' => $cantidad])->all()
        );

        foreach ($pedido->logos as $logo) {
            $d = $datos['logos'][$logo->id] ?? null;

            if (! $d) {
                continue;
            }

            // Si marcó "quitar", borramos el logo y su imagen
            if (! empty($d['eliminar'])) {
                if ($logo->imagen) {
                    Storage::disk('public')->delete($logo->imagen);
                }
                $logo->delete();
                continue;
            }

            $cambios = [
                'nombre' => $d['nombre'],
                'ubicacion' => $d['ubicacion'],
            ];

            // Si subió una imagen nueva, reemplazamos la anterior
            if (isset($d['imagen'])) {
                if ($logo->imagen) {
                    Storage::disk('public')->delete($logo->imagen);
                }
                $cambios['imagen'] = $d['imagen']->store('logos', 'public');
            }

            $logo->update($cambios);
        }

        return redirect()->route('pedidos.index')
            ->with('status', 'Pedido actualizado correctamente.');
    }

    public function show(Pedido $pedido)
    {
        abort_unless(
            $pedido->user_id === auth()->id() || auth()->user()->esAdmin(),
            403
        );

        $pedido->load('cliente', 'tiposPrenda', 'logos');

        return view('pedidos.show', compact('pedido'));
    }

    public function destroy(Pedido $pedido)
    {
        abort_unless(auth()->user()->esAdmin(), 403);

        // Borrado lógico: el registro y sus imágenes se conservan en la base
        $pedido->delete();

        return redirect()->route('admin.pedidos.index')
            ->with('status', 'Pedido eliminado.');
    }

}
