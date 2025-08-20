<x-user-navbar>

</x-user-navbar>

<x-preloader></x-preloader>
<!-- Hero Section -->
<div id="hero-sec">
  <div class="row justify-content-center">
    <div class="col-md-10 text-center mt-5">
      <h1 id="hero-head" class="text-light">Discover Upcoming Releases</h1>
      <h3 id="hero-sub" class="text-light">Stay ahead — never miss a blockbuster again</h3>
      @if (session()->has('user_id'))
      <a class="text-decoration-none" href="{{ url('/All_Movies')}}">
      <button class="bot mt-3">Explore Movies</button> </a>
      <a class="text-decoration-none text-light" href="{{url('/All_Show')}}"><button class="bot mt-3">Explore
        Shows</button></a>
    @else
      <a class="text-decoration-none" href="{{ url('/Register')}}">
      <button class="bot mt-3">Register</button> </a>
    @endif
    </div>
  </div>
</div>

@if(!session()->has('user_id'))

  <div class="check"></div>

@else

  <div class="container">
    <h2 id="show-heading" style="font-family: Saira, sans-serif;
    font-optical-sizing: auto;
    font-weight: 800;
    font-style: normal;
    font-variation-settings:
    wdth 100" class="text-dark mt-5">🎬New Shows</h2>
    <div data-aos="zoom-in-down" class="container">
    <div class="row g-4 mt-3 mb-5">
      @foreach ($newShows->take(6) as $movie)
      <div class="col-sm-12 col-md-6 col-lg-4">
      <div class="custom-card">
      <img class="card-img" src="{{ asset('Movie/Upload/Images/' . $movie->Movie_Image) }}"
      alt="{{ asset('Movie/Upload/Images/' . $movie->Movie_Image) }}">
      <div class="textBox">
      <p class="head">{{ $movie->Movie_Name }}</p>
      <span>{{ $movie->Movie_Category }}</span><br>
      <button class="cssbuttons-io mt-2">
        <span>
        <a class="text-decoration-none text-light" href="/Show/{{ $movie->Movie_id }}">Details</a></span>
      </button>
      </div>
      </div>
      </div>
    @endforeach
    </div>
    </div>
    @if($newShows->isEmpty())
    <p>No new shows found</p>
@endif

    <h2 id="rated-heading" style="font-family: Saira, sans-serif;
    font-optical-sizing: auto;
    font-weight: 800;
    font-style: normal;
    font-variation-settings:
    wdth 100" class="text-dark mt-5">⚡Top Rated Movies</h2>

@if ($Check->count())
<div data-aos="zoom-in-down" class="container">
  <div class="row g-4 mt-3 mb-5">
    @foreach ($Check as $check)
    <div class="col-sm-12 col-md-6 col-lg-4 d-flex justify-content-center">
      <div class="custom-card">
        <img class="card-img" src="{{ asset('Movie/Upload/Images/' . $check->Movie_Image) }}"
             alt="{{ $check->Movie_Name }}">
        <div class="textBox">
          <p class="head">{{ $check->Movie_Name }}</p>
          <span>{{ $check->Movie_Category }}</span><br>
          <button class="cssbuttons-io mt-2">
            <span>
              <a class="text-decoration-none text-light" href="/Show/{{ $check->Movie_id }}">Details</a>
            </span>
          </button>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@else
  <p class="mt-5">No top-rated movies found.</p>
@endif




  </div>
@endif

<x-footer>

</x-footer>