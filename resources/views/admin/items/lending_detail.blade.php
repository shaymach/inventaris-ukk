@extends('layouts.app')
@section('content')
<div class="card">
    <div style="display: flex; align-items: center; gap: 20px;">
        <a href="/items" class="btn" style="background: #64748b; color: white;">← Back</a>
        <h3>Lending Detail: {{ $item->name }}</h3>
    </div>
    <table style="margin-top: 20px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Item</th>
                <th>Total</th>
                <th>Borrower Name</th>
                <th>Ket.</th>
                <th>Date</th>
                <th>Status</th>
                <th>Edited By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lendings as $idx => $l)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $l->total }}</td>
                <td>{{ $l->borrower_name }}</td>
                <td>{{ $l->notes }}</td>
                <td>{{ $l->lending_date }}</td>
                <td>
                    <span class="badge" style="background: {{ $l->status == 'returned' ? '#22c55e' : '#ef4444' }}">
                        {{ strtoupper($l->status) }}
                    </span>
                </td>
                <td>{{ $l->created_by }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
