@if ($total['valeur'] === null)
    —
@else
    {{ number_format($total['valeur'], 2, ',', ' ') }}
@endif
