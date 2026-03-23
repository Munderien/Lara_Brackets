<html>

<head>
    <link href="{{ asset('Style/Forms.css') }}" rel="stylesheet">
    <link href="{{ asset('Style/Navbar.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Style/FlashMessage.css') }}">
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

    <div class="page-wrapper">


        <div class="form-card create-card">
            <h2>Create Tournament</h2>
            <p class="muted">Set up a new tournament to start managing matches.</p>

            <form action="{{ route('add_tourney') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="t_name" placeholder="Tournament name" required>
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <input type="date" min="{{ now()->toDateString() }}" name="t_date" required>
                </div>

                <button type="submit" class="match-btn">Create Tournament</button>
            </form>
        </div>

    </div>

</body>

</html>