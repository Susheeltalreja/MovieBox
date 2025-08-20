<title>Show</title>
<x-user-navbar>

</x-user-navbar>



<div class="background"></div>


<div class="container">

    <nav aria-label="breadcrumb" class="bread mt-5">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold" href="/">Home</a></li>
            @if ($result->isNotEmpty())
                <li class="breadcrumb-item active fw-bold" aria-current="page">
                    {{ $result->first()->Show_Movie }}
                </li>
            @endif
        </ol>
    </nav>

</div>
<div class="container mt-3">
    @if ($errors->has('seat_error'))
        <div id="zub" class="alert alert-danger mt-2">
            {{ $errors->first('seat_error') }}
        </div>
    @endif

    @if (session('success'))
        <div id="zub" class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif
    <div class="row mt-4">
        <h2 class="mb-3">Book Now</h2>
        <div class="row">
            @foreach ($result as $see)
                @php
                    $ticket = $see->ticket;

                    $bookedBox = \App\Models\Booking::where('show_id', $see->Show_Id)->where('Ticket_Type', 'box')->sum('Total_Buy');
                    $bookedPlatinum = \App\Models\Booking::where('show_id', $see->Show_Id)->where('Ticket_Type', 'platinum')->sum('Total_Buy');
                    $bookedGold = \App\Models\Booking::where('show_id', $see->Show_Id)->where('Ticket_Type', 'gold')->sum('Total_Buy');

                    $availableBox = max(0, ($ticket->Box_Ticket ?? 0) - $bookedBox);
                    $availablePlatinum = max(0, ($ticket->Platinum_Ticket ?? 0) - $bookedPlatinum);
                    $availableGold = max(0, ($ticket->Gold_Ticket ?? 0) - $bookedGold);

                    $SoldOut = $availableBox == 0 && $availablePlatinum == 0 && $availableGold == 0;
                @endphp
                <div class="col-lg-6 col-md-12 col-sm-12 mb-4">
                    <div class="p-4 rounded-4 border shadow bg-tertiary text-dark d-flex flex-column">
                        <h3 class="mb-2 ms-2"><b>{{ $see->Show_Movie }}</b></h3>

                        <div class="show-details bg-light p-3 rounded-3 mb-1 shadow-sm">
                            <h5 class="fw-bold mb-3 text-dark">🎬 Show Details</h5>

                            <div class="d-flex justify-content-between mb-2">
                                <span>🌇 <strong>City</strong></span>
                                <span class="text-muted">{{ $see->Show_City }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>🏢 <strong>Location</strong></span>
                                <span class="text-muted">{{ $see->Show_location }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>🌫 <strong>Date</strong></span>
                                <span class="text-muted">{{ $see->Show_Date }}</span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span>🧭 <strong>Time</strong></span>
                                <span
                                    class="text-muted">{{ \Carbon\Carbon::parse($see->Show_Time)->format('h:i A') }}</span>
                            </div>

                            @if (!$SoldOut)
                                <h5 class="fw-bold mb-3 mt-3">🎟️ Ticket Info:</h5>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div><span class="me-1">🟧</span><strong>Box</strong></div>
                                    <div class="text-muted">
                                        {{ $ticket->Box_Ticket ?? 0 }}
                                        <small>(Available: {{ $availableBox }})</small>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div><span class="me-1">🔷</span><strong>Platinum</strong></div>
                                    <div class="text-muted">
                                        {{ $ticket->Platinum_Ticket ?? 0 }}
                                        <small>(Available: {{ $availablePlatinum }})</small>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div><span class="me-1">🟡</span><strong>Gold</strong></div>
                                    <div class="text-muted">
                                        {{ $ticket->Gold_Ticket ?? 0 }}
                                        <small>(Available: {{ $availableGold }})</small>
                                    </div>
                                </div>

                                <form action="/action" method="post" class="mt-3 show-form">
                                    @csrf
                                    <input type="hidden" name="show_id" value="{{ $see->Show_Id }}">

                                    <select name="ticket_type" class="form-select rounded-3 mt-2" required>
                                        <option disabled selected>Select Ticket Type</option>
                                        <option value="box">Box - {{ $see->Box_Price }}</option>
                                        <option value="platinum">Platinum - {{ $see->Platinum_Price }}</option>
                                        <option value="gold">Gold - {{ $see->Gold_Price }}</option>
                                    </select>

                                    <label class="form-label mt-3">Select Seats:</label>
                                    <input type="number" name="seats" class="form-control rounded-3" min="1" required>

                                    <label class="form-check mt-2">
                                        <input class="form-check-input kid-checkbox" type="checkbox" name="is_kid" value="1">
                                        Booking for a kid (under 12 years)?
                                    </label>

                                    <div class="seats-child mt-2" style="display: none;">
                                        <label class="form-label">Select Kid Seats:</label>
                                        <input type="number" name="childrenseats" class="form-control rounded-3" value="1"
                                            min="1">
                                    </div>

                                    <div class="d-flex justify-content-end mt-3">
                                        <button class="fancy" type="submit">
                                            <span class="top-key"></span>
                                            <span class="text">Buy Tickets</span>
                                            <span class="bottom-key-1"></span>
                                            <span class="bottom-key-2"></span>
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="d-flex align-items-center justify-content-center mt-4" style="min-height: 120px;">
                                    <div class="alert alert-dark text-center fw-bold m-0 w-100">
                                        🎟 All tickets for this show are <span class="text-uppercase">Sold Out</span>.
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@if ($result->isEmpty())
    <div class="container">
        <div class="alert alert-primary">Currently no show available for this movie.</div>
        @if(isset($movie))
            <div class="section_show mb-4">
                <h3 id="how">Official Trailer</h3>
                <div class="trailer">
                    <iframe style="height: 530px !important;" src="{{ $movie->Movie_Trailer }}"
                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>
            <div class="btn-lg d-flex justify-content-end"><a class="text-decoration-none btn btn-dark"
                    href="/film/{{ $movie->Movie_id }}">Movie Details</a></div>

        @endif
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.show-form').forEach(form => {
            const checkbox = form.querySelector('.kid-checkbox');
            const childInput = form.querySelector('.seats-child');

            if (checkbox && childInput) {
                checkbox.addEventListener('change', function () {
                    if (this.checked) {
                        childInput.style.display = 'block';
                    } else {
                        childInput.style.display = 'none';
                    }
                });
            }
        });
    });

    setTimeout(() => {
        let subscribe = document.getElementById('zub');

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