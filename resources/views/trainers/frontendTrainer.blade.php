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

            <!-- Navbar links -->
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
    <main class="d-flex flex-column justify-content-center align-items-center flex-grow-1">
        <!-- Members Section -->
        <div class="container py-5">
            <h2 class="text-center mb-4 fw-bold">Our Trainers</h2>

            <div class="table-responsive shadow-sm rounded">
                <table class="table align-middle mb-0">
                    <!-- Table Head -->
                    <thead class="text-white c" style="background: linear-gradient(90deg, #4e54c8, #8f94fb);">
                        <tr>
                            <th scope="col-6" class="text-center">#</th>
                            <th scope="col-6">Name</th>
                            <th scope="col-6">Email</th>
                            <th scope="col-6">Experiences</th>
                            <th scope="col-6">Contact Number</th>
                            <th scope="col-6">Status</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    @foreach ($trainers as $trainer)
                        <tbody>
                            <tr class="align-middle">
                                <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                                <td>{{ $trainer->name }}</td>
                                <td>{{ $trainer->email }}</td>
                                <td>{{ $trainer->experience }} Year's</td>
                                <td>{{ $trainer->phone }}</td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox"
                                            id="statusSwitch{{ $trainer->id }}"
                                            {{ $trainer->status == 1 ? 'checked' : '' }} disabled>
                                        <label class="form-check-label" for="statusSwitch{{ $trainer->id }}">
                                            {{ $trainer->status == 1 ? 'Active' : 'Off' }}
                                        </label>
                                    </div>
                                </td>

                        </tbody>
                    @endforeach
                </table>
            </div>
        </div>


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
