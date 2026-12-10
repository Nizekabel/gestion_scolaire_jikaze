@props([
    'title',
    'items',
    'description' => null,
    'emptyMessage' => 'Aucune donnée disponible pour cette période.',
])

<section {{ $attributes->merge(['class' => 'card border-0 shadow-sm h-100']) }}>
    <div class="card-header bg-white border-0 pt-4 px-4">
        <h3 class="h6 fw-bold mb-0">{{ $title }}</h3>
        @if ($description)
            <p class="small text-secondary mt-2 mb-0">{{ $description }}</p>
        @endif
    </div>

    @if (count($items))
        <div class="card-body pt-2">
            <ul class="list-unstyled mb-0">
                @foreach ($items as $item)
                    <li class="mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-1">
                            <span class="text-break">{{ $item['label'] }}</span>
                            <span class="text-nowrap text-end">
                                <strong>{{ number_format($item['total'], 0, ',', ' ') }}</strong>
                                <span class="small text-secondary">({{ number_format($item['part'], 1, ',', ' ') }} %)</span>
                            </span>
                        </div>
                        <div class="progress" style="height: .55rem;" aria-hidden="true">
                            <div class="progress-bar bg-primary" style="width: {{ $item['largeur'] }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="card-body pt-2">
            <p class="alert alert-light border text-secondary mb-0" role="status">{{ $emptyMessage }}</p>
        </div>
    @endif
</section>
