@props(['pedido', 'mostrarCliente' => false])

<div class="border-b py-4 last:border-0">
    <div class="flex justify-between">
        <span class="font-semibold">{{ $pedido->nombre }}</span>
        <span class="text-sm font-semibold {{ $pedido->estado === 'listo' ? 'text-green-600' : 'text-yellow-600' }}">
            {{ ucfirst($pedido->estado) }}
        </span>
    </div>

    @if ($mostrarCliente)
        <div class="text-sm text-gray-600">
            Cliente: {{ $pedido->cliente->name }}
            @if ($pedido->cliente->telefono)
                ({{ $pedido->cliente->telefono }})
            @endif
        </div>
    @endif

    <div class="text-sm text-gray-600">
        {{ $pedido->tiposPrenda->map(fn ($t) => $t->pivot->cantidad . ' ' . $t->nombre)->join(', ') }}
    </div>

    <div class="text-sm text-gray-500">
        Entrega: {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'Sin fecha' }}
    </div>

    @if ($pedido->notas)
        <div class="text-sm text-gray-500">Notas: {{ $pedido->notas }}</div>
    @endif

    <div class="mt-2 flex items-center gap-2">
        <span class="text-sm text-gray-500">Logos: {{ $pedido->logos->count() }}</span>
        @foreach ($pedido->logos as $logo)
            @if ($logo->imagen)
                <img src="{{ asset('storage/' . $logo->imagen) }}" alt="{{ $logo->nombre }}"
                    title="{{ $logo->nombre }} ({{ $logo->ubicacion }})"
                    class="h-12 w-12 object-cover rounded border">
            @endif
        @endforeach
    </div>

    {{-- Aquí entran los botones que cambian en cada vista --}}
    <div class="mt-3 flex items-center gap-4">
        {{ $slot }}
    </div>
</div>