@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">{{ __('Areas') }}</div>

                    <div class="card-body">
                         @can('area-create')
                            <a href="{{ route('areas.create') }}" class="btn btn-success mb-3">Create Area</a>
                         @endcan
                        @session('success')
                            <div class="alert alert-success">{{ $value }}</div>
                        @endsession
                        <table class="table table-striped table-bordered">
                            <thead>
                                <th>ID</th>
                                <th>Area Name</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
                                @foreach ($areas as $area)
                                    <tr>
                                        <td>{{ $area->id }}</td>
                                        <td>{{ $area->name }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('areas.destroy', $area->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                 @can('area-list')
                                                    <a href="{{ route('areas.show', $area->id) }}"
                                                        class="btn btn-info btn-sm">Show</a>
                                                 @endcan
                                                 @can('area-edit')
                                                    <a href="{{ route('areas.edit', $area->id) }}"
                                                        class="btn btn-primary btn-sm">Edit</a>
                                                 @endcan
                                                 @can('area-delete')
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
