<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Show;
use App\Models\Register;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class ProfileCard extends Component
{
    public function __construct()
    {
        //
    }

    public function render(): View|Closure|string
    {
        $movieCount = Movie::count();
        $userCount = Register::count();
        $showCount = Show::count();

        $bookingRecords = Booking::all();
        $bookings = $bookingRecords->count();

        $revenue = 0;
        $profit = 0;

        foreach ($bookingRecords as $booking) {
            $type = ucfirst(strtolower($booking->Ticket_Type));
            $qty = (int) $booking->Total_Buy;
            $showId = $booking->show_id;

            $show = DB::table('shows')->where('Show_Id', $showId)->first();

            if ($show) {
                $column = $type . '_Price';
                $price = isset($show->$column) ? (int) $show->$column : 0;

                $revenue += $qty * $price;
            }
        }

        $profit = round($revenue * 0.10);
        $movie = DB::table('booking')
            ->join('shows', 'booking.show_id', '=', 'shows.Show_Id')
            ->select(
                'booking.Booking_Id',
                'booking.user_id',
                'booking.Name',
                'booking.Email',
                'booking.Ticket_Type',
                'booking.Total_Buy',
                'shows.Show_Movie',
                'shows.Show_Time',
                'shows.Show_Date',
                'shows.Box_Price',
                'shows.Gold_Price',
                'shows.Platinum_Price'
            )
            ->orderByDesc('booking.Booking_Id')
            ->get();

        $userId = session('user_id');

        $see = Booking::with('show')
            ->where('user_id', $userId)
            ->get();

        $bookingCount = $see->count();
        $userReviews = Review::where('user_id', $userId)->latest()->get();

        return view('components.profile-card', compact(
            'see',
            'bookingCount',
            'movie',
            'movieCount',
            'userCount',
            'showCount',
            'bookings',
            'revenue',
            'profit',
            'userReviews'
        ));



    }

}
