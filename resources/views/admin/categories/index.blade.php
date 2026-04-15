@extends('layouts.app')
@section('content')
<div class="card">
    <h3>Add New Category</h3>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Category Name (e.g. Laptop)" required>
        <input type="text" name="division_pj" placeholder="Division PJ" required>
        <button type="submit" class="btn btn-primary">Add Category</button>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name (Barang)</th>
                <th>Division PJ</th>
                <th>Total Items</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $index => $cat)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->division_pj }}</td>
                <td>{{ $cat->items_count }}</td>
                <td>
                    <a href="/categories/{{ $cat->id }}/edit" class="btn" style="background: #eab308; color: white; padding: 5px 10px; font-size: 12px;">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
