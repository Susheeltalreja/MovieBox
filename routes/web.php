<?php

namespace App\Http\Controllers;

use App\Http\Controllers\MovieController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;


/* User-side Routes */

Route::get('/', [HomeController::class, 'Home']);

Route::get('/About', function () {
    return view('Website.User.About_us');
});

Route::middleware(['customuser'])->group(function () {

    Route::get('/Show/{Movie_id}', [ShowController::class, 'Show_name']);

    Route::get('/All_Show', [ShowController::class, 'All_Show_name']);

    Route::get('/film/{id}', [HomeController::class, 'Film_id']);

    Route::get('/Movie', [HomeController::class, 'Movie_Page']);

    Route::get('/All_Movies', [HomeController::class, 'Movie_pages']);

    Route::post('/action ', [ShowController::class, 'action']);

    Route::get('/Profile', [ShowController::class, 'profile']);

    Route::get('/movies/{title}', [MovieController::class, 'show'])->name('movies.show');

    Route::get('/Contact', function () {
        return view('Website.User.Contact_us');
    });

    Route::post('/save_contact', [ContactController::class, 'contact']);
    
    Route::post('/submit-review', [ReviewController::class, 'store'])->name('reviews.store');


});

/* Admin Routes */

Route::prefix('/admin')->middleware(['customadmin'])->as('admin.')->group(function () {
    
    Route::get('/Profile', function () {
        return view('Website.Admin.Profile');
    });

    Route::get('/Dashboard', [DashboardController::class, 'Dash']);
    
    Route::get('/Add_Movie', function () {
        return view('Website.Admin.Addmovie');
    });

    Route::get('/Add_Show', [ShowController::class, 'Add_show']);

    Route::get('/Movie_list', [MovieController::class, 'Show_Movie']);
    
    Route::get('/Show_list', [ShowController::class, 'See_Show']);

    Route::get('/Review_list', [ReviewController::class,'review']);

    Route::get('/User_list', [RegisterController::class, 'User_Shows']);

    /* User Edit & Delete Routes */
    
    Route::get('/Edit_User/{id}', [RegisterController::class, 'Edit_user']);
    Route::put('/Edit_User_Info/{id}', [RegisterController::class, 'Edit_User_Info']);
    Route::delete('/Delete_User/{id}', [RegisterController::class, 'Delete_user']);
    Route::delete('/Delete_User', [RegisterController::class, 'delete_all_user']);
    
    /* Movie CRUD */

    Route::post('/Add', [MovieController::class, 'AddMovie']);
    Route::delete('/Delete_Movie/{id}', [MovieController::class, 'Delete_Movie']);
    Route::get('/Edit_Movie/{id}', [MovieController::class, 'Edit_Movie']);
    Route::put('/Edit_Movie_info/{id}', [MovieController::class, 'Edit_Movie_info']);
    Route::delete('/Delete_Movie', [MovieController::class, 'delete_all_movie']);
    
    /* Show CRUD */

    Route::post('/Add_Show', [ShowController::class, 'Add']);
    Route::delete('/Delete_Show/{id}', [ShowController::class, 'Delete_Show']);
    Route::get('/Edit_Show/{id}', [ShowController::class, 'Edit_Show']);
    Route::put('/Edit_Show_Info/{id}', [ShowController::class, 'Edit_Show_info']);
    Route::delete('/Delete_Show', [ShowController::class, 'delete_all_show']);

    /* Review All Delete Route */
    
    Route::delete('/Delete_Review', [ReviewController::class, 'delete_all']);
});

/* 404 Error Route */

Route::get('/Error', function () {
    return view('Website.Error');
});

/* Registration Routes */

Route::get('/Register', function () {
    return view('Website.User.Register');
});
Route::post('/Register', [RegisterController::class, 'Register']);
Route::post('/login', [RegisterController::class, 'login']);

/* Logout */

Route::get('/Logout', function () {
    if (Session()->has('user_id')) {
        Session::flush();
    }
    return redirect('/Register');
});


