@extends('layouts.app')

@section('content')
<div class="card">
    <h2 style="margin-bottom: 1.5rem;">Student / User Information Form</h2>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">First Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
            @error('last_name') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.8rem;">
            <button type="submit" class="btn btn-green">Save User</button>
            <a href="{{ route('users.index') }}" class="btn btn-gold">Cancel</a>
        </div>
    </form>
</div>
@endsection