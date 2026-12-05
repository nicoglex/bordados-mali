<x-mail::message>
# ¡Hola {{ $pedido->cliente->name }}!

Tu pedido **{{ $pedido->nombre }}** ya está listo para recoger en Bordados Mali.

<x-mail::panel>
@foreach ($pedido->tiposPrenda as $tipo)
- {{ $tipo->pivot->cantidad }} {{ $tipo->nombre }}
@endforeach
</x-mail::panel>

Logos bordados: {{ $pedido->logos->count() }}

<x-mail::button :url="route('pedidos.show', $pedido)">
Ver mi pedido
</x-mail::button>

Gracias por tu confianza,<br>
Bordados Mali
</x-mail::message>