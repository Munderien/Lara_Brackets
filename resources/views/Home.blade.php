<html>

<head>
    <link href="{{ asset('Style/Forms.css') }}" rel="stylesheet">
    <link href="{{ asset('Style/Navbar.css') }}" rel="stylesheet">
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
                    <input type="date" name="t_date" required>
                </div>

                <button type="submit" class="match-btn">Create Tournament</button>
            </form>
        </div>

    </div>

</body>

</html>