
@extends('layouts.admin.app')

@section('title', 'Liste des categories')

@section('content')
    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
    <div class="container mt-5">
    <div class="card-header h1 text-center">
    Liste des Categories
    <a href="{{ route('categories.create') }}"
    class="btn btn-primary">
     <i class="fa fa-plus me-1"></i> Ajouter une catégorie
</a>

    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
    @endif
    <table class="table table-bordered table-striped w-75 mx-auto">
    <thead>
        <div class="mb-4">
      <tr>
        <th>ID</th>
        <th>Nom:</th>
        <th>Action:</th>
      </tr>
        </div>
    </thead>
    <tbody>

        @foreach ($categories as $categorie)
            <tr>
                <td>{{$categorie->id}}</td>
                <td>{{$categorie->nom}}</td>
                <td class="d-flex gap-1">
                    <a href="" class="btn btn-info"><i>Detail</i></a>
                    <a href="{{route('categories.edit',$categorie->id)}}" class="btn btn-warning">Update</a>
                    <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fa fa-trash mx-1"></i>delete</button>
                    </form>
                </td>
            </tr>
         @endforeach
    </tbody>
</table>
</div>

@include('layouts.admin.footer')


</div>
<!-- End of Content Wrapper -->

@endsection