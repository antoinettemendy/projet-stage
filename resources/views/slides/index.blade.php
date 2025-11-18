@extends('layouts.admin.app')

@section('title', 'Liste Slide')

@section('content')
<div class="container mt-4">
    <h1>Liste des slides</h1>

    <a href="{{ route('slides.create') }}" class="btn btn-primary mb-3">Ajouter un slide</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title1</th>
                <th>Title2</th>
                <th>Title3</th>
                <th>Lien</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($slides as $slide)
            <tr>
                <td>{{ $slide->id }}</td>
                <td>
                    @if($slide->img)
                        <img src="{{ asset('storage/' . $slide->img) }}" alt="Image" width="100">
                    @endif
                </td>
                <td>{{ $slide->title1 }}</td>
                <td>{{ $slide->title2 }}</td>
                <td>{{ $slide->title3 }}</td>
                <td>{{ $slide->lien }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('slides.edit', $slide->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('slides.destroy', $slide->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Voulez-vous vraiment supprimer ce slide ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
