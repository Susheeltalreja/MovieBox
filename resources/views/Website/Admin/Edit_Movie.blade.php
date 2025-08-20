<title>Edit Movie</title>
<x-admin-navbar>

</x-admin-navbar>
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
            <form action="{{url('/admin/Edit_Movie_info/' . $movies->Movie_id)}}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <h2 id="head" class="fw-bold mt-2 mb-4">Add Movie</h2>
                <h5 class="ms-1 fw-medium">Basic Information</h5>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_name" id="name" placeholder="Name"
                                value="{{ $movies->Movie_Name }}" />
                            <label for="name" class="form-label">Name</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_category" id="m_cate"
                                placeholder="Another Name" value="{{ $movies->Movie_Category }}" />
                            <label for="m_cate" class="form-label">Category</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_lang" id="lang"
                                aria-describedby="helpId" placeholder="Language"
                                value="{{ $movies->Movie_Language }}" />
                            <label for="lang" class="form-label">Language</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control move" name="m_relaese" id="release"
                                aria-describedby="helpId" placeholder="Relaese_Date"
                                value="{{ $movies->Movie_Date }}" />
                            <label for="release" class="form-label">Release_Date</label>
                        </div>
                    </div>
                </div>
                                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_duration" id="m_dura"
                                placeholder="Duration" value="{{ $movies->Movie_Duration }}" />
                            <label for="m_dura" class="form-label">Duration</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_rating" id="m_rate"
                                placeholder="Rating" value="{{ $movies->Movie_Rating }}" />
                            <label for="m_rate" class="form-label">Rating</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="desc" class="form-label ms-1">Description</label>
                    <textarea class="form-control move" name="m_description" id="desc" cols="0"
                        rows="4">{{ $movies->Movie_Description }}</textarea>
                </div>
                <h5 class="ms-1 fw-medium">Movie Links</h5>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="url" class="form-control move" name="m_trailer" id="trail"
                                aria-describedby="helpId" placeholder="Trailer (Youtube Embed)"
                                value="{{ $movies->Movie_Trailer }}" />
                            <label for="trail" class="form-label">Trailer (Youtube Embed)</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="url" class="form-control move" name="m_movie" id="movie"
                                aria-describedby="helpId" placeholder="Full Movie Link (Optional)"
                                value="{{ $movies->Movie_link }}">
                            <label for="movie" class="form-label">Full Movie Link (Optional)</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="file" class="form-control move" name="m_image">
                    <img src="{{ asset('Movie/Upload/Images' . $movies->Movie_Image) }}" height="50" width="50"
                        alt="No Image">
                </div>
                <div class="d-flex justify-content-end">
                    <button class="btn btn-outline-dark mt-2 px-3">Edit</button>
                </div>
            </form>
        </div>
    </div>

</div>


<x-footer>

</x-footer>