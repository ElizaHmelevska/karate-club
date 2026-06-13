@extends('layouts.app')
@section('title', __('app.admin_panel'))

@section('content')
<h1>{{ __('app.all_users') }}</h1>

<a href="{{ route('admin.trash') }}">{{ __('app.trash') }}</a>

<table>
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
            <td>{{ $user->rank?->name ?? '—' }}</td>
            <td>
                {{-- Change role --}}
                <form method="POST" action="{{ route('admin.users.role', $user) }}" style="display:inline">
                    @csrf @method('PUT')
                    <select name="role">
                        <option value="student" @selected($user->role === 'student')>Student</option>
                        <option value="coach"   @selected($user->role === 'coach')>Coach</option>
                        <option value="admin"   @selected($user->role === 'admin')>Admin</option>
                    </select>
                    <button type="submit">{{ __('app.change_role') }}</button>
                </form>

                {{-- Delete (not self) --}}
                @if($user->id !== Auth::id())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                          style="display:inline"
                          onsubmit="return confirm('Dzēst šo lietotāju?')">
                        @csrf @method('DELETE')
                        <button type="submit">{{ __('app.delete_user') }}</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection