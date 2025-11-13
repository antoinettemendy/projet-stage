@extends('layouts.admin.app')

@section('content')
<div class="container">
    <h2>Modifier La Marque</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{route('brands.update', $brand->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom" class="form-label">Nom de la marque</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{$brand->nom }}" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Logo / Image</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{$brand->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
</div>
@endsection
