<title>All Movies</title>
<x-user-navbar>

</x-user-navbar>

<div class="container mt-4">

  <h2 class="mt-5">🎬 All Movies</h2>

  <div data-aos="zoom-out-up" class="row mt-3 mb-5">
    @foreach ($add as $check)
    <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
      <div class="outer-card">
      <div class="inner-card">
        <img class="responsive-img" height="500" width="500"
        src="{{ asset('Movie/Upload/Images/' . $check->Movie_Image) }}"
        alt="{{ asset('Movie/Upload/Images/' . $check->Movie_Image) }}">

        <div class="textBox">
        <p class="head">{{ $check->Movie_Name }}<br>
          <span>{{ $check->Movie_Category}}</span>
        </p>
        <button class="btn">
          <a class="text-decoration-none text-light" href="/film/{{ $check->Movie_id }}">Details</a>
        </button>

        </div>
      </div>
      </div>
    </div>
  @endforeach
  </div>
  <div class="mt-3 mx-3">
    {{ $add->links('pagination::bootstrap-5') }}
  </div>

</div>


<x-footer>

</x-footer>