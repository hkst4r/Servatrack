<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>ServaTrack</title>

    <!-- Bootstrap -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                <strong>ServaTrack</strong>
            </a>

            <button class="navbar-toggler" type="button"
                data-toggle="collapse" data-target="#navbar-toggler"
                aria-controls="navbar-toggler"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbar-toggler">
                <ul class="navbar-nav ml-auto">

                    <li class="nav-item {{ request()->is('customers*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('customers.index') }}">
                            Customers
                        </a>
                    </li>


                    <li class="nav-item {{ request()->is('vehicles*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('vehicles.index') }}">
                            Vehicles
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link disabled" href="#"
                            aria-disabled="true" tabindex="-1">Services</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    {{-- Content --}}
    @yield('content')

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>



</body>

</html>