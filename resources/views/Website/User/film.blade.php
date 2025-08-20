<title>Film</title>
<x-user-navbar>

</x-user-navbar>
@if (session('success'))
  <div id="del" class="alert alert-secondary">
    {{ session('success') }}
  </div>
@endif
<div class="container">

  <nav aria-label="breadcrumb" class="bread mt-5">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold" href="/">Home</a></li>
      <li class="breadcrumb-item"><a class="text-dark text-decoration-none" href="/All_Movies">Movies</a></li>
      <li class="breadcrumb-item"><a class="text-dark text-decoration-none text-muted"
          href="">{{ $gets->Movie_Name }}</a></li>
    </ol>
  </nav>

  <div class="container d-flex justify-content-start">
    <div class="movie-card flex-wrap">

      <!-- Image -->
      <div class="movie-icon-container">
        <a href="#" onclick="openModal(event)">
          <img class="movie-icon" src="{{ asset('Movie/Upload/images/' . $gets->Movie_Image) }}"
            alt="{{ asset('Movie/Upload/images/' . $gets->Movie_Image) }}">
        </a>
      </div>

      <!-- Details -->
      <div class="movie-details">
        <h2>{{ $gets->Movie_Name }}</h2>
        <p>{{ $gets->Movie_Description }}</p>
        <p><strong>Category:</strong> {{ $gets->Movie_Category }}</p>
        <p><strong>Language:</strong> {{ $gets->Movie_Language }}</p>
        <p><strong>Duration:</strong> {{ $gets->Movie_Duration }}</p>
        <p class="rating">{{ $gets->Movie_Rating }}</p>
        <a href="{{ $gets->Movie_link }}" class="trailer-btn">
          💻 <span>Watch full Movie</span>
        </a>
      </div>

    </div>
  </div>




  <!-- Trailer -->
  <div class="section_show mt-3">
    <h3 id="how">Official Trailer</h3>
    <div class="trailer">
      <iframe style="height: 530px !important;" src="{{ $gets->Movie_Trailer }}"
        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy">
      </iframe>
    </div>
  </div>

  <!-- Reviews -->
  @if(session()->has('user_id'))
    <form action="{{ route('reviews.store') }}" method="POST" class="review-box mt-4">
    @csrf
    <h3>Leave a Review</h3>

    <div class="mb-3">
      <label for="rating" class="form-label fw-semibold">Your Rating:</label>
      <select name="rating" id="rating" class="form-select" required>
      <option value="">Select a rating</option>
      <option value="1">⭐ 1</option>
      <option value="2">⭐ 2</option>
      <option value="3">⭐ 3</option>
      <option value="4">⭐ 4</option>
      <option value="5">⭐ 5</option>
      </select>
    </div>

    <input type="hidden" name="user_id" value="{{ session('user_id') }}">
    <input type="hidden" name="show_movie" value="{{ $gets->Movie_Name }}">

    <div class="mb-3">
      <label for="comment" class="form-label fw-semibold">Your Comment:</label>
      <textarea name="comment" id="comment" class="form-control" rows="3" placeholder="Share your thoughts..."
      required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Submit Review</button>
    </form>
  @endif

  <div class="mt-5">
    <h4>📢 Reviews for "{{ $gets->Movie_Name }}"</h4>

    @if($movieReviews->count())
      @foreach($movieReviews as $review)
      <div class="review my-3">
        <strong>{{ $review->user->User_Name }}</strong>
        <span class="rating">⭐ {{ $review->rating }}/5</span>
        <p>{{ $review->comment }}</p>
      </div>
      @endforeach
  @else
    <p class="text-muted">No reviews yet for this movie.</p>
  @endif
  </div>

</div>

<div id="imageModal" class="modal">
  <span class="close-btn" onclick="closeModal()">×</span>
  <img class="modal-content" id="modalImage">
</div>

</div>

<script>
  function openModal(event) {
    event.preventDefault(); // Prevent default link behavior
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImage");
    const imgSrc = event.currentTarget.querySelector('img').src;
    modal.style.display = "block";
    modalImg.src = imgSrc;
  }

  function closeModal() {
    document.getElementById("imageModal").style.display = "none";
  }


  setTimeout(() => {

    let subscribe = document.getElementById('del');

    if (subscribe) {
      subscribe.style.transition = 'opacity 1s ease';
      subscribe.style.opacity = '0';
      setTimeout(() => {
        subscribe.style.display = 'none';
      }, 1000);
    }
  }, 1500);

</script>

<x-footer>

</x-footer>