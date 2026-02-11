@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-4">
        <img src="{{ $movie['Poster'] }}"
         class="img-fluid rounded shadow">
    </div>

    <div class="col-md-8">
        <h2>{{ $movie['Title'] }}</h2>
        <p><strong>Year:</strong> {{ $movie['Year'] }}</p>
        <p><strong>Genre:</strong> {{ $movie['Genre'] }}</p>
        <p><strong>Plot:</strong> {{ $movie['Plot'] }}</p>

        <button class="btn btn-warning mt-3 add-fav"
            data-id="{{ $movie['imdbID'] }}"
            data-title="{{ $movie['Title'] }}"
            data-poster="{{ $movie['Poster'] }}">
            ⭐ Add to Favorite
        </button>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){

    $('.add-fav').click(function(){

        $.ajax({
            url: '/favorite',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                imdb_id: $(this).data('id'),
                title: $(this).data('title'),
                poster: $(this).data('poster')
            },
            success: function(response){
                alert('Added to favorite!');
            },
            error: function(xhr){
                alert('Error adding favorite');
                console.log(xhr.responseText);
            }
        });

    });

});
</script>
@endsection

