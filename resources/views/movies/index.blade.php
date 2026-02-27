@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-4">
                <i class="bi bi-collection-play"></i> Movie Collection
            </h1>
            <p class="lead">Discover our curated collection of classic and contemporary films</p>
        </div>
    </div>

    <div class="row g-4">
        @foreach($movies as $movie)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card movie-card h-100">
                <div class="position-relative">
                    <img src="https://picsum.photos/300/400?random={{ $movie->id }}" 
                         class="card-img-top" 
                         alt="{{ $movie->title }}"
                         style="height: 250px; object-fit: cover;">
                    <span class="rating-badge">
                        <i class="bi bi-star-fill"></i> {{ $movie->rating }}
                    </span>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $movie->title }}</h5>
                    <p class="card-text">
                        <small class="text-muted">
                            <i class="bi bi-camera-reels"></i> {{ $movie->director }}
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i> {{ $movie->release_year }}
                        </small>
                    </p>
                    <a href="{{ route('movies.show', $movie->id) }}" 
                       class="btn btn-outline-primary w-100">
                        <i class="bi bi-info-circle"></i> View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection