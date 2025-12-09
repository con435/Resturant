@extends('layouts.admin-layout')
@section('title', 'Meals')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Meals</h2>
  <a href="{{ route('meals.create') }}" class="btn btn-style">Add Meal</a>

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

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Image</th>
                <th class="text-center" width="160">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($meals as $meal)
            <tr>
                <td>{{ $meal->name }}</td>
                <td>${{ number_format($meal->price, 2) }}</td>
                <td>{{ $meal->category->name }}</td>
                <td>
                    @if($meal->image)
                        <img src="{{ asset('storage/' . $meal->image) }}" width="80" class="img-thumbnail">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </td>
                <td class="text-center">
                    <a href="{{ route('meals.edit', $meal) }}" class="btn btn-warning btn-sm me-1">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('meals.destroy', $meal) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this meal?')">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No meals found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
