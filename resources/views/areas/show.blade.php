@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Show Area') }}</div>

                <div class="card-body">
                    <a href="{{route("areas.index")}}" class="btn btn-info mb-3">Back</a>
                        <p><strong>ID:</strong>{{ $area->id}}</p>
                        <p><strong>Name:</strong>{{ $area->name}}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
