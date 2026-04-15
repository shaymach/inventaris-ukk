@extends('layouts.app')
@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Manage Items</h3>
        <a href="{{ route('items.export') }}" class="btn" style="background: #22c55e; color: white;">Export Excel (CSV)</a>
    </div>

    <form action="{{ route('items.store') }}" method="POST" style="display: flex; gap: 10px;">
        @csrf
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <input type="text" name="name" placeholder="Item Name" required>
        <input type="number" name="total" placeholder="Total" style="width: 100px;" required>
        <button type="submit" class="btn btn-primary">Add Item</button>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr style="background: #f1f5f9;">
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">No</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Category</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Item Name</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Total</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Repair</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Lending</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->category->name }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->total }}</td>
                <td>{{ $item->repair }}</td>
                <td>
                    @php $lendCount = $item->lendings->where('status', 'not returned')->sum('total'); @endphp
                    @if($lendCount > 0)
                        <a href="{{ route('items.lending.detail', $item->id) }}" style="color: #2563eb; font-weight: bold; text-decoration: none;">
                            {{ $lendCount }} Items
                        </a>
                    @else
                        <span style="color: #94a3b8;">0</span>
                    @endif
                </td>
                <td>
                    <a href="/items/{{ $item->id }}/edit" class="btn" style="background: #eab308; color: white; padding: 5px 10px; font-size: 12px;">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
@endsection
