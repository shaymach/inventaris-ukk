@extends('layouts.app')
@section('content')
<div class="card">
    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
        <a href="{{ route('categories.index') }}" class="btn" style="background: #64748b; color: white;">← Back</a>
        <h3>Edit Category: {{ $category->name }}</h3>
    </div>

    <form action="/categories/{{ $category->id }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Category Name</label><br>
            <input type="text" name="name" value="{{ $category->name }}" style="width: 100%; margin-top: 5px;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-weight: bold;">Division PJ</label><br>
            <input type="text" name="division_pj" value="{{ $category->division_pj }}" style="width: 100%; margin-top: 5px;" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Update Category</button>
    </form>
</div>
@endsection
