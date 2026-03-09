<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Lara Brackets</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('Style/Index.css') }}" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
</head>

<body>

    <div class="site-wrapper">

        <div class="site-wrapper-inner">

            <div class="container">

                <div class="masthead">
                    <div class="nav-container">
                        <div class="nav-logo">
                            <a href="{{ route('index') }}">Lara Brackets</a>
                        </div>

                        <ul class="nav-links">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li><a href="{{ route('home') }}">Maak Toernooi</a></li>
                            <li class="dropdown">
                                <a href="#" data-toggle="dropdown">Toernooien ▾</a>
                                <ul class="dropdown-menu">
                                    @foreach ($tournaments as $tournament)
                                    <li>
                                        <a href="{{ route('tournament.show', $tournament->id) }}">
                                            {{ $tournament->t_name }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="inner cover">
                    <div class="hero">
                        <div class="hero-overlay"></div>

                        <div class="hero-content">
                            <h1 class="hero-title">Lara Brackets</h1>
                            <p class="hero-subtitle">
                                Organiseer. Speel. Win.
                            </p>

                            <div class="hero-buttons">
                                <a href="{{ route('home') }}" class="btn-primary-custom">
                                    Maak een Toernooi
                                </a>

                                <a href="{{ route('AllTournaments') }}" class="btn-secondary-custom">
                                    Bekijk Toernooien
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</body>

</html>