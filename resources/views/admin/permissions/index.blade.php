@extends('layouts.master')
@section('title', 'Permissions')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4 page-header">

            <div>
                <h4 class="mb-0">Permissions</h4>
                <small class="text-muted">
                    Manage system permissions
                </small>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-3">

                <a href="{{ route('admin.permission-groups.index') }}"
                    class="btn btn-success btn-lg shadow-sm custom-btn publisher-btn">
                    <i class="ti ti-folders me-2"></i>
                    Group Management
                </a>

                <a href="{{ route('admin.permissions.create') }}"
                    class="btn btn-primary btn-lg shadow-sm custom-btn user-btn">
                    <i class="ti ti-plus me-2"></i>
                    Create Permission
                </a>

            </div>

        </div>


        <div class="card">
            <div class="card-body">

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Group</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($permissions as $permission)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $permission->name }}</td>
                                <td>{{ $permission->group->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.permissions.edit', $permission) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.permissions.destroy', $permission) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

                {{ $permissions->links() }}

            </div>
        </div>
    </div>

@endsection
