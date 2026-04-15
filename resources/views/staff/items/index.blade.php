@extends('layouts.staff')

@section('content')
<div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h3 style="margin: 0; color: #1e293b;">Data Barang (Items)</h3>
        <div style="display: flex; gap: 10px;">
            <button onclick="alert('Fitur Add Item')"
                    style="background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                + Add Item
            </button>
            <a href="{{ route('item.export') }}"
               style="background: #16a34a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px;">
                Export Excel
            </a>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 700px;">
            <thead>
                <tr style="background: #f8fafc; text-align: left;">
                    <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">No</th>
                    <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Category</th>
                    <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Item Name</th>
                    <th style="padding: 15px; border-bottom: 2px solid #e2e8f0;">Total</th>
                    <th style="padding: 15px; border-bottom: 2px solid #e2e8f0; color: #2563eb;">Available</th>
                    <th style="padding: 15px; border-bottom: 2px solid #e2e8f0; color: #f59e0b;">Lending Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $index => $item)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 15px;">{{ $index + 1 }}</td>
                    <td style="padding: 15px;">
                        <span style="background: #e2e8f0; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                            {{ $item->category->name ?? $item->category }}
                        </span>
                    </td>
                    <td style="padding: 15px; font-weight: 600;">{{ $item->name }}</td>
                    <td style="padding: 15px;">{{ $item->total }}</td>
                    <td style="padding: 15px; font-weight: bold; color: #2563eb;">{{ $item->available }}</td>
                    <td style="padding: 15px; font-weight: bold; color: #f59e0b;">{{ $item->lending_total }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
