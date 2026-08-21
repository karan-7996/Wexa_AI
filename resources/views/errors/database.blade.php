@extends('layouts.dashboard')

@section('title', 'Database unavailable')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="display-5 mb-3">&#128268;</div>
                    <h4 class="mb-2">Graph database is currently unavailable</h4>
                    <p class="text-muted mb-1">
                        Unable to connect to the graph database. Please check the CognoDB configuration
                        or try again in a few moments.
                    </p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">Retry</a>
                </div>
            </div>
        </div>
    </div>
@endsection
