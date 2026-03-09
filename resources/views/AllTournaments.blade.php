<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>All Tournaments</title>

    <link rel="stylesheet" href="{{ asset('Style/DisplayTournaments.css') }}">
    <link rel="stylesheet" href="{{ asset('Style/Navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('Style/ConfirmMessage.css') }}">
</head>

<body>

    <script src="{{ asset('Style/ConfirmMessage.js') }}"></script>

    <!-- NAVBAR -->
    <div class="masthead">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="{{ route('index') }}">Lara Brackets</a>
            </div>

            <ul class="nav-links">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li><a href="{{ route('home') }}">Maak Toernooi</a></li>
                <li class="dropdown">
                    <a href="#">Toernooien ▾</a>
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

    <div class="page-wrapper">

        <div class="tournaments-container">

            <h1 class="page-title">All Tournaments</h1>

            <div class="tournament-list">

                @foreach ($tournaments as $tournament)
                <div class="tournament-card">

                    <div class="tournament-info">
                        <div class="tournament-header">
                            <h3>{{ $tournament->t_name }}</h3>
                            <span class="tournament-date">{{ $tournament->t_date }}</span>
                        </div>

                        <div class="tournament-meta">
                            <span>Started: {{ $tournament->t_started ? "Ja" : "Nee" }}</span>
                            <span>Created: {{ $tournament->created_at }}</span>
                            <span>Updated: {{ $tournament->updated_at }}</span>
                        </div>
                    </div>

                    <div class="tournament-actions">
                        <a href="{{ route('tournament.show', $tournament->id) }}" class="match-btn">Edit</a>
                        <a href="{{ route('matches.show', $tournament->id) }}" class="match-btn">Matches</a>
                        <button
                            class="match-btn delete-btn"
                            data-id="{{ $tournament->id }}"
                            data-name="{{ $tournament->t_name }}">
                            Delete
                        </button>
                    </div>

                </div>
                @endforeach

            </div>

        </div>
    </div>

    <!-- Hidden Delete Form -->
    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
    </form>

</body>

</html>