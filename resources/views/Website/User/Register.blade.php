<title>Register</title>
<link rel="shortcut icon" type="image/png" href="{{ asset('/asset/images/logo.png') }}" />
<link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('asset/css/register.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<div class="area">
    <ul class="circles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>

    @if(session('success'))
        <div id="sound" class="alert alert-success fade show">
            {{ session('success') }}
        </div>
    @endif


    @if ($errors->has('logemail') || $errors->has('logpass') || session('login_error'))
        <div class="container">
            <div id="sound" class="alert alert-danger fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        @if(str_contains($error, 'Email') || str_contains($error, 'Password'))
                            <li>{{ $error }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    @if ($errors->has('signname') || $errors->has('signemail') || $errors->has('signpass'))
        <div class="container">
            <div id="sound" class="alert alert-danger fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        @if(str_contains($error, 'Name') || str_contains($error, 'Email') || str_contains($error, 'Password'))
                            <li>{{ $error }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="section">
            <div class="container">
                <div class="row full-height justify-content-center">
                    <div class="col-12 text-center align-self-center py-5">
                        <div class="section pb-5 pt-5 pt-sm-2 text-center">
                            <h6 class="mb-0 pb-3"><span>Sign Up</span><span>Log In </span></h6>
                            <input class="checkbox" type="checkbox" id="reg-log" name="reg-log" />
                            <label for="reg-log"></label>
                            <div class="card-3d-wrap mx-auto">
                                <div class="card-3d-wrapper">
                                    <!-- SIGN UP FORM -->
                                    <div class="card-front">
                                        <div class="center-wrap">
                                            <div class="section text-center">
                                                <h4 class="mb-4 pb-3 mt-1">SIGN UP</h4>
                                                <form action="/Register" method="POST">
                                                    @csrf
                                                    <div class="form-group">
                                                        <input type="text" name="signname" class="form-style"
                                                            placeholder="Your Full Name" id="signup-name"
                                                            autocomplete="off" value="{{ old('signname')}}">
                                                        <i class="input-icon fa-solid fa-user"></i>
                                                    </div>
                                                    <div class="form-group mt-2">
                                                        <input type="email" name="signemail" class="form-style"
                                                            placeholder="Your Email" id="signup-email"
                                                            autocomplete="off" value="{{old('signemail')}}">
                                                        <i class="input-icon fa-solid fa-envelope"></i>
                                                    </div>
                                                    <div class="form-group mt-2">
                                                        <input type="password" name="signpass" class="form-style"
                                                            placeholder="Your Password" id="signup-pass"
                                                            autocomplete="off" value="{{ old('signpass')}}">
                                                        <i class="input-icon fa-solid fa-lock"></i>
                                                    </div>
                                                    <button type="submit" class="btn mt-4">Submit</button>
                                                </form>
                                                <p class="links mb-0 mt-4 text-center">Already Have an Account? <a
                                                        href="/Register" class="link">Login</a></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- LOGIN FORM -->
                                    <div class="card-back">
                                        <div class="center-wrap">
                                            <div class="section text-center">
                                                <h4 class="mb-4 pb-3 mt-1">LOGIN</h4>
                                                <form action="/login" method="POST">
                                                    @csrf
                                                    <div class="form-group">

                                                        <input type="email" name="logemail" class="form-style"
                                                            placeholder="Your Email" id="login-email"
                                                            autocomplete="off">
                                                        <i class="input-icon fa-solid fa-envelope"></i>
                                                    </div>
                                                    <div class="form-group mt-2">
                                                        <input type="password" name="logpass" class="form-style"
                                                            placeholder="Your Password" id="login-pass"
                                                            autocomplete="off">
                                                        <i class="input-icon fa-solid fa-lock"></i>
                                                    </div>
                                                    <button type="submit" class="btn mt-4">Submit</button>
                                                </form>
                                                <p class="links mb-0 mt-4 text-center">Don’t Have an Account? <a
                                                        href="/Register" class="link">Sign Up</a></p>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- card-3d-wrapper -->
                            </div> <!-- card-3d-wrap -->
                        </div>
                    </div>
                </div>
            </div>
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
    }, 3000);

    @if($errors->has('logemail') || $errors->has('logpass') || session('login_error'))
        document.getElementById('reg-log').checked = true;
    @endif
</script>