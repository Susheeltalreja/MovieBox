<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Show;
use Illuminate\Http\Request;


class MovieController extends Controller
{
    public function AddMovie(Request $request)
    {
        $request->validate([
            'm_name' => 'required|string|max:255',
            'm_category' => 'required|string',
            'm_lang' => 'required|string',
            'm_relaese' => 'required|date',
            'm_duration' => 'required|string|max:255',
            'm_rating' => 'required|string',
            'm_description' => 'required|string',
            'm_trailer' => 'required|url',
            'm_movie' => 'nullable|url',
            'm_image' => 'required|image|mimes:jpg,jpeg,gif,png|max:2048',
        ], [
            'm_name' => 'Movie Name is Required',
            'm_category' => 'Movie Category is Required',
            'm_lang' => 'Language is Required',
            'm_relaese' => 'Date is Required',
            'm_duration' => 'Duration is Required',
            'm_rating' => 'Rating is Required',
            'm_description' => 'Description is Required',
            'm_trailer' => 'Movie Trailer must Required',
            'm_image' => 'Image Must Required',
        ]);
        $add = new Movie();
        $add->Movie_Name = $request->m_name;
        $add->Movie_Category = $request->m_category;
        $add->Movie_Language = $request->m_lang;
        $add->Movie_Date = $request->m_relaese;
        $add->Movie_Duration = $request->m_duration;
        $add->Movie_Rating = $request->m_rating;
        $add->Movie_Description = $request->m_description;
        $add->Movie_Trailer = $request->m_trailer;
        $add->Movie_link = $request->m_movie;
        if ($request->hasFile('m_image') != '') {
            $image = $request->file('m_image');
            $imagename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('Movie/Upload/Images'), $imagename);
            $add->Movie_Image = $imagename;
        }

        $add->save();
        return redirect('/admin/Movie_list')->with('Success', 'Movie Added Successfully');

    }

    public function Show_Movie()
    {
        $movielist = Movie::paginate(15);
        return view('Website.Admin.Seemovie', [
            'list' => $movielist,
        ]);
    }

    public function Delete_Movie($id)
    {
        $del = Movie::findorfail($id);
        $imagePath = public_path('Movie/Upload/Images/' . $del->Movie_Image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $del->delete();
        return redirect('/admin/Movie_list')->with('Destroy', 'Deleted Successfully');
    }

    public function Edit_Movie($id)
    {
        $movie = Movie::findorfail($id);
        return view('Website.Admin.Edit_Movie', [
            'movies' => $movie,
        ]);
    }

    public function Edit_Movie_info(Request $request, $id)
    {
        $change = Movie::find($id);
        $change->Movie_Name = $request->m_name;
        $change->Movie_Category = $request->m_category;
        $change->Movie_Language = $request->m_lang;
        $change->Movie_Date = $request->m_relaese;
        $change->Movie_Duration = $request->m_duration;
        $change->Movie_Rating = $request->m_rating;
        $change->Movie_Description = $request->m_description;
        $change->Movie_Trailer = $request->m_trailer;
        $change->Movie_link = $request->m_movie;
        if ($request->hasFile('m_image') != '') {
            $image = $request->file('m_image');
            $imagename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('Movie/Upload/Images'), $imagename);
            $change->Movie_Image = $imagename;
        }

        $change->save();
        return redirect('/admin/Movie_list')->with('Edit', 'Edit Successfully');
    }
    public function show($title)
    {
        $gets = Movie::where('Movie_Name', $title)->firstOrFail();
        $movieReviews = \App\Models\Review::where('Show_Movie', $gets->Movie_Name)->get();

        return view('Website.User.film', compact('gets', 'movieReviews'));
    }

    public function delete_all_movie()
    {
        Movie::truncate();
        return redirect('/admin/Movie_list')->with('hold', 'All Movies Deleted Successfully');
    }

}
