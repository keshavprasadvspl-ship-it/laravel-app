@extends('admin.layout')

@section('title', 'Admin Users')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Admin Users ({{ $users->count() }})</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Manage administrator accounts and passwords.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
    <div class="card">
        <div class="card-header">Add Admin User</div>
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-input" required>
                </div>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-input" required>
                </div>
                <div class="form-group" style="margin-bottom: 18px;">
                    <label class="form-label">Password (min 6 chars) *</label>
                    <input type="password" name="password" class="form-input" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Create Admin User</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Existing Administrators</div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>New Password (Optional)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        @php $ufid = 'upd-user-' . $u->id; @endphp
                        <tr>
                            <td><input form="{{ $ufid }}" type="text" name="name" value="{{ $u->name }}" class="form-input" style="padding: 6px 8px;" required></td>
                            <td><input form="{{ $ufid }}" type="email" name="email" value="{{ $u->email }}" class="form-input" style="padding: 6px 8px;" required></td>
                            <td><input form="{{ $ufid }}" type="password" name="password" class="form-input" style="padding: 6px 8px;" placeholder="Leave blank to keep"></td>
                            <td style="white-space: nowrap;">
                                <button form="{{ $ufid }}" type="submit" class="btn btn-primary btn-sm">Update</button>
                                @if(auth()->id() !== $u->id)
                                    <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Delete admin user?')) document.getElementById('del-user-{{ $u->id }}').submit();">Delete</button>
                                @else
                                    <span class="badge badge-info">You</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($users as $u)
    <form id="upd-user-{{ $u->id }}" action="{{ route('admin.users.update', $u->id) }}" method="POST" style="display:none;">
        @csrf
        @method('PUT')
    </form>
    <form id="del-user-{{ $u->id }}" action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endforeach
@endsection
