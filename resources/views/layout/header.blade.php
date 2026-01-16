<!doctype html>
<html lang="en">
  <head>
    <title>JobBoard — Website</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="{{ asset('jobboard-master/css/custom-bs.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/css/jquery.fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/fonts/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/fonts/line-icons/style.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/css/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('jobboard-master/css/style.css') }}">
  </head>

 <style>
#toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
}

.toast {
    min-width: 280px;
    margin-bottom: 10px;
    padding: 15px 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    box-shadow: 0 8px 20px rgba(0,0,0,.15);
    animation: slideIn .3s ease;
}

.toast-success {
    background: #28a745;
    color: #fff;
}

.toast-error {
    background: #dc3545;
    color: #fff;
}

.toast-icon {
    font-size: 22px;
    margin-right: 12px;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(50px); }
    to   { opacity: 1; transform: translateX(0); }
}
</style>



  <body id="top">

    <div class="site-wrap">

      <!-- NAVBAR -->
      <header class="site-navbar mt-3">
        <div class="container-fluid">
          <div class="row align-items-center">

            <!-- Logo -->
            <div class="site-logo col-6">
              <a href="{{ url('/') }}">JobBoard</a>
            </div>

            <!-- NAV MENU -->
            <nav class="mx-auto site-navigation">
              <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">

                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/about') }}">About</a></li>

                @auth
                    {{-- Seeker Logged In --}}
                    @if(Auth::user()->usertype == 1)
                        <li><a href="{{ route('profile/seeker') }}">My Profile</a></li>
                        <li><a href="{{ url('/jobs') }}">Job Listings</a></li>
                    @endif

                    {{-- Company Logged In --}}
                    @if(Auth::user()->usertype == 2)
                        <li><a href="{{ route('profile/company') }}">Company Profile</a></li>
                        <li><a href="{{ route('job.view-job') }}">My Jobs</a></li>
            
                    @endif

                    

                @else
                    {{-- Visitor - Not Logged In --}}
                    <li><a href="{{ url('/jobs') }}">Job Listings</a></li>
                    <li><a href="{{ route('login') }}">Login</a></li>
                @endauth

              </ul>
            </nav>

            <!-- Right Buttons -->
            <div class="right-cta-menu text-right d-flex align-items-center col-6">

              <div class="ml-auto">

                @auth
                    {{-- Company only --}}
                    @if(Auth::user()->usertype == 2)
                        <a href="{{ url('job/post-job') }}" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block">
                          <span class="mr-2 icon-add"></span>Post a Job
                        </a>
                    @endif

                    <a href="{{ route('logout') }}" class="btn btn-primary border-width-2 d-none d-lg-inline-block">
                      <span class="mr-2 icon-lock_outline"></span>Logout
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary border-width-2 d-none d-lg-inline-block">
                      <span class="mr-2 icon-lock_outline"></span>Log In
                    </a>
                @endauth

              </div>

              <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3">
                <span class="icon-menu h3 m-0 p-0 mt-2"></span>
              </a>

            </div>

          </div>
        </div>
      </header>
      <!-- STATUS MODAL -->
     <div id="toast-container"></div>
