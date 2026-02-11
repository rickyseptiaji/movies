<?php

namespace App\Http\Controllers;
use App\Services\OmdbService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected $omdb;

    public function __construct(OmdbService $omdb)
    {
        $this->omdb = $omdb;
    }

    public function index() {
        return view('movies.index');
    }

    public function search(Request $request) {
       $movies = $this->omdb->search($request->q, $request->page ?? 1);
       if ($request->ajax()) {
        return view('movies.partials.movie-card', compact('movies'))->render();
       }
       return view('movies.index', compact('movies'));
    }

    public function detail($id) {
        $movie = $this->omdb->detail($id);
        return view('movies.detail', compact('movie'));
    }
}
