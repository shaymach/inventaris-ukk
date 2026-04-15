@extends('layouts.app')
@section('content')
<div class="card">
    <h3>Form Peminjaman Barang</h3>
    <form action="{{ route('lending.store') }}" method="POST">
        @csrf
        <select name="item_id" required>
            <option value="">-- Pilih Barang --</option>
            @foreach($items as $item)
                <option value="{{ $item->id }}">{{ $item->name }} (Sisa: {{ $item->available_stock }})</option>
            @endforeach
        </select>
        <input type="text" name="borrower_name" placeholder="Nama Peminjam" required>
        <input type="number" name="total" placeholder="Jumlah" style="width: 80px;" required>
        <input type="text" name="notes" placeholder="Keperluan (Ket.)" required>
        <button type="submit" class="btn btn-primary">Pinjam Barang</button>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Peminjam</th>
                <th>Total</th>
                <th>Tgl Pinjam</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lendings as $index => $l)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $l->item->name }}</td>
                <td>{{ $l->borrower_name }}</td>
                <td>{{ $l->total }}</td>
                <td>{{ $l->lending_date }}</td>
                <td>
                    <span class="badge" style="background: {{ $l->status == 'returned' ? '#22c55e' : '#ef4444' }}; color:white;">
                        {{ strtoupper($l->status) }}
                    </span>
                </td>
                <td>
                    @if($l->status == 'not returned')
                        <form action="/lending/{{ $l->id }}/return" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
