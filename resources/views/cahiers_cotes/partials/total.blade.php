@if ($total['valeur'] === null)
    —
@else
    {{ number_format($total['valeur'], 2, ',', ' ') }}
    @if ($total['maximum'] !== null)
        / {{ number_format($total['maximum'], 2, ',', ' ') }}
    @endif
    <span class="statut">{{ $total['complet'] ? 'Définitif' : 'Provisoire' }}</span>
@endif
