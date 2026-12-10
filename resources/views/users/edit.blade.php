@extends('layouts.app')

@section('content')
<div class="card">
    <h2 style="margin-bottom: 1.5rem;">Edit User Information</h2>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">First Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
            @error('last_name') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Active" {{ old('status', $user->status) == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status', $user->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.8rem;">
            <button type="submit" class="btn btn-green">Update User</button>
            <a href="{{ route('users.index') }}" class="btn btn-gold">Cancel</a>
        </div>
    </form>
</div>
@endsection