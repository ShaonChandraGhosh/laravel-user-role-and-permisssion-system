@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Role Details</h4>
                    <a href="{{ route('roles.index') }}" class="btn btn-primary btn-sm">Back</a>
                </div>

                <div class="card-body">
                    <h5><strong>Role Name:</strong> {{ $role->name }}</h5>

                    <hr>

                    <h5><strong>Assigned Permissions:</strong></h5>

                    @if($permissions->count() > 0)
                        <ul class="list-group mt-3">
                            @foreach($permissions as $permission)
                                <li class="list-group-item">
                                    {{ $permission->name }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mt-3">No permissions assigned to this role.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection