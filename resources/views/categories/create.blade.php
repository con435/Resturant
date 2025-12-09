@extends('layouts.admin-layout')
@section('title', 'Create Category')
@section('content')
<h2>Add Category</h2>
<form method="POST" action="{{route('categories.store') }}">
@csrf
<div class="mb-3">

<label>Name</label>
<input type="text" name="name"
class="form-control @error('name') is-invalid @enderror" >
@error('name')
<div class="alert alert-danger m-3">{{ $message }}</div>
@enderror
</div>
<div class="mb-3">

<label for="Slug">Slug</label>
<input type="text" name="slug" id="" class="form-control @error('slug') is-invalid @enderror">
@error('slug')
<div class="alert alert-danger m-3">{{ $message }}</div>
@enderror
<button class="btn btn-success" type="submit"> Save </button>
</form>

@endsection
