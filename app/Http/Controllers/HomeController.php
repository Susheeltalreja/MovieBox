<?php

namespace App\Http\Controllers;

use App\Models\Show;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Review;

class HomeController extends Controller
{
    public function Movie_Page()
    {
        return view('Website.User.Movie');
    }

    public function Movie_pages()
    {
        $adding = Movie::paginate(11);
        return view('Website.User.All_Movies', [
            'add' => $adding,
        ]);
    }
public function Home()
{
    $topRating = Movie::max('Movie_Rating');

    $topRatedMovie = Movie::where('Movie_Rating', $topRating)
                          ->latest('created_at')
                          ->take(3)
                          ->get();

    $latestShows = Show::latest('created_at')->take(6)->get();

    $movieNames = $latestShows->pluck('Show_Movie')->unique();

    $latestShowMovies = Movie::whereIn('Movie_Name', $movieNames)->get();

    return view('Website.User.index', [
        'Check' => $topRatedMovie,
        'newShows' => $latestShowMovies,
    ]);
}




    public function Film_id($id)
    {

        $get = Movie::find($id);
        $movieReviews = Review::where('show_movie', $get->Movie_Name)->latest()->get();

        return view('Website.User.film', [
            'gets' => $get,
            'movieReviews' => $movieReviews,
        ]);

    }


}
