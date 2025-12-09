@extends('layouts.admin-layout')
@section('title', 'Categories')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Categories</h2>
   <a href="{{ route('categories.create') }}" class="btn btn-style">Add Category</a>

<style>
    .btn-style {
        background-color: #4f46e5; /* أزرق غامق أنيق */
        color: #fff;
        border: none;
        transition: 0.3s;
    }
    .btn-style:hover {
        background-color: #4338ca; /* أغمق عند hover */
        color: #fff;
    }
</style>

</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td class="text-center">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">No categories found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
