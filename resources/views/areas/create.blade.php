@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Create Areas') }}</div>

                <div class="card-body">
                    <a href="{{route("areas.index")}}" class="btn btn-info mb-3">Back</a>
                    <form method="POST" action="{{route("areas.store")}}">
                        @csrf
                        @session('success')
                        <div class="alert alert-success">
                            {{$value}}
                        </div>
                        @endsession

                        <div class="mt-2">
                            <label for="">Areas Name:</label>
                            <input type="text" name="name" class="form-control" placeholder="Area Name">
                            @error('name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mt-2">
                            <button class="btn btn-success">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
