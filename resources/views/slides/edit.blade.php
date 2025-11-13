@extends('layouts.admin.app')

@section('title', 'Modifier un slide')

@section('content')
<div class="container mt-4">
    <h1>Modifier le slide</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('slides.update', $slide->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Title 1</label>
            <input type="text" name="title1" class="form-control" value="{{ old('title1', $slide->title1) }}">
        </div>
        <div class="mb-3">
            <label>Title 2</label>
            <input type="text" name="title2" class="form-control" value="{{ old('title2', $slide->title2) }}">
        </div>
        <div class="mb-3">
            <label>Title 3</label>
            <input type="text" name="title3" class="form-control" value="{{ old('title3', $slide->title3) }}">
        </div>
        <div class="mb-3">
            <label>Text Button</label>
            <input type="text" name="text_lien" class="form-control" value="{{ old('text_lien',$slide->text_lien) }}">
        </div>
        <div class="mb-3">
            <label>Lien</label>
            <input type="text" name="lien" class="form-control" value="{{ old('lien', $slide->lien) }}">
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="img" class="form-control">
            @if($slide->img)
                <img src="{{ asset('storage/' . $slide->img) }}" alt="Image" width="120" class="mt-2">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
