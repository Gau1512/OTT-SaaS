@extends('layouts.master')

@section('title', 'User Management')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div class="mt-3">
                <h4 class="mb-0">User Management</h4>
                <small class="text-muted">
                    Manage platform users, roles & permissions
                </small>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-3">

                @can('users.create')
                    <a href="{{ route('admin.users.create', ['type' => 'publisher']) }}"
                        class="btn btn-success btn-lg shadow-sm custom-btn publisher-btn">
                        <i class="ti ti-user-plus me-2"></i>
                        Create Publisher
                    </a>
                @endcan

                @can('users.create')
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-lg shadow-sm custom-btn user-btn">
                        <i class="ti ti-plus me-2"></i>
                        Create User
                    </a>
                @endcan

            </div>

        </div>

        {{-- Success --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Card --}}
        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $index => $user)

                                @php
                                    $authUser = auth()->user();
                                    $isTargetSuperAdmin = $user->hasRole('superadmin');
                                    $isAuthSuperAdmin = $authUser->hasRole('superadmin');
                                @endphp

                                <tr>

                                    <td>{{ $users->firstItem() + $index }}</td>

                                    {{-- User Info --}}
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('assets/images/users/user-4.jpg') }}"
                                                class="rounded-circle me-2" width="40" height="40">

                                            <div>
                                                <strong>{{ $user->name }}</strong>
                                                <div class="text-muted small">
                                                    {{ $user->country ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Contact --}}
                                    <td>
                                        <div>{{ $user->email }}</div>
                                        <small class="text-muted">
                                            {{ $user->mobile ?? '-' }}
                                        </small>
                                    </td>

                                    {{-- Role --}}
                                    <td>
                                        @if ($user->getRoleNames()->count())
                                            @foreach ($user->getRoleNames() as $role)
                                                @php
                                                    $badgeClass = match ($role) {
                                                        'superadmin' => 'bg-danger',
                                                        'publisher' => 'bg-primary',
                                                        default => 'bg-info',
                                                    };
                                                @endphp

                                                <span class="badge {{ $badgeClass }}">
                                                    {{ ucfirst($role) }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="badge bg-secondary">No Role</span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td>

                                        {{-- EDIT --}}
                                        @can('users.update')
                                            @if (!$isTargetSuperAdmin || $isAuthSuperAdmin)
                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>
                                            @endif
                                        @endcan

                                        {{-- DELETE --}}
                                        @can('users.delete')
                                            @if ((!$isTargetSuperAdmin || $isAuthSuperAdmin) && $authUser->id !== $user->id)
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this user?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $users->links() }}
                </div>

            </div>
        </div>

    </div>

@endsection
