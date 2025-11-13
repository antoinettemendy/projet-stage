@extends('layouts.admin.app')

@section('title', 'Liste des categories')

@section('content')
    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <div class="container mt-5">
            <h1>Modification Categorie</h1><hr>
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>⚠️ Erreur :</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

             <form  class="form-group" action="{{route('categories.update',$categorie->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">

                    <div class="mb-1">
                  <label for="nom"> <strong>Nom du categorie :</strong> </label> <br>
                  <input type="text" class="form-control"id="nom" name="nom"formplaceholder="Ex: Chaussures en cuir" value="{{$categorie->nom}}">
                </div>  <br>


                <a href="produits" ><button type="submit">Modifier</button> </a>

        </div>
              </form>
        </div>

        @include('.layouts.admin.footer')


    </div>
    <!-- End of Content Wrapper -->

@endsection