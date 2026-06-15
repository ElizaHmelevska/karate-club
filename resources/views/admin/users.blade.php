@extends('layouts.app')
@section('title', __('app.admin_panel'))

@section('content')
<h1 class="mb-4">{{ __('app.all_users') }}</h1>

<a href="{{ route('admin.trash') }}" class="btn btn-outline-secondary mb-3">{{ __('app.trash') }}</a>

<table class="table align-middle">
    <thead>
        <tr>
            <th>{{ __('app.name') }}</th>
            <th>{{ __('app.email') }}</th>
            <th>{{ __('app.role') }}</th>
            <th>{{ __('app.rank') }}</th>
            <th>{{ __('app.actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }} {{ $user->surname }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                @if($user->rank)
                    <td>{{ $user->rank->name ?? '—' }}</td>
                @else
                    —
                @endif
            </td>
            <td>
                <div class="d-flex gap-2 flex-wrap">
                    <form method="POST" action="{{ route('admin.users.role', $user) }}" class="d-flex gap-1">
                        @csrf @method('PUT')
                        <select name="role" class="form-select form-select-sm">
                            <option value="student" @selected($user->role === 'student')>Student</option>
                            <option value="coach"   @selected($user->role === 'coach')>Coach</option>
                            <option value="admin"   @selected($user->role === 'admin')>Admin</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">{{ __('app.change_role') }}</button>
                    </form>

                    @if($user->id !== Auth::id())
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Dzēst šo lietotāju?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('app.delete_user') }}</button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection