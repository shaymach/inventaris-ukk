@extends('layouts.app')
@section('content')

@if(session('success_auth'))
<script>
    alert("User {{ session('success_auth')['name'] }} Created!\nPassword: {{ session('success_auth')['pass'] }}");
</script>
@endif

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3>Data {{ $role_title }}</h3>
    <div style="display: flex; gap: 10px;">
    <button onclick="document.getElementById('formAdd').style.display='block'" class="btn btn-primary">+ Add {{ $role_title }}</button>

    <a href="{{ route('users.export', ['role' => strtolower($role_title)]) }}"
   class="btn"
   style="background: #22c55e; color: white; text-decoration: none; display: flex; align-items: center; padding: 0 15px;">
    Export Excel
</a>
</div>
</div>

<div id="formAdd" class="card" style="display:none; border: 2px solid #2563eb; margin-bottom: 30px; padding: 25px;">
    <h4 style="margin-top: 0; margin-bottom: 20px; color: #1e293b;">Add New {{ $role_title }}</h4>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 25px; margin-bottom: 25px;">

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;">Full Name</label>
                <input type="text" name="name" placeholder="e.g. Ahmad Sujadi"
                       style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;" required>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;">Email Address</label>
                <input type="email" name="email" placeholder="name@example.com"
                       style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;" required>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;">Assign Role</label>
                <select name="role" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; background-color: white;" required>
                    <option value="admin" {{ $role_title == 'Admin' ? 'selected' : '' }}>Admin</option>
                    <option value="operator" {{ $role_title == 'Operator' ? 'selected' : '' }}>Operator</option>
                </select>
            </div>

        </div>

        <div style="display: flex; gap: 15px; border-top: 1px solid #f1f5f9; pt: 20px; padding-top: 20px;">
            <button type="submit" class="btn btn-primary" style="padding: 10px 25px;">Save User</button>
            <button type="button" onclick="document.getElementById('formAdd').style.display='none'"
                    class="btn" style="background: #64748b; color: white; padding: 10px 25px;">Cancel</button>
        </div>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
    @foreach($users as $index => $u)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>
            <div style="display: flex; gap: 5px;">
                @if($role_title == 'Admin')
                    <a href="{{ route('users.edit', $u->id) }}" class="btn" style="background: #eab308; color: white; padding: 5px 10px; font-size: 12px; text-decoration: none; border-radius: 4px;">
                        Edit
                    </a>
                @else
    <form action="{{ route('users.update', $u->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('PUT')
        <input type="hidden" name="name" value="{{ $u->name }}">
        <input type="hidden" name="email" value="{{ $u->email }}">

        <input type="hidden" name="reset_password" value="1">

        <button type="submit" class="btn" style="background: #3b82f6; color: white; padding: 5px 10px; font-size: 12px; border: none; border-radius: 4px; cursor: pointer;"
                onclick="return confirm('Reset password {{ $u->name }} ke setelan awal?')">
            Reset PW
        </button>
    </form>
@endif

                <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Delete user?')">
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
@endsection
