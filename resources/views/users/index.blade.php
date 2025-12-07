@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Users') }}</div>

                <div class="card-body">
                    @can('role-create')
                    <a href="{{route("users.create")}}" class="btn btn-success mb-3">Create User</a>
                    @endcan
                    
                    @session("success")
                        <div class="alert alert-success">{{ $value }}</div>
                    @endsession
                    <table class="table table-striped table-bordered">
                        <thead>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Roles</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{$user->id}}</td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>
                                        @foreach($user->getRoleNames() as $role)
                                        <button class="btn btn-success btn-sm">{{ $role }}</button>
                                        @endforeach
                                    </td>
                                    <td>
                                        <form method="POST" action="{{route('users.destroy', $user->id)}}">
                                            @csrf
                                            @method('DELETE')
                                            @can('role-list')
                                                <a href="{{route('users.show', $user->id)}}" class="btn btn-info btn-sm">Show</a>
                                            @endcan
                                            @can('role-edit')
                                                <a href="{{route('users.edit', $user->id)}}" class="btn btn-primary btn-sm">Edit</a>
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
