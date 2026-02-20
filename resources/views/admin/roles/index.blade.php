@extends('layouts.master')

@section('title', 'Role Management')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
       <div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4 class="mb-0">Role Management</h4>
        <small class="text-muted">
            Manage system roles & permissions
        </small>
    </div>

    <div class="d-flex justify-content-end gap-3 mt-3">

        @can('roles.create')
            <a href="{{ route('admin.roles.create') }}"
               class="btn btn-primary btn-lg shadow-sm custom-btn user-btn">
                <i class="ti ti-shield-plus me-2"></i>
                Create Role
            </a>
        @endcan

    </div>

</div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Card --}}
        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Role Name</th>
                                <th>Guard</th>
                                <th>Permissions</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($roles as $index => $role)
                                <tr>
                                    <td>{{ $roles->firstItem() + $index }}</td>

                                    <td>
                                        <strong>{{ ucfirst($role->name) }}</strong>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $role->guard_name }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-info">
                                            {{ $role->permissions->count() }} Permissions
                                        </span>
                                    </td>

                                    <td>

                                        {{-- Edit --}}
                                        @can('roles.update')
                                            @if ($role->name !== 'superadmin')
                                                <a href="{{ route('admin.roles.edit', $role->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>
                                            @endif
                                        @endcan

                                        {{-- Delete --}}
                                        @can('roles.delete')
                                            @if ($role->name !== 'superadmin')
                                                <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No Roles Found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $roles->links() }}
                </div>

            </div>
        </div>

    </div>

@endsection
