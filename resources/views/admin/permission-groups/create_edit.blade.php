@extends('layouts.master')

@section('title')
    {{ isset($group) ? 'Edit Permission Group' : 'Create Permission Group' }}
@endsection

@section('content')

<div class="container-fluid">

    <div class="card">

        {{-- Header --}}
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                {{ isset($group) ? 'Edit Permission Group' : 'Create Permission Group' }}
            </h4>

            <div class="d-flex gap-2 mt-3"> <a href="{{ route('admin.permission-groups.index') }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-arrow-left"></i> Back
            </a></div>
           


        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ isset($group)
                        ? route('admin.permission-groups.update',$group->id)
                        : route('admin.permission-groups.store') }}">

                @csrf
                @if(isset($group))
                    @method('PUT')
                @endif

                <div class="row">

                    {{-- Group Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Group Name</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $group->name ?? '') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text"
                               name="slug"
                               value="{{ old('slug', $group->slug ?? '') }}"
                               class="form-control @error('slug') is-invalid @enderror"
                               placeholder="users, roles, contents"
                               required>

                        @error('slug')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        {{ isset($group) ? 'Update Group' : 'Create Group' }}
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
