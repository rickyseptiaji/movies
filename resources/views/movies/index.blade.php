@extends('layouts.app')

@section('content')

<form id="searchForm" class="mb-4">
    <div class="input-group">
        <input type="text" id="q" class="form-control"
         placeholder="Search movie...">
        <div class="input-group-append">
            <button class="btn btn-dark">Search</button>
        </div>
    </div>
</form>

<div class="row" id="movie-list"></div>

<div class="text-center spinner mt-4">
    <div class="spinner-border text-dark"></div>
</div>

<div class="empty-state d-none">
    <h4>No movies found 🎬</h4>
</div>

@endsection

@section('scripts')
<script>
let page = 1;
let query = '';

$('#searchForm').submit(function(e){
    e.preventDefault();
    query = $('#q').val();
    page = 1;
    $('#movie-list').html('');
    $('.empty-state').addClass('d-none');
    loadMovies();
});

function loadMovies(){
    $('.spinner').show();

    $.get('/movies/search?q='+query+'&page='+page, function(data){
        if(data.trim() === ''){
            $('.empty-state').removeClass('d-none');
        } else {
            $('#movie-list').append(data);
            $('.lazy').Lazy();
        }
        $('.spinner').hide();
    });
}

$(window).scroll(function() {
    if($(window).scrollTop() + $(window).height() >= $(document).height() - 200) {
        page++;
        loadMovies();
    }
});
</script>
@endsection
