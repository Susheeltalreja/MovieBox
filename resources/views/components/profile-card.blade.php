<section class="container py-5">
  <h3 class="mb-4 fw-bold ms-3">Account Info</h3>
  <div class="row g-4">

    @if(session()->has('user_role') && session('user_role') == 'admin')
    <div class="col-lg-4 col-md-4">
      <div class="card text-center">
      <div class="card-body">
        @if (session()->has('user_role') && session('user_role') == 'admin')
      <img height="60" width="60" src="{{ asset('asset/images/admin_logo.png') }}" class="rounded-circle mb-3"
      alt="Profile">
      @else
      <img height="60" width="60" src="{{ asset('asset/images/user_logo.png') }}" class="rounded-circle mb-3"
      alt="Profile">
      @endif
        <h5 class="fw-bold mb-2">{{ session('user_name') }}</h5>
        @if (session()->has('user_role') && session('user_role') == 'admin')
      <p class="btn-sm btn btn-success">Admin</p>
      @endif


        <ul class="list-group text-start">
        <li class="list-group-item"><strong>Email:</strong> {{ session('user_email') }}</li>
        <li class="list-group-item"><strong>Joined: </strong>{{  session('user_joined')->format('d M,Y') }}</li>
        @if ($movieCount > 0)
      <p class="btn btn-secondary btn-sm mt-3">Web Analysis</p>

      <li class="list-group-item"><strong>Total-User: </strong>{{ $userCount }}</li>
      <li class="list-group-item"><strong>Total-Movie: </strong>{{ $movieCount }}</li>
      <li class="list-group-item"><strong>Total-Show: </strong>{{ $showCount }}</li>
      <li class="list-group-item"><strong>Total-Booking: </strong>{{ $bookings }}</li>
      <li class="list-group-item"><strong>Profit: </strong>{{ number_format($profit) }}</li>
      @endif
        </ul>

      </div>
      </div>
    </div>

  @else
    <div class="col-lg-4 col-md-4">
      <div class="card text-center">
      <div class="card-body">
        @if (session()->has('user_role') && session('user_role') == 'admin')
      <img height="60" width="60" src="{{ asset('asset/images/admin_logo.png') }}" class="rounded-circle mb-3"
      alt="Profile">
      @else
      <img height="60" width="60" src="{{ asset('asset/images/user_logo.png') }}" class="rounded-circle mb-3"
      alt="Profile">
      @endif
        <h5 class="fw-bold mb-2">{{ session('user_name') }}</h5>
        @if (session()->has('user_role') && session('user_role') == 'admin')
      <p class="btn-sm btn btn-success">Admin</p>
      @endif


        <ul class="list-group text-start">
        <li class="list-group-item"><strong>Email:</strong> {{ session('user_email') }}</li>
        <li class="list-group-item"><strong>Joined: </strong>{{  session('user_joined')->format('d M,Y') }}</li>
        </ul>

      </div>
      </div>

      <div class="card mt-4 mb-3">
      <div class="card-body">
        <h6 class="fw-semibold mb-2">📝 Your Reviews</h6>

        <div style="max-height: 200px; overflow-y: auto;">
        @if($userReviews->count())
        @foreach($userReviews as $review)
        <div class="mb-3">
        <strong class="d-block">🎬 Movie: {{ $review->show_movie }}</strong>
        <span class="text-warning">⭐ Rating: {{ $review->rating }}/5</span>
        <p class="mb-0">🗒 Comment: {{ $review->comment }}</p>
        <hr>
        </div>
        @endforeach
      @else
      <p class="text-muted mb-0">No reviews submitted yet.</p>
      @endif
        </div>

      </div>
      </div>

    </div>
  @endif


    <!-- Bookings Section -->
    @if (session('user_role') === 'admin')
      @if(isset($movie) && $movie->isNotEmpty())
      <div class="col-md-8">
        <div class="table-responsive shadow rounded-3 mb-4" style="max-height: 535px; overflow-y: auto;">
        <table class="table table-hover align-middle text-center mb-0">
        <thead class="table-dark sticky-top">
        <tr>
          <th>#</th>
          <th>User ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Movie</th>
          <th>Time</th>
          <th>Qty</th>
          <th>Class</th>
          <th>Total</th>
        </tr>
        </thead>
        <tbody>
        @foreach($movie as $index => $booking)
        <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $booking->user_id }}</td>
        <td>{{ $booking->Name }}</td>
        <td>{{ $booking->Email }}</td>
        <td>{{ $booking->Show_Movie }}</td>
        <td>{{ \Carbon\Carbon::parse($booking->Show_Date . ' ' . $booking->Show_Time)->format('d M Y h:i A') }}</td>
        <td>{{ $booking->Total_Buy }}</td>
        <td>{{ ucfirst($booking->Ticket_Type) }}</td>
        <td>
        @php
        $type = strtolower($booking->Ticket_Type);
        $price = $type === 'box' ? $booking->Box_Price : ($type === 'platinum' ? $booking->Platinum_Price : $booking->Gold_Price);
        $total = $price * $booking->Total_Buy;
        @endphp
        Rs. {{ number_format($total) }}
        </td>
        </tr>
        @endforeach
        </tbody>
        </table>
        </div>
      </div>
      @else
      <div class="col-lg-8 mx-auto">
        <div class="position-relative d-flex flex-column justify-content-center align-items-center text-center"
        style="min-height: 300px; overflow: hidden;">

        <div class="tv-container">
        <div class="tv-screen">
        <div class="static"></div>
        <div class="error-text">NO BOOKING FOUND</div>
        </div>
        <div class="tv-stand"></div>
        </div>


        </div>
      </div>

      @endif

  @else
      @if(isset($see) && $see->isNotEmpty())
      <div class="col-md-8">
        <div style="max-height: 500px; overflow-y: auto;">
        @foreach($see as $index => $booking)
        <div class="card mb-3">
        <div class="card-header bg-light fw-semibold">
        🎟 Booking #{{ $index + 1 }} - {{ $booking->show->Show_Movie ?? 'N/A' }}
        </div>
        <div class="card-body">
        <div class="row g-2">
        <div class="col-sm-6">
        <strong>📍 City:</strong> {{ $booking->show->Show_City ?? 'N/A' }}
        </div>
        <div class="col-sm-6">
        <strong>⏰ Time:</strong> {{ \Carbon\Carbon::parse($booking->show->Show_Time)->format('h:i A') }}
        </div>
        <div class="col-sm-6">
        <strong>📅 Date:</strong> {{ \Carbon\Carbon::parse($booking->show->Show_Date)->format('M d, Y') }}
        </div>
        <div class="col-sm-6">
        <strong>🎟 Class:</strong>
        @php
        $bg = match ($booking->Ticket_Type) {
        'platinum' => 'bg-primary',
        'gold' => 'bg-warning text-dark',
        default => 'bg-dark',
        };
        @endphp
        <span class="badge {{ $bg }}">{{ ucfirst($booking->Ticket_Type) }}</span>
        </div>
        <div class="col-sm-6">
        <strong>🧾 Qty:</strong>
        {{ $booking->Paid_Seats }} Adult{{ $booking->Paid_Seats > 1 ? 's' : '' }},
        {{ $booking->Kid_Seats ?? 0 }} Kid{{ ($booking->Kid_Seats ?? 0) > 1 ? 's' : '' }}
        (Total: {{ $booking->Total_Buy }})
        </div>
        <div class="col-sm-6">
        <strong>💰 Total:</strong> Rs
        @php
        $price = match ($booking->Ticket_Type) {
        'box' => $booking->show->Box_Price ?? 0,
        'platinum' => $booking->show->Platinum_Price ?? 0,
        'gold' => $booking->show->Gold_Price ?? 0,
        default => 0,
        };
        $total = $price * $booking->Paid_Seats;
        @endphp
        {{ number_format($total) }}
        </div>
        </div>
        <a href="{{ route('movies.show', ['title' => $booking->show->Show_Movie]) }}"
        class="btn btn-sm btn-outline-secondary mt-3">
        View Movie Details →
        </a>
        </div>
        </div>
      @endforeach
        </div>
      </div>
      @else
      <div class="col-lg-8 d-flex justify-content-center align-items-center">
        <div class="loadered me-1">
        <div class="words">
        <span class="word">NO TICKET YET</span>
        <span class="word">BOOKING PENDING</span>
        <span class="word">SEAT UNRESERVED</span>
        <span class="word">NOT BOOKED</span>
        <span class="word">STILL AVAILABLE</span>
        <span class="word">WAITING FOR ACTION</span>
        </div>
        </div>
        <div class="🤚">
        <div class="👉"></div>
        <div class="👉"></div>
        <div class="👉"></div>
        <div class="👉"></div>
        <div class="🌴"></div>
        <div class="👍"></div>
        </div>
      </div>
      @endif
  @endif


  </div>
</section>

<style>
  .🤚 {
    --skin-color: #E4C560;
    --tap-speed: 0.6s;
    --tap-stagger: 0.1s;
    position: relative;
    width: 80px;
    height: 60px;
    margin-left: 80px;
  }

  .🤚:before {
    content: '';
    display: block;
    width: 180%;
    height: 75%;
    position: absolute;
    top: 70%;
    right: 20%;
    background-color: black;
    border-radius: 40px 10px;
    filter: blur(10px);
    opacity: 0.3;
  }

  .🌴 {
    display: block;
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0;
    left: 0;
    background-color: var(--skin-color);
    border-radius: 10px 40px;
  }

  .👍 {
    position: absolute;
    width: 120%;
    height: 38px;
    background-color: var(--skin-color);
    bottom: -18%;
    right: 1%;
    transform-origin: calc(100% - 20px) 20px;
    transform: rotate(-20deg);
    border-radius: 30px 20px 20px 10px;
    border-bottom: 2px solid rgba(0, 0, 0, 0.1);
    border-left: 2px solid rgba(0, 0, 0, 0.1);
  }

  .👍:after {
    width: 20%;
    height: 60%;
    content: '';
    background-color: rgba(255, 255, 255, 0.3);
    position: absolute;
    bottom: -8%;
    left: 5px;
    border-radius: 60% 10% 10% 30%;
    border-right: 2px solid rgba(0, 0, 0, 0.05);
  }

  .👉 {
    position: absolute;
    width: 80%;
    height: 35px;
    background-color: var(--skin-color);
    bottom: 32%;
    right: 64%;
    transform-origin: 100% 20px;
    animation-duration: calc(var(--tap-speed) * 2);
    animation-timing-function: ease-in-out;
    animation-iteration-count: infinite;
    transform: rotate(10deg);
  }

  .👉:before {
    content: '';
    position: absolute;
    width: 140%;
    height: 30px;
    background-color: var(--skin-color);
    bottom: 8%;
    right: 65%;
    transform-origin: calc(100% - 20px) 20px;
    transform: rotate(-60deg);
    border-radius: 20px;
  }

  .👉:nth-child(1) {
    animation-delay: 0;
    filter: brightness(70%);
    animation-name: tap-upper-1;
  }

  .👉:nth-child(2) {
    animation-delay: var(--tap-stagger);
    filter: brightness(80%);
    animation-name: tap-upper-2;
  }

  .👉:nth-child(3) {
    animation-delay: calc(var(--tap-stagger) * 2);
    filter: brightness(90%);
    animation-name: tap-upper-3;
  }

  .👉:nth-child(4) {
    animation-delay: calc(var(--tap-stagger) * 3);
    filter: brightness(100%);
    animation-name: tap-upper-4;
  }

  @keyframes tap-upper-1 {

    0%,
    50%,
    100% {
      transform: rotate(10deg) scale(0.4);
    }

    40% {
      transform: rotate(50deg) scale(0.4);
    }
  }

  @keyframes tap-upper-2 {

    0%,
    50%,
    100% {
      transform: rotate(10deg) scale(0.6);
    }

    40% {
      transform: rotate(50deg) scale(0.6);
    }
  }

  @keyframes tap-upper-3 {

    0%,
    50%,
    100% {
      transform: rotate(10deg) scale(0.8);
    }

    40% {
      transform: rotate(50deg) scale(0.8);
    }
  }

  @keyframes tap-upper-4 {

    0%,
    50%,
    100% {
      transform: rotate(10deg) scale(1);
    }

    40% {
      transform: rotate(50deg) scale(1);
    }
  }
</style>