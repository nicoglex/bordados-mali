<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $pedido->nombre }}</h2>
            <a href="{{ auth()->user()->esAdmin() ? route('admin.pedidos.index') : route('pedidos.index') }}"
                class="text-sm text-gray-600">← Volver</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="flex justify-between">
                    <span class="font-semibold">Estado</span>
                    <span class="text-sm font-semibold {{ $pedido->estado === 'listo' ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ ucfirst($pedido->estado) }}
                    </span>
                </div>

                @if (auth()->user()->esAdmin())
                    <div class="text-sm text-gray-600">
                        Cliente: {{ $pedido->cliente->name }}
                        @if ($pedido->cliente->telefono)
                            ({{ $pedido->cliente->telefono }})
                        @endif
                    </div>
                @endif

                <div class="text-sm text-gray-600">
                    Entrega: {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'Sin fecha' }}
                </div>

                @if ($pedido->notas)
                    <div class="text-sm text-gray-600">Notas: {{ $pedido->notas }}</div>
                @endif

                <div>
                    <h3 class="font-semibold mb-2">Prendas</h3>
                    <ul class="list-disc list-inside text-sm text-gray-700">
                        @foreach ($pedido->tiposPrenda as $tipo)
                            <li>{{ $tipo->pivot->cantidad }} {{ $tipo->nombre }}</li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold mb-2">Logos</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($pedido->logos as $logo)
                            <div class="border rounded-md p-3">
                                @if ($logo->imagen)
                                    <img src="{{ asset('storage/' . $logo->imagen) }}" alt="{{ $logo->nombre }}"
                                        class="w-full h-40 object-contain rounded mb-2">
                                @endif
                                <div class="font-semibold text-sm">{{ $logo->nombre }}</div>
                                <div class="text-sm text-gray-600">Ubicación: {{ $logo->ubicacion }}</div>
                                @if ($logo->imagen)
                                    <a href="{{ asset('storage/' . $logo->imagen) }}" download
                                        class="text-sm text-blue-600">Descargar imagen</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>