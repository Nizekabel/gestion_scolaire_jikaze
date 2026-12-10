@if ($maximum === null)
    —
@else
    {{ number_format($maximum, 2, ',', ' ') }}
@endif
