@extends('layouts.staff')

@section('content')
<div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
     @if(session('error'))
    <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fecaca; font-weight: 600;">
        ⚠️ {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div style="background: #dcfce7; color: #15803d; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0; font-weight: 600;">
        ✅ {{ session('success') }}
    </div>
@endif
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">

        <h3 style="margin: 0; color: #1e293b;">Data Peminjaman Barang</h3>
        <div style="display: flex; gap: 10px;">
            <button onclick="document.getElementById('formLending').style.display='block'"
                    style="background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                + Add Lending
            </button>
            <a href="{{ route('lending.export') }}"
               style="background: #16a34a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px;">
                Export Excel
            </a>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8fafc; text-align: left;">
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">No</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Items</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Total</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Borrower Name</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Ket.</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Date</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Returned Date</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Edited By</th>
                <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lendings as $l)
<tr style="border-bottom: 1px solid #f1f5f9;">
    <td style="padding: 15px;">{{ $loop->iteration }}</td>
    <td style="padding: 15px;">
    @foreach($l->items as $item)
        {{ $item->name }}{{ !$loop->last ? ',' : '' }}
    @endforeach
</td>

<td style="padding: 15px;">
    @foreach($l->items as $item)
        {{ $item->pivot->qty }}{{ !$loop->last ? ',' : '' }}
    @endforeach
</td>
    <td style="padding: 15px;">{{ $l->name }}</td>
    <td style="padding: 15px;">{{ $l->notes ?? '-' }}</td>
    <td style="padding: 15px;">{{ $l->created_at->format('d/m/Y') }}</td>

    <td style="padding: 15px;">
        @if($l->return_date)
            <div style="color: #16a34a; font-weight: 600;">Returned</div>
            <small style="color: #64748b;">
    {{ $l->return_date instanceof \Illuminate\Support\Carbon ? $l->return_date->format('d/m/Y H:i') : $l->return_date }}
</small>
        @else
            <span style="color: #ef4444; font-size: 12px; font-style: italic; background: #fee2e2; padding: 4px 8px; border-radius: 4px;">
                Not Returned
            </span>
        @endif
    </td>

    <td style="padding: 15px;">{{ $l->user->name }}</td>

    <td style="padding: 15px;">
    <div style="display: flex; gap: 8px; align-items: center;">

        @if(!$l->return_date)
            <form action="{{ route('lending.return', $l->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" style="background: #f59e0b; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">
                    Returned
                </button>
            </form>
        @else
            <span style="color: #16a34a; font-weight: bold;"><i class="fas fa-check-circle"></i> Selesai</span>
        @endif

        <form action="{{ route('lending.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" style="background: #ef4444; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">
                Delete
            </button>
        </form>

    </div>
</td>
</tr>
@endforeach
        </tbody>
    </table>
</div>
<div id="formLending" class="card" style="display:none; margin-top: 30px; border: 2px solid #2563eb; background: #f8fafc; padding: 25px; border-radius: 12px;">
    <h4 style="margin-top: 0; color: #1e293b;">New Lending Form</h4>
    <form action="{{ route('lending.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Borrower Name</label>
            <input type="text" name="name" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;" placeholder="Input name..." required>
        </div>

        <div id="items-container">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Items & Quantity</label>
            <div class="item-row" style="display: flex; gap: 10px; margin-bottom: 10px; align-items: center; background: white; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <select name="items[]" style="flex: 2; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;" required>
                    <option value="">-- Select Item --</option>
                    @foreach($available_items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (Available: {{ $item->total }})</option>
                    @endforeach
                </select>
                <input type="number" name="qtys[]" style="flex: 1; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px;" placeholder="Total" min="1" required>
                <button type="button" onclick="removeRow(this)" style="background: #ef4444; color: white; border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; font-weight: bold;">×</button>
            </div>
        </div>

        <button type="button" onclick="addItemRow()" style="background: none; border: none; color: #2563eb; cursor: pointer; font-weight: 600; padding: 10px 0; display: block; margin-bottom: 20px;">+ more items</button>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Notes (Ket.)</label>
            <textarea name="notes" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;" rows="3" placeholder="Additional information..."></textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn" style="background: #2563eb; color: white; padding: 10px 25px; border: none; border-radius: 6px; cursor: pointer;">Save Lending</button>
            <button type="button" onclick="document.getElementById('formLending').style.display='none'" class="btn" style="background: #64748b; color: white; padding: 10px 25px; border: none; border-radius: 6px; cursor: pointer;">Cancel</button>
        </div>
    </form>
</div>

<script>
    function addItemRow() {
        const container = document.getElementById('items-container');
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);

        // Kosongkan value di baris baru
        newRow.querySelector('select').value = "";
        newRow.querySelector('input').value = "";

        container.appendChild(newRow);
    }

    function removeRow(btn) {
        const container = document.getElementById('items-container');
        if (container.querySelectorAll('.item-row').length > 1) {
            btn.parentElement.remove();
        } else {
            alert("At least one item is required!");
        }
    }
</script>

@endsection
