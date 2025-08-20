<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Register;
use App\Models\Show;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
public function Dash()
{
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

    $movieCount = Movie::count();
    $reviewCount = Review::count();
    $userCount = Register::count();
    $showCount = Show::count();

    $today = Carbon::today();

    $todayBookings = DB::table('booking')
        ->whereDate('created_at', $today)
        ->get();

    $todayRevenue = 0;
    foreach ($todayBookings as $booking) {
        $type = ucfirst(strtolower($booking->Ticket_Type));
        $qty = (int) $booking->Total_Buy;
        $show = DB::table('shows')->where('Show_Id', $booking->show_id)->first();

        if ($show) {
            $column = $type . '_Price';
            $price = isset($show->$column) ? (int) $show->$column : 0;
            $todayRevenue += $qty * $price;
        }
    }
    $todayProfit = round($todayRevenue * 0.10);

    $allBookings = DB::table('booking')->get();

    $totalRevenue = 0;
    foreach ($allBookings as $booking) {
        $type = ucfirst(strtolower($booking->Ticket_Type));
        $qty = (int) $booking->Total_Buy;
        $show = DB::table('shows')->where('Show_Id', $booking->show_id)->first();

        if ($show) {
            $column = $type . '_Price';
            $price = isset($show->$column) ? (int) $show->$column : 0;
            $totalRevenue += $qty * $price;
        }
    }
    $totalProfit = round($totalRevenue * 0.10);

    return view('Website.Admin.Dashboard', [
        'movie' => $movieCount,
        'user' => $userCount,
        'show' => $showCount,
        'book' => $todayBookings->count(),
        'todayRevenue' => $todayRevenue,
        'todayProfit' => $todayProfit,
        'totalRevenue' => $totalRevenue,
        'totalProfit' => $totalProfit,
        'super' => $movie,
        'review' => $reviewCount
    ]);
}


}
