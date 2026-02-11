@foreach($movies['Search'] ?? [] as $movie)
<div class="col-md-3 mb-4">
    <div class="card movie-card h-100">

        <img class="card-img-top poster lazy"
             data-src="{{ $movie['Poster'] != 'N/A' ? $movie['Poster'] : 'https://via.placeholder.com/300x450' }}">

        <div class="card-body d-flex flex-column">
            <h6 class="font-weight-bold">
                {{ $movie['Title'] }}
            </h6>

            <small class="text-muted mb-2">
                {{ $movie['Year'] }}
            </small>

            <div class="mt-auto">
                <a href="{{ route('movies.detail',$movie['imdbID']) }}"
                   class="btn btn-outline-dark btn-sm btn-block mb-2">
                   Detail
                </a>

                <button class="btn btn-warning btn-sm btn-block add-fav"
                    data-id="{{ $movie['imdbID'] }}"
                    data-title="{{ $movie['Title'] }}"
                    data-poster="{{ $movie['Poster'] }}">
                    ⭐ Favorite
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
$('.add-fav').click(function(){
    $.post('/favorite',{
        _token:'{{ csrf_token() }}',
        imdb_id:$(this).data('id'),
        title:$(this).data('title'),
        poster:$(this).data('poster')
    },function(){
        alert('Added to favorite!');
    });
});
</script>
