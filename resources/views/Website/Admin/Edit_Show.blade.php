<title>Edit Show</title>
<x-admin-navbar>

</x-admin-navbar>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container">


    <nav aria-label="breadcrumb" class="bread mt-5">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold"
                    href="/admin/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-semibold"
                    href="/admin/Show_list">Shows</a></li>
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-medium" href="/admin/Add_Show">Add
                    Show</a></li>
        </ol>
    </nav>


    <div id="movie-form" class="container d-flex justify-content-center align-items-center mt-5">
        <div class="card shadow p-4" style="width: 100%; max-width:600px;">
            <form action="{{ url('/admin/Edit_Show_Info/' . $throw->Show_Id) }}" method="POST">
                @csrf
                @method('PUT')
                <h2 id="head" class="fw-bold mt-2 mb-4">Edit Show</h2>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="select" class="form-label">Select Movie</label>
                            <select id="movieSelect" name="m_select"
                                class="form-control text-center border rounded py-1 px-2">
                                <option value="">--Select Movie--</option>
                                @foreach($grow as $Grow)
                                    <option value="{{ $Grow->Movie_Name }}" {{ $Grow->Movie_Name == $throw->Show_Movie ? 'selected' : '' }}>
                                        {{ $Grow->Movie_Name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-2">Selected Movie: <b>{{ $throw->Show_Movie }}</b></p>


                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_box" class="form-label">Box</label>
                            <input type="number" class="form-control move" name="m_price_box" id="m_box" step="10"
                                value="{{ $throw->Box_Price }}" />
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_plat" class="form-label">Platinum</label>
                            <input type="text" class="form-control move" name="m_price_platinum" id="m_plat" step="10"
                                value="{{ $throw->Platinum_Price }}" />
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_gold" class="form-label">Gold</label>
                            <input type="text" class="form-control move" name="m_price_gold" id="m_gold" step="10"
                                value="{{ $throw->Gold_Price }}" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_city" id="city"
                                aria-describedby="helpId" placeholder="City" value="{{ $throw->Show_City }}" />
                            <label for="city" class="form-label">City</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_location" id="locate"
                                aria-describedby="helpId" placeholder="Location" value="{{ $throw->Show_location}}" />
                            <label for="locate" class="form-label">Location</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control move" name="m_date" id="date"
                                aria-describedby="helpId" placeholder="Show Date" value="{{ $throw->Show_Date }}" />
                            <label for="date" class="form-label">Show Date</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="time" class="form-control move" name="m_time" id="time"
                                aria-describedby="helpId" placeholder="Show Time" value="{{ $throw->Show_Time}}">
                            <label for="time" class="form-label">Show Time</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end">
                    <button class="btn btn-outline-dark mt-2 px-3">Update Show</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>




    setTimeout(() => {

        $(document).ready(function () {
            $('#movieSelect').select2({
                placeholder: '--Select Movie--',
                allowClear: true,
                width: '100%'
            });
        });

        let subscribe = document.getElementById('success');

        if (subscribe) {
            subscribe.style.transition = 'opacity 1s ease';
            subscribe.style.opacity = '0';
            setTimeout(() => {
                subscribe.style.display = 'none';
            }, 1000);
        }
    }, 1100);

</script>

<x-footer>

</x-footer>