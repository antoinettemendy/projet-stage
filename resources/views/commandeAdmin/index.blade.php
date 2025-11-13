@extends('layouts.admin.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">Toutes les Commandes</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commandes as $commande)
                <tr>
                    <td>{{ $commande->id }}</td>
                    <td>{{ $commande->client ?? 'Utilisateur' }}</td>
                    <td>{{ number_format($commande->total, 0, ',', ' ') }} FCFA</td>
                    <td>{{ ucfirst($commande->status) }}</td>
                    <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.commandes.show', $commande->id) }}" class="btn btn-info btn-sm">Détails</a>

                        <form action="{{ route('admin.commandes.destroy', $commande->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette commande ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>

                        <form action="{{ route('admin.commandes.updateStatus', $commande->id) }}" method="POST" class="d-inline">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                @foreach(['en_attente','traitement','livrée','annulée'] as $status)
                                    <option value="{{ $status }}" {{ $commande->status == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
