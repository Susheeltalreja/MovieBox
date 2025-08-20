<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Show;
use App\Models\Ticket;
use function PHPUnit\Framework\returnArgument;
use Illuminate\Support\Facades\Validator;

class ShowController extends Controller
{
    public function Add_show()
    {
        $get = Movie::all();
        return view('Website.Admin.Addshow', [
            'moviename' => $get
        ]);

    }

    public function Add(Request $request)
    {
        $request->validate([
            'm_select' => 'required|string|max:255',
            'm_price_box' => 'required|integer',
            'm_price_platinum' => 'required|integer',
            'm_price_gold' => 'required|integer',
            'm_city' => 'required|string',
            'm_location' => 'required|string',
            'm_date' => 'required|date',
            'm_time' => 'required|date_format:H:i',
        ], [
            'm_select.required' => 'Please select a movie.',
            'm_price_box.required' => 'Box ticket price is required.',
            'm_price_platinum.required' => 'Platinum ticket price is required.',
            'm_price_gold.required' => 'Gold ticket price is required.',
            'm_city.required' => 'City field is required.',
            'm_location.required' => 'Location field is required.',
            'm_date.required' => 'Please select a date.',
            'm_time.required' => 'Please select a time.',
            'm_time.date_format' => 'The time must be in HH:MM format.',
        ]);
        $add = new Show();
        $add->Show_Movie = $request->m_select;
        $add->Box_Price = $request->m_price_box;
        $add->Platinum_Price = $request->m_price_platinum;
        $add->Gold_Price = $request->m_price_gold;
        $add->Show_City = $request->m_city;
        $add->Show_location = $request->m_location;
        $add->Show_Date = $request->m_date;
        $add->Show_Time = $request->m_time;
        $add->save();

        $ticket = new Ticket();
        $ticket->Total_Ticket = $request->m__total_ticket;
        $ticket->Box_Ticket = $request->m_ticket_box;
        $ticket->Platinum_Ticket = $request->m_ticket_platinum;
        $ticket->Gold_Ticket = $request->m_ticket_gold;
        $ticket->show_id = $add->Show_Id;
        $ticket->save();
        // $shows->ticket()->box_ticket;

        $shows = Show::with('ticket')->get();
        // echo "<pre>";
        // print_r($shows->toArray());
        // echo "<pre>";
        return redirect('/admin/Show_list')->with('Success', 'Added Successfully');


    }

    public function Show_name($Movie_id)
    {
        $movie = Movie::find($Movie_id);
        $see = Show::with('ticket')->where('Show_Movie', $movie->Movie_Name)->get();

        return view('Website.User.Show', [
            'result' => $see,
            'movie' => $movie

        ]);
    }
public function All_Show_name()
{
    $uniqueShows = Show::select('Show_Movie')
        ->groupBy('Show_Movie')
        ->paginate(20);

    return view('Website.User.All_Shows', [
        'sees' => $uniqueShows,
    ]);
}

    public function See_Show()
    {
        $sub = Show::paginate(20);
        return view('Website.Admin.Seeshow', [
            'show_list' => $sub,
        ]);
    }

    public function Delete_Show($id)
    {
        Show::findorfail($id)->delete();
        return redirect('/admin/Show_list')->with('Successed', 'Deleted Successfully');
    }

    public function Edit_Show($id)
    {
        $catch = Show::find($id);
        $batch = Movie::all();
        return view('Website.Admin.Edit_Show', [
            'throw' => $catch,
            'grow' => $batch
        ]);
    }

    public function Edit_Show_info(Request $request, $id)
    {
        $quick = Show::find($id);
        $quick->Show_Movie = $request->m_select;
        $quick->Box_Price = $request->m_price_box;
        $quick->Platinum_Price = $request->m_price_platinum;
        $quick->Gold_Price = $request->m_price_gold;
        $quick->Show_City = $request->m_city;
        $quick->Show_location = $request->m_location;
        $quick->Show_Date = $request->m_date;
        $quick->Show_Time = $request->m_time;
        $quick->save();
        return redirect('/admin/Show_list')->with('Successeds', 'Edit Successfully');
    }


    public function action(Request $request)
    {
        $ticketType = $request->input('ticket_type');
        $adultSeats = (int) $request->input('seats');
        $kidSeats = $request->has('is_kid') ? (int) $request->input('childrenseats', 0) : 0;
        $totalSeatsRequested = $adultSeats + $kidSeats;
        $showId = $request->input('show_id');

        if ($adultSeats <= 0 && $kidSeats <= 0) {
            return redirect()->back()->withErrors([
                'seat_error' => 'Please select at least one seat to book.',
            ])->withInput();
        }

        $ticket = Ticket::where('Show_Id', $showId)->first();

        if (!$ticket) {
            return redirect()->back()->withErrors(['seat_error' => 'Ticket information not found for this show.']);
        }

        $alreadyBooked = Booking::where('show_id', $showId)
            ->where('Ticket_Type', $ticketType)
            ->sum('Total_Buy');

        $available = 0;
        if ($ticketType == 'box') {
            $available = max(0, $ticket->Box_Ticket - $alreadyBooked);
        } elseif ($ticketType == 'platinum') {
            $available = max(0, $ticket->Platinum_Ticket - $alreadyBooked);
        } elseif ($ticketType == 'gold') {
            $available = max(0, $ticket->Gold_Ticket - $alreadyBooked);
        }

        if ($totalSeatsRequested > $available) {
            return redirect()->back()->withErrors([
                'seat_error' => "Only {$available} " . ucfirst($ticketType) . " seats are available.",
            ])->withInput();
        }

        $add = new Booking();
        $add->user_id = session('user_id');
        $add->Name = session('user_name');
        $add->Email = session('user_email');
        $add->Ticket_Type = $ticketType;
        $add->show_id = $showId;
        $add->Total_Buy = $totalSeatsRequested;
        $add->Paid_Seats = $adultSeats;
        $add->Kid_Seats = $kidSeats;
        $add->save();

        return redirect()->back()->with('success', 'Tickets booked successfully! Check your Profile.');
    }

    public function profile()
    {
        return view('Website.User.Profile');
    }

    public function delete_all_show()
    {
        Show::truncate();
        return redirect('/admin/Show_list')->with('hold', 'All Show Deleted Successfully');
    }



}


