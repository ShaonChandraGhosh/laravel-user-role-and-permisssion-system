@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Roles') }}</div>

                <div class="card-body">
                    @can('role-create')
                    <a href="{{route("roles.create")}}" class="btn btn-success mb-3">Create Role</a>
                    @endcan
                    @session("success")
                        <div class="alert alert-success">{{ $value }}</div>
                    @endsession
                    <table class="table table-striped table-bordered">
                        <thead>
                            <th width="30px">ID</th>
                            <th>Role Name</th>
                            <th width="200px">Action</th>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                <tr>
                                    <td>{{$role->id}}</td>
                                    <td>{{$role->name}}</td>
                                    <td >
                                        <form method="POST" action="{{route('roles.destroy', $role->id)}}">
                                            @csrf
                                            @method('DELETE')
                                            @can('role-list')
                                            <a href="{{route('roles.show', $role->id)}}" class="btn btn-info btn-sm">Show</a>
                                            @endcan
                                            @can('role-edit')
                                            <a href="{{route('roles.edit', $role->id)}}" class="btn btn-primary btn-sm">Edit</a>
                                            @endcan
                                            @can('role-delete')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                            @endcan
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
