@extends('layouts.app')

@section('title')
Mes notifications - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Mon compte</p>
            <h1 class="h2 mb-2">Mes notifications</h1>
            <p class="text-secondary mb-0">Alertes personnelles liées à votre espace de travail.</p>
        </div>

        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            @method('PATCH')
            <button class="btn btn-outline-primary" type="submit">Tout marquer comme lu</button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <section class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @forelse ($notifications as $notification)
                    @php
                        $level = $notification->data['level'] ?? 'info';
                        $badgeClass = match ($level) {
                            'danger' => 'text-bg-danger',
                            'warning' => 'text-bg-warning',
                            'success' => 'text-bg-success',
                            default => 'text-bg-info',
                        };
                    @endphp
                    <div class="list-group-item p-4 {{ $notification->read_at ? '' : 'bg-light' }}">
                        <div class="d-flex flex-wrap justify-content-between gap-3">
                            <div>
                                <span class="badge {{ $badgeClass }} mb-2">
                                    {{ $notification->data['title'] ?? 'Notification' }}
                                </span>
                                <p class="mb-1">{{ $notification->data['message'] ?? '' }}</p>
                                <small class="text-secondary">{{ $notification->created_at->format('d/m/Y H:i') }}</small>
                            </div>

                            @if (! $notification->read_at)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-secondary" type="submit">Marquer comme lu</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-secondary">Aucune notification.</div>
                @endforelse
            </div>
            <div class="p-3">
                {{ $notifications->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
