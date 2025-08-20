<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <link rel="icon" type="image/png" href="{{ asset('asset/images/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

</head>

<body>

  <nav id="nav" class="navbar navbar-expand-sm">
    <div class="container">
      <img id="nav-img " src="{{ asset('asset/images/logo.png') }}" height="90" width="140" alt="">
      <button class="navbar-toggler d-lg-none" type="button" aria-label="Toggle navigation" id="toggler">
        <span class="line top"></span>
        <span class="line middle"></span>
        <span class="line bottom"></span>
      </button>
      <div class="collapse navbar-collapse" id="collapsibleNavId">
        <ul class="navbar-nav ms-auto mt-5 mt-lg-0">
          <li class="nav-item">
            <a id="lists" class="nav-link active" href="/admin/Movie_list" aria-current="page">Movies</a>
          </li>
          <li class="nav-item">
            <a id="lists" class="nav-link active" href="/admin/Show_list">Shows</a>
          </li>
          <li class="nav-item">
            <a id="lists" class="nav-link active" href="/admin/Review_list">Reviews</a>
          </li>
          <li class="nav-item">
            <a id="lists" class="nav-link active" href="/admin/User_list">Users</a>
          </li>
        </ul>
        <button class="button me-1">
          <div class="button-outer">
            <div class="button-inner">
              <a id="bold" class="nav-link active" href="/">Home</a>
            </div>
          </div>
        </button>
        <br>
        <button class="button me-1">
          <div class="button-outer">
            <div class="button-inner">
              <a id="bold" class="nav-link active" href="/admin/Profile"><i
                  class="fa-solid fa-user-tie me-1"></i>Profile</a>
            </div>
          </div>
        </button>
        <br>
        <button class="button">
          <div class="button-outer">
            <div class="button-inner">
              <a id="bold" class="nav-link active" href="/Logout">Logout</a>
            </div>
          </div>
        </button>
      </div>
    </div>
  </nav>