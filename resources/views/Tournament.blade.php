<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="{{ asset('Style/CrudTournament.css') }}">
    <link rel="stylesheet" href="{{ asset('Style/Navbar.css') }}">
    <link href="{{ asset('Style/ConfirmMessage.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Style/FlashMessage.css') }}">
</head>

<body>
    <script src="{{ asset('Style/ConfirmMessagePlayers.js') }}"></script>
    <!-- NAVBAR -->
    <div class="masthead">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="{{ route('index') }}">Lara Brackets</a>
            </div>

            <ul class="nav-links">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li><a href="{{ route('home') }}">Maak Toernooi</a></li>
                <li><a href="{{ route('AllTournaments') }}">Alle Toernooien</a></li>
                <li class="dropdown">
                    <a href="#">Edit Toernooien ▾</a>
                    <ul class="dropdown-menu">
                        @foreach ($tournaments as $t)
                        <li>
                            <a href="{{ route('tournament.show', $t->id) }}">
                                {{ $t->t_name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#">Toernooi spelers ▾</a>
                    <ul class="dropdown-menu">
                        @foreach ($tournaments as $t)
                        <li>
                            <a href="{{ route('allPlayers', $t->id) }}">
                                {{ $t->t_name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#">Toernooi Matches ▾</a>
                    <ul class="dropdown-menu">
                        @foreach ($tournaments as $t)
                        <li>
                            <a href="{{ route('matches.show', $t->id) }}">
                                {{ $t->t_name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <br> <br>

    <div class="page-wrapper">

        <div class="flash-wrapper">
            @if(session('success'))
            <div class="flash-message flash-success">
                <span class="flash-icon">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="flash-message flash-error">
                <span class="flash-icon">⚠</span>
                <span>{{ session('error') }}</span>
            </div>
            @endif
        </div>

        <!-- Tournament Header -->
        <div class="tournament-card">
            <div>
                <h2>{{ $tournament->t_name }}</h2>
                <p class="muted">Tournament ID: {{ $tournament->id }}</p>
            </div>
        </div>

        <!-- Edit Tournament -->
        <div class="form-card">
            <h3>Edit Tournament</h3>
            <form action="{{ route('edit_tourney', $tournament->id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="t_name" value="{{ $tournament->t_name }}">
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="t_date" min="{{ now()->toDateString() }}" value="{{ $tournament->t_date }}">
                </div>

                <div class="form-check">
                    <input type="checkbox" name="t_started" {{ $tournament->t_started ? 'checked' : '' }}>
                    <label>Started</label>
                </div>

                <button type="submit" class="match-btn">Save Changes</button>
            </form>
        </div>

</body>

</html>