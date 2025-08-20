<x-user-navbar>

</x-user-navbar>

<div class="container">
    <h2 id="show-heading" style="font-family: Saira, sans-serif;
  font-optical-sizing: auto;
  font-weight: 800;
  font-style: normal;
  font-variation-settings:
    wdth 100" class="text-dark mt-5">All Shows</h2>
    <div class="container" data-aos="zoom-out">
        <div class="row g-4 mt-3 mb-5">
            @if($sees != "")
                @foreach ($sees as $see)
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="custom-card">
                            {{-- Find movie based on show name --}}
                            @php
                                $movie = \App\Models\Movie::where('Movie_Name', $see->Show_Movie)->first();
                            @endphp

                            @if ($movie)
                                <img class="card-img" src="{{ asset('Movie/Upload/Images/' . $movie->Movie_Image) }}"
                                    alt="{{ asset('Movie/Upload/Images/' . $movie->Movie_Image) }}">
                            @else
                                <img class="card-img" src="default.jpg" alt="No Image Found">
                            @endif

                            <div class="textBox">
                                <p class="head">{{ $see->Show_Movie }}</p>
                                <span>{{ $movie->Movie_Category ?? 'Unknown Category' }}</span><br>
                                <button class="btn btn-primary btn-sm mt-2">
                                    @if($movie != "")
                                        <a class="text-decoration-none text-light" href="/Show/{{ $movie->Movie_id }}">Details</a>
                                    @endif
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
                      <div class="mt-3 mx-3">
    {{ $sees->links('pagination::bootstrap-5') }}
  </div>
            @endif
        </div>
    </div>
</div>

<x-footer></x-footer>