<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="{{ asset('Style/CrudTournament.css') }}">
    <link rel="stylesheet" href="{{ asset('Style/Navbar.css') }}">
    <link href="{{ asset('Style/ConfirmMessage.css') }}" rel="stylesheet">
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
    <br> <br>

    <div class="page-wrapper">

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
                    <input type="date" name="t_date" value="{{ $tournament->t_date }}">
                </div>

                <div class="form-check">
                    <input type="checkbox" name="t_started" {{ $tournament->t_started ? 'checked' : '' }}>
                    <label>Started</label>
                </div>

                <button type="submit" class="match-btn">Save Changes</button>
            </form>
        </div>

        <!-- Add Player -->
        <div class="form-card">
            <h3>Add Player</h3>
            <form action="{{ route('add_player') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="p_name">
                </div>

                <div class="form-group">
                    <label>School</label>
                    <input type="text" name="p_school">
                </div>

                <input type="hidden" name="t_id" value="{{ $tournament->id }}">

                <div class="form-group">
                    <label>Import XML</label>
                    <input type="file" name="XMLfile">
                </div>

                <button type="submit" class="match-btn">Add Player</button>
            </form>
        </div>

        <!-- Delete Player -->
        <div class="form-card danger-card">
            <h3>Delete Player</h3>
            <form action="{{ route('delete_player', $tournament->id) }}" method="POST">
                @csrf

                <select name="player_id" class="select-dark">
                    <option value="">-- Select Player --</option>
                    @foreach ($players as $player)
                    <option value="{{ $player->id }}">{{ $player->p_name }}</option>
                    @endforeach
                </select>
                <br>
                <button type="submit" class="delete-btn">Delete</button>
            </form>
        </div>

        <!-- Edit Player -->
        <div class="form-card">
            <h3>Edit Player</h3>
            <form id="edit_player" method="POST">
                @csrf

                <select name="player_id" id="playerSelect" class="select-dark">
                    <option value="">-- Select Player --</option>
                    @foreach ($players as $player)
                    <option value="{{ $player->id }}">{{ $player->p_name }}</option>
                    @endforeach
                </select>

                <div class="form-group">
                    <input type="text" name="p_name" id="p_name" placeholder="Name">
                </div>

                <div class="form-group">
                    <input type="text" name="p_school" id="p_school" placeholder="School">
                </div>

                <input type="hidden" name="t_id" id="t_id">

                <button type="submit" class="match-btn">Update Player</button>
            </form>
        </div>


</body>

</html>