@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">Mes Commandes</h1>

    @if($commandes->count())
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($commandes as $commande)
                    <tr>
                        <td>{{ $commande->id }}</td>
                        <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ number_format($commande->total, 0, ',', ' ') }} FCFA</td>
                        <td>{{ ucfirst($commande->status) }}</td>
                        <td>
                            <a href="{{ route('commandes.show', $commande->id) }}" class="btn btn-info btn-sm">
                                Voir Détails
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-center">Vous n'avez aucune commande.</p>
    @endif
</div>
@endsection
