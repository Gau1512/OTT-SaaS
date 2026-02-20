@extends('layouts.master')

@section('title')
    {{ isset($permission) ? 'Edit Permission' : 'Create Permission' }}
@endsection

@section('content')
    <div class="container-fluid">

        <div class="card">

            {{-- Header --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    {{ isset($permission) ? 'Edit Permission' : 'Create Permission' }}
                </h4>
                <div class="d-flex gap-2 mt-3"> <a href="{{ route('admin.permissions.index') }}"
                        class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-arrow-left"></i> Back
                    </a></div>

            </div>

            <div class="card-body">

                <form method="POST"
                    action="{{ isset($permission) ? route('admin.permissions.update', $permission->id) : route('admin.permissions.store') }}">

                    @csrf
                    @if (isset($permission))
                        @method('PUT')
                    @endif

                    <div class="row">

                        {{-- Permission Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Permission Name</label>
                            <input type="text" name="name" value="{{ old('name', $permission->name ?? '') }}"
                                class="form-control @error('name') is-invalid @enderror" placeholder="users.create"
                                required>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Permission Group --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Permission Group</label>
                            <select name="group_id" class="form-select @error('group_id') is-invalid @enderror" required>

                                <option value="">Select Group</option>

                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}"
                                        {{ old('group_id', $permission->group_id ?? '') == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('group_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($permission) ? 'Update Permission' : 'Create Permission' }}
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
