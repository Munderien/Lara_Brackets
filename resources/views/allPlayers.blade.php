<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Players</title>

    <link rel="stylesheet" href="{{ asset('Style/Navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('Style/Players.css') }}">
    <link rel="stylesheet" href="{{ asset('Style/FlashMessage.css') }}">
</head>

<body>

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

    <div class="manage-page">
        <div class="page-header">
            <span class="status-badge">Tournament Players</span>
            <h1 class="page-title">{{ $tournament->t_name }}</h1>
            <p class="page-subtitle">Add, edit and remove players for this tournament.</p>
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

        <div class="forms-grid">

            <div class="form-card">
                <h3>Add Player</h3>
                <form action="{{ route('add_player') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="p_name" class="input-dark" placeholder="Enter player name">
                    </div>

                    <div class="form-group">
                        <label>School</label>
                        <input type="text" name="p_school" class="input-dark" placeholder="Enter school name">
                    </div>

                    <input type="hidden" name="t_id" value="{{ $tournament->id }}">

                    <div class="form-group">
                        <label>Import XML</label>
                        <input type="file" name="XMLfile" accept=".XML" class="input-dark file-dark">
                    </div>

                    <button type="submit" class="primary-btn">Add Player</button>
                </form>
            </div>

            <div class="form-card danger-card">
                <h3>Delete Player</h3>
                <form action="{{ route('delete_player', $tournament->id) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Select Player</label>
                        <select name="player_id" class="select-dark">
                            <option value="">-- Select Player --</option>
                            @foreach ($players as $player)
                            <option value="{{ $player->id }}">{{ $player->p_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="danger-btn delete-btn" data-name="selected player">Delete</button>
                </form>
            </div>

            <div class="form-card">
                <h3>Edit Player</h3>
                <form id="edit_player" method="POST" action="{{ route('edit_player') }}">
                    @csrf

                    <div class="form-group">
                        <label>Select Player</label>
                        <select name="player_id" id="playerSelect" class="select-dark">
                            <option value="">-- Select Player --</option>
                            @foreach ($players as $player)
                            <option
                                value="{{ $player->id }}"
                                data-name="{{ $player->p_name }}"
                                data-school="{{ $player->p_school }}">
                                {{ $player->p_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="p_name" id="p_name" class="input-dark" placeholder="Name">
                    </div>

                    <div class="form-group">
                        <label>School</label>
                        <input type="text" name="p_school" id="p_school" class="input-dark" placeholder="School">
                    </div>

                    <input type="hidden" name="t_id" value="{{ $tournament->id }}">

                    <button type="submit" class="primary-btn">Update Player</button>
                </form>

                <script>
                    const playerSelect = document.getElementById('playerSelect');
                    const nameInput = document.getElementById('p_name');
                    const schoolInput = document.getElementById('p_school');

                    playerSelect.addEventListener('change', function() {
                        const selectedOption = this.options[this.selectedIndex];
                        // Get the data attributes from the selected option
                        nameInput.value = selectedOption.dataset.name || '';
                        schoolInput.value = selectedOption.dataset.school || '';
                    });
                </script>
            </div>

        </div>
    </div>
</body>

</html>