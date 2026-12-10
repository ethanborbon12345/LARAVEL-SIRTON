@extends('layouts.app')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>User Directory</h2>
        <a href="{{ route('users.create') }}" class="btn btn-green">+ Add New User</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->last_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->status === 'Active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ $user->status }}
                        </span>
                    </td>
                    <td style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-gold btn-sm">Edit</a>

                        <!-- Soft Delete Form using PATCH (No DELETE verb used) -->
                        <form action="{{ route('users.archive', $user->id) }}" method="POST" onsubmit="return confirm('Archive this user?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-maroon btn-sm">Archive</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #666; padding: 2rem;">
                        No users found in the directory. Click "+ Add New User" to create one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection