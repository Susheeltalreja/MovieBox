<title>About us</title>
<x-user-navbar></x-user-navbar>

<section class="py-5 bg-light">
    <div class="container">

        <!-- Title & Intro -->
        <h1 data-aos="fade-down" class="text-center display-4 fw-bold mb-3 mt-3">About <span style="color:#1E293B;">MOVIE BOX</span></h1>
        <p data-aos="fade-down" class="text-center text-muted fs-5 mx-auto px-3" style="max-width: 750px;">
            Your gateway to the world of cinema. Fast, secure, and smarter than ever — we simplify the way you book
            and experience movies.
        </p>
        <!-- Vision -->
        <div data-aos="fade-down" class="text-center my-5 px-3">
            <h2 class="fw-bold text-dark mb-3">Our Vision</h2>
            <p class="fs-5 text-secondary mx-auto" style="max-width: 850px;">
                To become the most trusted and intelligent cinema booking platform — where design meets innovation, and
                users are always in control of their movie journey.
            </p>
        </div>

        <!-- Experience Section -->
        <div class="row align-items-center mb-5 g-4">
            <div data-aos="fade-right" class="col-lg-6">
                <img src="{{ asset('asset/images/zinema6.jpg') }}" alt="Cinema Experience"
                    class="img-fluid rounded-4 shadow-sm w-100"
                    style="height: auto; max-height: 500px; object-fit: cover;">
            </div>
            <div data-aos="fade-left" class="col-lg-6">
                <h3 style="color:#1E293B;" class="fw-bold">Redefining Cinema Access</h3>
                <p class="fs-5 text-muted">
                    MovieTickets was born to eliminate friction from your movie experience. Forget long lines, sold-out
                    surprises, or endless browsing. We bring clarity, speed, and control to your fingertips.
                </p>
                <p class="text-secondary">
                    Whether you're a die-hard Marvel fan or a lover of indie films, we help you book the right movie —
                    at the right time — with confidence and convenience.
                </p>
            </div>
        </div>

        <!-- Features Cards -->
        <div class="row text-center mb-5 g-4">
            <div class="col-md-4">
                <div data-aos="flip-right" class="card h-100 border-2  bg-body-tertiary text-dark rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-warning">🎬 Fastest Movie Booking</h5>
                        <p>Book your favorite movie in under 30 seconds — choose the show, seats, and confirm. It's that
                            easy and instant.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div data-aos="flip-right" class="card h-100 border-2 bg-body-tertiary text-dark rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-warning">💳 Secure & Reliable Payments</h5>
                        <p>Pay confidently with bank-level encryption. All transactions are processed via trusted and
                            verified payment gateways.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div data-aos="flip-right" class="card h-100 border-2 bg-body-tertiary text-dark rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-warning">🎥 Watch Trailers Instantly</h5>
                        <p>Explore what's playing before you book — watch official trailers and get a glimpse of the
                            storyline directly on our platform.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<x-footer></x-footer>