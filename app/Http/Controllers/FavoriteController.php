<?php

namespace App\Http\Controllers;

use App\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request)
    {
        Favorite::firstOrCreate(
            [
                'imdb_id' => $request->imdb_id
            ],
            [
                'title' => $request->title,
                'poster' => $request->poster
            ]
        );

        return response()->json(['success' => true]);
    }

    public function index()
    {
        $favorites = Favorite::latest()->get();
        return view('favorites.index', compact('favorites'));
    }

    public function destroy($id)
    {
        Favorite::findOrFail($id)->delete();
        return redirect()->back();
    }
}
