@extends('layouts.master')
@section('title','Permission Groups')

@section('content')

<div class="container-fluid">

<div class="d-flex justify-content-between mb-3">
    <h4>Permission Groups</h4>

     <div class="d-flex gap-2 mt-3">
         <a href="{{ route('admin.permission-groups.create') }}" class="btn btn-primary">
        Create Group
    </a>
     </div>

</div>

<div class="card">
<div class="card-body">

<table class="table table-bordered">
<thead>
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Slug</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

@foreach($groups as $group)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $group->name }}</td>
<td>{{ $group->slug }}</td>
<td>
    <a href="{{ route('admin.permission-groups.edit',$group) }}"
       class="btn btn-sm btn-warning">Edit</a>

    <form action="{{ route('admin.permission-groups.destroy',$group) }}"
          method="POST"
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

{{ $groups->links() }}

</div>
</div>
</div>

@endsection
