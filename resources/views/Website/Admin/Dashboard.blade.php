<title>Dashboard</title>
<x-admin-navbar>

</x-admin-navbar>

<x-admin_loader>

</x-admin_loader>

<div class="container">

  <nav aria-label="breadcrumb" class="bread mt-5 ms-3">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold" href="/admin/Profile">Admin</a></li>
      <li class="breadcrumb-item"><a class="text-dark text-decoration-none" href="/admin/Dashboard">Dashboard</a></li>
    </ol>
  </nav>

  <div id="row-1" class="row mt-4">
    <div class="d-flex justify-content-between">
      <h1 id="heading" class="text-center mb-4">Admin Dashboard</h1>
      @if (session()->has('user_name'))
      <span id="para" class="text-end fw-medium text-muted">
      👋 Welcome back, {{ ucfirst(session('user_name')) }}
      </span>
    @endif
    </div>
  </div>

  <div id="mal" class="row mt-5">

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Movie</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">{{$movie}}</h2>
      </div>
    </div>

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Show</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">{{$show}}</h2>
      </div>
    </div>

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Users</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">{{ $user }}</h2>
      </div>
    </div>

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Total Booking</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">{{ $book }}</h2>
      </div>
    </div>
  </div>

  <div id="mal" class="row">

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Total Review</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">{{ $review }}</h2>
      </div>
    </div>

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Today Revenue</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">Rs {{ number_format($todayRevenue) }}</h2>
      </div>
    </div>

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Today Profit</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">Rs {{ number_format($todayProfit) }}</h2>
      </div>
    </div>

    <div data-aos="zoom-in" class="col-lg-3 mb-4">
      <div class="bg-white border shadow rounded-3 p-4 dash-box">
        <p id="dash-head" class="text-muted small mb-1">Total Revenue</p>
        <h2 id="dash-Sub" class="h3 fw-bold text-primary mb-0">Rs {{ number_format($totalRevenue) }}</h2>
      </div>
    </div>

  </div>

  <div class="row mt-4">
    <div class="col-12">
      <h4 id="sol" class="mb-3 fw-semibold">⚡ Quick Actions</h4>
    </div>

    <div data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-delay="300" data-aos-offset="0"
      class="col-lg-2 col-md-4 col-sm-6 mb-3">
      <a href="/admin/Add_Movie" class="text-decoration-none">
        <div class="quick-action border rounded-3 shadow-sm py-3 text-center bg-white">
          <span class="fw-semibold text-dark">➕ Add Movie</span>
        </div>
      </a>
    </div>

    <div data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-delay="300" data-aos-offset="0"
      class="col-lg-2 col-md-4 col-sm-6 mb-3">
      <a href="/admin/Add_Show" class="text-decoration-none">
        <div class="quick-action border rounded-3 shadow-sm py-3 text-center bg-white hover-shadow transition-all">
          <span class="fw-semibold text-dark">🎥 Add Show</span>
        </div>
      </a>
    </div>

    <div data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-delay="300" data-aos-offset="0"
      class="col-lg-2 col-md-4 col-sm-6 mb-3">
      <a href="/admin/Movie_list" class="text-decoration-none">
        <div class="quick-action border rounded-3 shadow-sm py-3 text-center bg-white hover-shadow transition-all">
          <span class="fw-semibold text-dark">🎞 Manage Movie</span>
        </div>
      </a>
    </div>

    <div data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-delay="300" data-aos-offset="0"
      class="col-lg-2 col-md-4 col-sm-6 mb-3">
      <a href="/admin/Show_list" class="text-decoration-none">
        <div class="quick-action border rounded-3 shadow-sm py-3 text-center bg-white hover-shadow transition-all">
          <span class="fw-semibold text-dark">🎬 Manage Show</span>
        </div>
      </a>
    </div>

    <div data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-delay="300" data-aos-offset="0"
      class="col-lg-2 col-md-4 col-sm-6 mb-3">
      <a href="/admin/User_list" class="text-decoration-none">
        <div class="quick-action border rounded-3 shadow-sm py-3 text-center bg-white hover-shadow transition-all">
          <span class="fw-semibold text-dark">👥 View Users</span>
        </div>
      </a>
    </div>

    <div data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-delay="300" data-aos-offset="0"
      class="col-lg-2 col-md-4 col-sm-6 mb-3">
      <a href="/admin/Review_list" class="text-decoration-none">
        <div class="quick-action border rounded-3 shadow-sm py-3 text-center bg-white hover-shadow transition-all">
          <span class="fw-semibold text-dark">⭐ Manage Reviews</span>
        </div>
      </a>
    </div>
  </div>
  @if ($super->isNotEmpty())
    <div class="mt-4">
    <h4 id="sol" class="mb-3">🕘 Recent Bookings</h4>
    <div id="tab" class="table-responsive shadow rounded-3 mb-4" style="height: 300px; overflow-y: auto;">
      <table class="table table-hover align-middle text-center mb-0">
      <thead class="table-dark sticky-top">
        <tr>
        <th>Id</th>
        <th>User_Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Movie</th>
        <th>Date,Time</th>
        <th>Ticket</th>
        <th>Class</th>
        <th>Total</th>
        </tr>
      </thead>
      <tbody>
        @forelse($super as $supers)
      <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $supers->user_id }}</td>
      <td>{{ $supers->Name }}</td>
      <td>{{ $supers->Email }}</td>
      <td>{{ $supers->Show_Movie }}</td>
      <td>{{ \Carbon\Carbon::parse($supers->Show_Time)->format('h:i A') }}</td>
      <td>{{ $supers->Total_Buy }}</td>
      <td>{{ $supers->Ticket_Type }}</td>
      <td>
        @php
      $type = strtolower($supers->Ticket_Type);
      $price = 0;
      if ($type === 'box') {
      $price = $supers->Box_Price;
      } elseif ($type === 'platinum') {
      $price = $supers->Platinum_Price;
      } elseif ($type === 'gold') {
      $price = $supers->Gold_Price;
      }
      $total = $price * $supers->Total_Buy;
      @endphp
        Rs. {{ number_format($total) }}
      </td>
      </tr>
      @empty
      <tr>
      <td colspan="9">No bookings found</td>
      </tr>
      @endforelse
      </tbody>
      </table>
    </div>
    </div>
  @endif


</div>

<x-footer>

</x-footer>