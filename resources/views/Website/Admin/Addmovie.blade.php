<title>Add Movie</title>
<x-admin-navbar>

</x-admin-navbar>

@if ($errors->any())
    <div id="sound" class="alert alert-secondary">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="container">

    <nav aria-label="breadcrumb" class="bread mt-5">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold"
                    href="/admin/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-semibold"
                    href="/admin/Movie_list">Movies</a></li>
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-medium" href="/admin/Add_Movie">Add
                    Movie</a></li>
        </ol>
    </nav>

    <div id="movie-form" class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow p-4" style="width: 100%; max-width:600px;">
            <form action="{{ url('/admin/Add')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <h2 id="head" class="fw-bold mt-2 mb-4">Add Movie</h2>
                <h5 class="ms-1 fw-medium">Basic Information</h5>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_name" id="name" placeholder="Name"
                                value="{{ old('m_name') }}" />
                            <label for="name" class="form-label">Name</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_category" id="m_cate"
                                placeholder="Another Name" value="{{ old('m_category') }}" />
                            <label for="m_cate" class="form-label">Category</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_lang" id="lang"
                                aria-describedby="helpId" placeholder="Language" value="{{ old('m_lang') }}" />
                            <label for="lang" class="form-label">Language</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control move" name="m_relaese" id="release"
                                aria-describedby="helpId" placeholder="Relaese_Date" value="{{ old('m_relaese') }}" />
                            <label for="release" class="form-label">Release_Date</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_duration" id="m_dura"
                                placeholder="Duration" value="{{ old('m_duration') }}" />
                            <label for="m_dura" class="form-label">Duration</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_rating" id="m_rate"
                                placeholder="Rating" value="{{ old('m_rating') }}" />
                            <label for="m_rate" class="form-label">Rating</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="desc" class="form-label ms-1">Description</label>
                    <textarea class="form-control move" name="m_description" id="desc" cols="0"
                        rows="4">{{ old('m_description') }}</textarea>
                </div>
                <h5 class="ms-1 fw-medium">Movie Links</h5>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="url" class="form-control move" name="m_trailer" id="trail"
                                aria-describedby="helpId" placeholder="Trailer (Youtube Embed)"
                                value="{{ old('m_trailer') }}" />
                            <label for="trail" class="form-label">Trailer (Youtube Embed)</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="url" class="form-control move" name="m_movie" id="movie"
                                aria-describedby="helpId" placeholder="Full Movie Link (Optional)"
                                value="{{ old('m_movie') }}">
                            <label for="movie" class="form-label">Full Movie Link (Optional)</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="file" class="form-control move" name="m_image">
                </div>
                <div class="d-flex justify-content-end">
                    <button class="btn btn-outline-dark mt-2 px-3">Add</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    setTimeout(() => {
        let alert = document.getElementById('sound');
        if (alert) {
            alert.style.transition = 'opacity 1s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 1000);
        }
    }, 1500);
</script>

<x-footer>

</x-footer>