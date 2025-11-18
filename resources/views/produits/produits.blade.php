@extends('layouts.admin.app')

@section('title', 'Liste des produits')

@section('content')
<!-- Content Wrapper -->
<div class="container mt-5">

    <div class="card">
        <div class="card-header text-center">
            <h1>Liste des Produits</h1>
            <a href="{{ route('create') }}" class="btn btn-primary mt-3">Ajouter un produit</a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <table class="table table-bordered table-striped w-100 mx-auto">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Image</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Description</th>
                        <th scope="col">Prix</th>
                        <th scope="col">Quantité</th>
                        <th scope="col">Catégorie</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produits as $produit)
                        <tr>
                            <th scope="row">{{ $produit->id }}</th>
                            <td>
                                @if($produit->image)
                                    <img src="{{ asset('storage/' . $produit->image) }}" alt="Image" width="100">
                                @endif
                            </td>
                            <td>{{ Illuminate\Support\Str::limit($produit->nom, 20) }}</td>
                            <td>{{ Illuminate\Support\Str::limit($produit->description, 50) }}</td>
                            <td>{{ $produit->prix }}</td>
                            <td>{{ $produit->quantite }}</td>
                            <td>{{ $produit->catégorie }}</td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('detailProd' , $produit->id)}}" class="btn btn-info btn-sm"><i>Detail</i></a>
                                <a href="{{ route('edit', $produit->id) }}" class="btn btn-warning btn-sm">Update</a>
                                <form action="{{ route('produits.delete', $produit->id) }}" method="POST"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


        </div> <!-- End Card Body -->
    </div> <!-- End Card -->



    @include('layouts.admin.footer')

</div>
<!-- End of Content Wrapper -->
@endsection
