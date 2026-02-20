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

                <div class="masthead clearfix">
                    <div class="container inner">
                        <h3 class="masthead-brand">Cover</h3>
                        <nav>
                            <ul class="nav masthead-nav">
                                <li class="active"><a href="{{ route('index') }}">Home</a></li>
                                <li><a href="{{ route('home') }}">Maak Toernooi</a></li>
                                <li class="dropdown">
                                    <a href="#"
                                        class="dropdown-toggle"
                                        data-toggle="dropdown"
                                        onclick="return false;">
                                        Toernooien <span class="caret"></span>
                                    </a>

                                    <ul class="dropdown-menu">
                                        @foreach ($tou0rnaments as $tournament)
                                        <li>
                                            <a href="{{ route('tournament.show', $tournament->id) }}">
                                                {{ $tournament->t_name }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <div class="inner cover">
                    <h1 class="cover-heading">Laravel tournooi systeem.</h1>
                    <p class="lead">Dit is een simpel tournooi systeem gemaakt in laravel, bootstrap en mysql.</p>
                    <p class="lead">
                        <a href="{{ route('home') }}" class="btn btn-lg btn-default">Maak een toernooi!</a>
                    </p>
                </div>

            </div>

        </div>

    </div>

</body>

</html>