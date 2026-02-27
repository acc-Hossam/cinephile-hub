@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('movies.index') }}">Movies</a></li>
                    <li class="breadcrumb-item active">{{ $movie->title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="https://picsum.photos/400/600?random={{ $movie->id }}" 
                     class="card-img-top" 
                     alt="{{ $movie->title }}">
                <div class="card-body">
                    <h4 class="card-title">{{ $movie->title }}</h4>
                    <hr>
                    <p>
                        <strong><i class="bi bi-camera-reels"></i> Director:</strong>
                        <br>{{ $movie->director }}
                    </p>
                    <p>
                        <strong><i class="bi bi-calendar"></i> Release Year:</strong>
                        <br>{{ $movie->release_year }}
                    </p>
                    <p>
                        <strong><i class="bi bi-star-fill text-warning"></i> Rating:</strong>
                        <br>
                        <span class="display-6">{{ $movie->rating }}</span> / 10
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h3 class="mb-0">Movie Details</h3>
                </div>
                <div class="card-body">
                    <h4>About the Movie</h4>
                    <p class="lead">
                        {{ $movie->title }} is a film directed by {{ $movie->director }} 
                        and released in {{ $movie->release_year }}.
                    </p>
                    
                    <h5 class="mt-4">Quick Facts</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Title
                            <span class="badge bg-primary rounded-pill">{{ $movie->title }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Director
                            <span class="badge bg-primary rounded-pill">{{ $movie->director }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Release Year
                            <span class="badge bg-primary rounded-pill">{{ $movie->release_year }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Rating
                            <span class="badge bg-warning rounded-pill">{{ $movie->rating }}/10</span>
                        </li>
                    </ul>

                    <div class="mt-4">
                        <a href="{{ route('movies.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Collection
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection