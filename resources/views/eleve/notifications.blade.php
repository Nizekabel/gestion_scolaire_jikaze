@extends('layouts.app')

@section('title')
Mes notifications - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace élève</p>
        <h1 class="h2 mb-2">Mes notifications</h1>
        <p class="text-secondary mb-0">Alertes personnelles liées à vos résultats scolaires.</p>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @forelse ($notifications as $notification)
                    <div class="list-group-item p-4 {{ $notification->read_at ? '' : 'bg-light' }}">
                        <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                        <p class="mb-1">{{ $notification->data['message'] ?? '' }}</p>
                        <small class="text-secondary">{{ $notification->created_at->format('d/m/Y H:i') }}</small>

                        @if (! $notification->read_at)
                            <form
                                class="mt-2"
                                method="POST"
                                action="{{ route('eleve.notifications.read', $notification->id) }}"
                            >
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Marquer comme lu</button>
                            </form>
                        @endif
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
