@extends('layouts.app')
@section('content')
<div class="card">
    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
        <a href="{{ route('items.index') }}" class="btn" style="background: #64748b; color: white;">← Back</a>
        <h3>Edit Item: {{ $item->name }}</h3>
    </div>

    <form action="{{ route('items.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label>Item Name</label><br>
            <input type="text" name="name" value="{{ $item->name }}" style="width: 100%;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Category</label><br>
            <select name="category_id" style="width: 100%; padding: 8px;" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Total Item</label><br>
            <input type="number" name="total" value="{{ $item->total }}" style="width: 100%;" required>
        </div>

        <div style="margin-bottom: 15px; padding: 15px; background: #fff1f2; border-radius: 8px; border: 1px solid #fecaca;">
            <label style="color: #be123c; font-weight: bold;">
            New Broken Item
            <span style="color: #9c9b45; font-weight: normal; margin-left: 10px;">
                (Currently: {{ $item->total }})
            </span>
        </label>
        <br>
            <input type="number" name="new_broken_item" value="0" min="0" style="width: 100%; margin-top: 5px;">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Update Data Barang</button>
    </form>
</div>
@endsection
