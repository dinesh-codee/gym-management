<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .parent-hero {
            height: 100vh;
            width: 99vw;
            background-image: url('./images/hero-image.png');
            background-size: cover;
            background-repeat: no-repeat;
        }

        .equipment {
            height: 100vh;
            width: 99vh;
        }

        .equipment-image {
            height: 50vh;
            width: 40vw;
            background-image: url('https://media.istockphoto.com/id/80488814/photo/treadmills-in-a-row.jpg?s=2048x2048&w=is&k=20&c=JMy-z25hZpouCH5npcyz6HZPfrcT1wL9XGTCwC0fq_4=');
            background-size: cover;
            background-repeat: no-repeat;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-light text-dark d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand fw-bold" href="#">{{ config('app.name', 'FlowFit') }}</a>

            <!-- Toggler/collapsible button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
                <div class="container">
                    <!-- Brand -->
                    <a class="navbar-brand fw-bold" href="#">{{ config('app.name', 'GymManager') }}</a>

                    <!-- Toggler/collapsible button -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Navbar links -->
                    <div class="collapse navbar-collapse" id="navbarContent">
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0"> <!-- Centered using mx-auto -->
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('welcome.home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('members.list') }}">Members</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('trainers') }}">Trainers</a>
                            </li>
                        </ul>

                        <!-- Login/Register or Dashboard -->
                        @if (Route::has('login'))
                            <div class="d-flex">
                                @auth
                                    {{-- <a href="{{ url('/dashboard') }}" class="btn btn-outline-dark btn-sm">Dashboard</a> --}}
                                    <div class="d-none d-sm-flex align-items-center ms-3">
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-white border-0 d-flex align-items-center text-secondary dropdown-toggle"
                                                type="button" id="userDropdown" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <span class="me-1">
                                                    {{ Auth::user()->name }}
                                                    {{-- ({{ Auth::user()->roles()->pluck('name')->implode(', ') }}) --}}
                                                </span>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                                                aria-labelledby="userDropdown">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                        {{ __('Profile') }}
                                                    </a>
                                                </li>

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>
                                                    <form method="POST" action="{{ route('logout') }}">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            {{ __('Log Out') }}
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm me-2">Log in</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-outline-dark btn-sm">Register</a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </nav>
        </div>
    </nav>

    <!-- Spacer for fixed navbar -->

    <!-- Main content -->
    <main class="container d-flex flex-column justify-content-center align-items-center flex-grow-1">
        <!-- Hero Section -->
        <section class="">
            <div class="d-flex parent-hero align-items-center justify-content-center ">
                {{-- Hero section --}}
                <div class="col-md-6">
                    {{-- Left hero section --}}
                </div>
                <div>
                    {{-- Right hero section --}}
                    <div class="col-md-10 text-white">
                        <h1 class="display-3 fw-bold mb-3 col-12" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
                            Manage Your Gym Efficiency</h1>
                        <p class="mb-4" style="text-shadow: 1px 1px 6px rgba(0,0,0,0.6);">
                            Track mambers, packages, trainers, and reports with ease. Your all-in-one gym management
                            system !
                        </p>
                    </div>
                </div>
            </div>
            {{-- Equipment section --}}
            <div class="container my-5">
                <div
                    class="row d-flex align-items-center justify-content-center equipment-section bg-light rounded shadow p-4">

                    <!-- Left content -->
                    <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                        <h2 class="fw-bold mb-3">Modern Gym Equipment</h2>
                        <p class="text-muted">
                            Train with high-quality machines and tools designed to improve strength,
                            endurance, and overall fitness.
                        </p>

                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Cardio Machines
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Strength Training
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Free Weights
                            </li>
                        </ul>

                        <a href="#" class="btn btn-primary mt-3 px-4 rounded-pill">
                            View Equipment
                        </a>
                    </div>

                    <!-- Right image -->
                    <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                        <div class="equipment-image"></div>
                    </div>
                </div>
            </div>

            {{-- Membership Section --}}
            <div class="container my-5" id="package">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Membership Plans</h2>
                    <p class="text-muted">Choose a plan that fits your fitness journey</p>
                </div>

                <div class="row g-4 justify-content-center">
                    <div class="col">
                        <div class="row g-4 justify-content-center">
                            @foreach ($memberships as $membership)
                                <div class="col-md-4">
                                    <div class="card border-0 shadow h-100 text-center">
                                        <div class="card-body p-4">
                                            <h5 class="fw-semibold">{{ $membership->name }}</h5>
                                            <h2 class="fw-bold my-3">Rs {{ $membership->price }}</h2>
                                            <p class="text-muted">per month</p>

                                            <ul class="list-unstyled my-4">
                                                <li class="mb-2">Gym Access</li>
                                                <li class="mb-2">Cardio Equipment</li>
                                                <li class="mb-2 text-muted">Personal Trainer</li>
                                            </ul>

                                            <a href="{{ route('purchase.membership', $membership->id) }}"
                                                class="btn btn-outline-primary w-100 rounded-pill">
                                                Choose Plan
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>

            {{-- Contact Page --}}
            <div class="container my-5">

                <!-- Page Header -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Contact Us</h2>
                    <p class="text-muted">We’d love to hear from you</p>
                </div>

                <div class="row g-4 align-items-center">

                    <!-- Contact Info -->
                    <div class="col-md-5">
                        <div class="p-4 bg-light rounded shadow h-100">
                            <h5 class="fw-semibold mb-4">Get in Touch</h5>

                            <div class="mb-3 d-flex align-items-start">
                                <i class="bi bi-geo-alt-fill fs-4 text-primary me-3"></i>
                                <div>
                                    <p class="mb-0 fw-semibold">Address</p>
                                    <small class="text-muted">Hasanpur-03, Kailali, Nepal</small>
                                </div>
                            </div>

                            <div class="mb-3 d-flex align-items-start">
                                <i class="bi bi-telephone-fill fs-4 text-primary me-3"></i>
                                <div>
                                    <p class="mb-0 fw-semibold">Phone</p>
                                    <small class="text-muted">9874563210</small>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">
                                <i class="bi bi-envelope-fill fs-4 text-primary me-3"></i>
                                <div>
                                    <p class="mb-0 fw-semibold">Email</p>
                                    <small class="text-muted">info@gymmanager.com</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="col-md-7">
                        <div class="p-4 bg-white rounded shadow h-100">
                            <form action="{{ route('contactus.store') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name"
                                            placeholder="Your name">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email"
                                            placeholder="Your email">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Message</label>
                                        <textarea class="form-control" name="message" rows="4" placeholder="Write your message"></textarea>
                                    </div>

                                    <div class="col-12 text-end">
                                        <button type="submit" class="btn btn-primary px-4 rounded-pill">
                                            Send Message
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                </div>
            </div>


        </section>
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row">
                <!-- About / Brand -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3">{{ config('app.name', 'GymManager') }}</h5>
                    <p>Your all-in-one Gym Management System. Track members, packages, trainers, and reports easily.</p>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('welcome.home') }}" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="{{ route('members.list') }}" class="text-white text-decoration-none">Members</a></li>
                        <li><a href="#package" class="text-white text-decoration-none">Packages</a></li>
                        <li><a href="{{ route('trainers') }}" class="text-white text-decoration-none">Trainers</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Contact Us</h6>
                    <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i>Hasanpur-03, Dhangadhi, Kailali</p>
                    <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>9874563210</p>
                    <p class="mb-1"><i class="bi bi-envelope-fill me-2"></i>info@gymmanager.com</p>
                </div>

                <!-- Social Media -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Follow Us</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <hr class="bg-secondary">

            <!-- Copyright -->
            <div class="row">
                <div class="col text-center">
                    <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name', 'GymManager') }}. All rights
                        reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>

</html>
