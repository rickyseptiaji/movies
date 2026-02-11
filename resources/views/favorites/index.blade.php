@extends('layouts.app')

@section('content')
<h3 class="mb-4">⭐ Favorite Movies</h3>

<div class="row">
@forelse($favorites as $fav)
<div class="col-md-3 mb-4">
    <div class="card shadow-sm">
        <img src="{{ $fav->poster }}"
         class="card-img-top poster">
        <div class="card-body">
            <h6>{{ $fav->title }}</h6>
            <form method="POST"
             action="/favorite/{{ $fav->id }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm btn-block">
                    Remove
                </button>
            </form>
        </div>
    </div>
</div>
@empty
<div class="col-12 text-center mt-5">
    <h5>No favorite movies yet 🎬</h5>
</div>
@endforelse
</div>
@endsection
