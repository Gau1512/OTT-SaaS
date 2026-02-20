@extends('layouts.master')

@section('title')
    {{ isset($role) ? 'Edit Role' : 'Create Role' }}
@endsection

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-6">
            <h4>
                {{ isset($role) ? 'Edit Role' : 'Create Role' }}
            </h4>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ isset($role) ? route('admin.roles.update',$role->id) : route('admin.roles.store') }}">
                @csrf
                @if(isset($role))
                    @method('PUT')
                @endif

                {{-- Role Name --}}
                <div class="mb-3">
                    <label class="form-label">Role Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $role->name ?? '') }}"
                           required>
                </div>

                <hr>

                <h5 class="mb-3">Assign Permissions</h5>

            @php
    $groupedPermissions = $permissions->groupBy(function ($permission) {
        return explode('.', $permission->name)[0];
    });
@endphp

<div class="row">

    @foreach($groupedPermissions as $group => $perms)

        <div class="col-md-6 mb-4">
            <div class="card border shadow-sm">
                <div class="card-header bg-light">
                    <strong class="text-capitalize">
                        {{ ucfirst($group) }} Management
                    </strong>
                </div>

                <div class="card-body">

                    @foreach($perms as $permission)

                        <div class="form-check mb-2">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->name }}"
                                   id="perm_{{ $permission->id }}"
                                   @if(isset($rolePermissions) &&
                                       in_array($permission->name, $rolePermissions))
                                       checked
                                   @endif>

                            <label class="form-check-label"
                                   for="perm_{{ $permission->id }}">
                                {{ ucfirst(explode('.', $permission->name)[1]) }}
                            </label>

                        </div>

                    @endforeach

                </div>
            </div>
        </div>

    @endforeach

</div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        {{ isset($role) ? 'Update Role' : 'Create Role' }}
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
