@extends('layouts.app')
@section('content')
<div class="card" style="padding: 30px;">
    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
        <a href="{{ route('users.admin') }}" class="btn" style="background: #64748b; color: white;">← Back</a>
        <h3>Edit User: {{ $user->name }}</h3>
    </div>

    <form action="/users/{{ $user->id }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600;">Full Name</label>
            <input type="text" name="name" value="{{ $user->name }}" style="width: 100%; padding: 10px; margin-top: 8px;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600;">Email Address</label>
            <input type="email" name="email" value="{{ $user->email }}" style="width: 100%; padding: 10px; margin-top: 8px;" required>
        </div>

        <div style="margin-bottom: 30px; padding: 20px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px;">
            <label style="font-weight: 600; color: #1e293b;">New Password (Optional)</label><br>
            <small style="color: #64748b;">Leave blank if you don't want to change the password.</small>
            <input type="password" name="password" placeholder="Enter new password" style="width: 100%; padding: 10px; margin-top: 10px;">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Update User Information</button>
    </form>
</div>
@endsection
