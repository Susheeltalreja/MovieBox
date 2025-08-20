<title>Contact us</title>
<x-user-navbar></x-user-navbar>

<!-- Hero Section -->
<section class="contact-hero">
    <h1 class="display-4 fw-bold mb-3">Contact Us</h1>
    <div style="display: flex; justify-content: center; align-items: center;">
        <button class="buttoning">
            <a href="{{ url('/') }}" class="text-decoration-none text-light">Home</a>
        </button>
    </div>
</section>

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none" class="responsive-wave">
    <path fill="#1E293B" fill-opacity="1" d="M0,192L1440,32L1440,0L0,0Z"></path>
</svg>

<!-- Google Map -->
<div class="container ">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.87060132762!2d67.01089209999999!3d24.868268699999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33fb6a387a76f%3A0x94335a063814113e!2zUmFtemFuIFdlaWdoYnJpZGdlINix2YXYttin2YYg2qnYp9mG2bnYpw!5e0!3m2!1sen!2s!4v1754306230487!5m2!1sen!2s"
        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<!-- Info + Form -->
<div class="container my-5">
    <div class="row">
        <!-- Info Box -->
        <div data-aos="zoom-in-right" id="holo" class="col-lg-6 mb-3">
            <div class="info-box p-5 bg-light rounded-4 shadow-sm">
                <h3 class="mb-3 fw-bold">Contact Information</h3>

                <p>
                    <strong><i class="fas fa-phone-alt me-2 text-black"></i>Phone:</strong> +92 327 2487884
                </p>
                <p>
                    <strong><i class="fas fa-envelope me-2 text-black"></i>Email:</strong> support@movietickets.com
                </p>
                <p>
                    <strong><i class="fas fa-map-marker-alt me-2 text-black"></i>Location:</strong> V296+892, Street 1,
                    Jinnahabad Jinnahabad 2, Karachi, Pakistan
                </p>
                <p>
                    <strong><i class="fas fa-clock me-2 text-black"></i>Hours:</strong> Mon - Sat, 10AM - 10PM
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div data-aos="zoom-in-left" class="col-lg-6 mb-4">
            <div class="form-box">
                <h2 class="text-light fw-bold mb-4">Get In Touch</h2>
                <form method="POST" action="/save_contact">
                    @if ($errors->any())
                        <div id="success" class="alert alert-secondary">
                            @foreach ($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                        </div>
                    @endif
                    @if (session('Complete'))
                        <div id="success" class="alert alert-secondary">
                            {{ session('Complete') }}
                        </div>
                    @endif
                    @csrf
                    <div class="mb-3 form-floating">
                        <input type="text" name="name" placeholder="Name" class="form-control" required>
                        <label for="form-label">Name</label>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="email" name="email" placeholder="Email" class="form-control" required>
                        <label for="form-label">Email</label>

                    </div>
                    <div class="mb-3 form-floating">
                        <input type="text" name="subject" placeholder="Subject" class="form-control" value{{ old('subject') }}>
                        <label for="form-label">Subject</label>
                    </div>
                    <div class="mb-3">
                        <textarea name="message" rows="5" placeholder="Your Message"
                            class="form-control">{{ old('message') }}</textarea>
                    </div>
                    <button style="background-color: #000000ff; border-radius: 5px;" type="submit"
                        class="w-100 py-2 text-light">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        let dot = document.getElementById('success');
        if (dot) {
            dot.style.transition = 'opacity 1s ease';
            dot.style.opacity = '0';
            setTimeout(() => {
                dot.style.display = 'none';
            }, 600);
        }
    }, 2800);
</script>

<x-footer>

</x-footer>