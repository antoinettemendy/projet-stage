@extends('layouts.admin.app')

@section('title', 'Ajouter un slide')

@section('content')
<div class="container mt-4">
    <h1>Ajouter un slide</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('slides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title 1</label>
            <input type="text" name="title1" class="form-control" value="{{ old('title1') }}">
        </div>
        <div class="mb-3">
            <label>Title 2</label>
            <input type="text" name="title2" class="form-control" value="{{ old('title2') }}">
        </div>
        <div class="mb-3">
            <label>Title 3</label>
            <input type="text" name="title3" class="form-control" value="{{ old('title3') }}">
        </div>
        <div class="mb-3">
            <label>Text Button</label>
            <input type="text" name="text_lien" class="form-control" value="{{ old('text_lien') }}">
        </div>
        <div class="mb-3">
            <label>Lien</label>
            <input type="text" name="lien" class="form-control" value="{{ old('lien') }}">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="img" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>
@endsection
