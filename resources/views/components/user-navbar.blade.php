<!doctype html>
<html lang="en">

<head>
    <title>Home</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link rel="icon" type="image/png" href="{{ asset('/asset/images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('../asset/css/web.css') }}">
    <link rel="stylesheet" href="{{ asset('../asset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

</head>

<body>

    <nav id="nav" class="navbar navbar-expand-sm">
        <div class="container">
            <img id="nav-img" src="../asset/images/logo.png" height="90" width="140" alt="">

                <button class="navbar-toggler d-lg-none" type="button" aria-label="Toggle navigation" id="toggler">
                    <span class="line top"></span>
                    <span class="line middle"></span>
                    <span class="line bottom"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav ms-auto mt-5 mt-lg-0">
                        <li class="nav-item">
                            <a id="lists" class="nav-link active" href="/" aria-current="page">Home</a>
                        </li>
                        <li class="nav-item">
                            <a id="lists" class="nav-link active" href="/About">About us</a>
                        </li>
                        <li class="nav-item">
                            <a id="lists" class="nav-link active" href="/All_Movies" aria-current="page">Movies</a>
                        </li>
                        <li class="nav-item">
                            <a id="lists" class="nav-link active" href="/All_Show">Shows</a>
                        </li>
                        @if (session()->has('user_id'))
                            <li class="nav-item">
                                <a id="lists" class="nav-link active" href="/Contact">Contact</a>
                            </li>
                        @endif
                    </ul>
                    @if (!session()->has('user_id'))
                        <button class="button me-1">
                            <div class="button-outer">
                                <div class="button-inner">
                                    <a id="bold" class="nav-link active" href="/Register">Register</a>
                                </div>
                            </div>
                        </button>
                        <br>
                    @endif
                    @if(session()->has('user_role') && session('user_role') == 'admin')
                        <button class="button me-1">
                            <div class="button-outer">
                                <div class="button-inner">
                                    <a id="bold" class="nav-link active" href="/admin/Dashboard">Dashboard</a>
                                </div>
                            </div>
                        </button>
                        <br>
                    @endif
                    @if (session()->has('user_id'))
                        <button class="button me-1">
                            <div class="button-outer">
                                <div class="button-inner">
                                    <a id="bold" class="nav-link active" href="/Profile"><i class="fa-solid fa-user"></i>
                                        Profile</a>
                                </div>
                            </div>
                        </button>
                        <br>
                        <button class="button">
                            <div class="button-outer">
                                <div class="button-inner">
                                    <a id="bold" class="nav-link active log-list" href="/Logout">Logout</a>
                                </div>
                            </div>
                        </button>
                    @endif
                </div>
        </div>
    </nav>
</body>

</html>