@extends('layouts.admin')

@section('content')
<h4>Users ({{ $total }})</h4>

@if(!empty($countsByRole))
    <div>
        @foreach($countsByRole as $role => $cnt)
            <strong>{{ $role ?? 'role' }}:</strong> {{ $cnt }}&nbsp;
        @endforeach
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role(s)</th>
            <th>Phone</th>
            <th>Address</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name ?? '-' }}</td>
                <td>{{ $user->email ?? '-' }}</td>
                <td>
                    @if($user->relationLoaded('roles'))
                        {{ $user->roles->pluck('name')->join(', ') ?: '-' }}
                    @else
                        {{ $user->role ?? '-' }}
                    @endif
                </td>
                <td>{{ $user->phone ?? '-' }}</td>
                <td>{{ $user->address ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div>
    {{ $users->links() }}
</div>
@endsection