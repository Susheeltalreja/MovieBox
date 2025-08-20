<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Movie;

class ReviewController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'user_id' => 'required|integer',
            'show_movie' => 'required|string',
            'comment' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Review::create([
            'user_id' => $request->user_id,
            'show_movie' => $request->show_movie,
            'comment' => $request->comment,
            'rating' => $request->rating,
        ]);


        return back()->with('success', 'Review submitted successfully!');
    }

    public function show($id)
    {
        $gets = Movie::findOrFail($id);

        $movieReviews = Review::where('show_movie', $gets->Movie_Name)->latest()->get();

        return view('Website.User.film', compact('gets', 'movieReviews'));
    }

    public function review()
    {
        $add = Review::paginate(20);
        return view('Website.Admin.Seereview', compact('add'));

    }

    public function delete_all(){
        Review::query()->delete();
        return redirect('/admin/Review_list')->with('hold', 'All Review Deleted Successfully');
    }
}
