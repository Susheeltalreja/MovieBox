<title>Add Show</title>
<x-admin-navbar>

</x-admin-navbar>

@if ($errors->any())
    <div id="success" class="alert alert-secondary">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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
            <form action="{{ url('/admin/Add_Show')}}" method="POST">
                @csrf
                <h2 id="head" class="fw-bold mt-2 mb-4">Add Show</h2>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="select" class="form-label">Select Movie</label>
                            <select id="movieSelect" name="m_select" required
                                class="form-control text-center border rounded py-1 px-2">
                                <option disabled selected>--Select Movie--</option>
                                @foreach($moviename as $name)
                                    <option value="{{ $name->Movie_Name }}">{{ $name->Movie_Name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_box" class="form-label">Box</label>
                            <input type="number" class="form-control move" name="m_price_box" id="m_box" step="10"
                                min="500" value="500" />
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_plat" class="form-label">Platinum</label>
                            <input type="text" class="form-control move" name="m_price_platinum" id="m_plat" step="10"
                                min="800" value="800" />
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_gold" class="form-label">Gold</label>
                            <input type="text" class="form-control move" name="m_price_gold" id="m_gold" step="10"
                                min="1200" value="1200" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="for_ticket" class="form-label">Total Ticket</label>
                            <input type="number" class="form-control move" name="m__total_ticket" id="for_ticket"
                                step="10" min="30" value="30" />
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m__to_box" class="form-label">Total box</label>
                            <input type="number" class="form-control move" name="m_ticket_box" id="m__to_box" step="10"
                                min="10" value="10" />
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_to_plat" class="form-label">Platinum</label>
                            <input type="text" class="form-control move" name="m_ticket_platinum" id="m_to_plat"
                                step="10" min="10" value="10" />
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3">
                            <label for="m_to_gold" class="form-label">Gold</label>
                            <input type="text" class="form-control move" name="m_ticket_gold" id="m_to_gold" step="10"
                                min="10" value="10" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_city" id="city"
                                aria-describedby="helpId" placeholder="City" />
                            <label for="city" class="form-label">City</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control move" name="m_location" id="locate"
                                aria-describedby="helpId" placeholder="Location" />
                            <label for="locate" class="form-label">Location</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control move" name="m_date" id="date"
                                aria-describedby="helpId" placeholder="Show Date" />
                            <label for="date" class="form-label">Show Date</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="time" class="form-control move" name="m_time" id="time"
                                aria-describedby="helpId" placeholder="Show Time">
                            <label for="time" class="form-label">Show Time</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end">
                    <button class="btn btn-outline-dark mt-2 px-3">Create Show</button>
                </div>
            </form>
        </div>
    </div>


</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('#movieSelect').select2({
            placeholder: '--Select Movie--',
            width: '100%'

        });
    });



    setTimeout(() => {

        let subscribe = document.getElementById('success');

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