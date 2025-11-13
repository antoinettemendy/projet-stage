@extends('layouts.admin.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Liste des brands</h1>

    <form method="GET" action="{{ route('brands.index') }}" class="mb-3">
        <div class="input-group" style="max-width: 400px;">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Rechercher...">
            <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
        </div>
    </form>

    <a href="{{ route('brands.create') }}" class="btn btn-primary mb-3">Ajouter un brand</a>

    @if($brands->count())
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brands as $brand)
                    <tr>
                        <td>{{ $brand->id }}</td>
                        <td>{{ $brand->nom }}</td>
                        <td>{{ $brand->slug }}</td>
                        <td style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            {{ $brand->description }}
                        </td>
                        <td>{{ $brand->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{route('brands.edit', $brand->id)}}" class="btn btn-sm btn-primary">Update</a>

                        <form action="{{ route('brands.delete', $brand->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette marque ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">delete</button>
                        </form>


                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $brands->links() }} {{-- pagination --}}
    @else
        <div class="alert alert-info">Aucun brand trouvé.</div>
    @endif
</div>
@endsection
