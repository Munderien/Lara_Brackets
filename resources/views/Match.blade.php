<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Lara Brackets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('Style/Tournament.css') }}">
    <link rel="stylesheet" href="{{ asset('Style/Navbar.css') }}">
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
    <br> <br>
    <div class="container">

        {{-- ================= HEADER ================= --}}
        <div class="tournament-header">
            <div>
                <div class="tournament-title">
                    {{ $tournament->t_name }}
                </div>
                <span class="status-badge status-progress">
                    In Progress
                </span>
            </div>

            <a href="{{ route('generate_Matches', [$tournament->id, 1]) }}"
                class="btn-primary-custom">
                Generate Next Round
            </a>
        </div>


        {{-- ================= SUCCESS AND ERROR MESSAGE ================= --}}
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


        {{-- ================= OPEN MATCHES ================= --}}
        <div class="section-title">Open Matches</div>

        @foreach ($openMatches as $match)

        <form action="{{ route('giveScores') }}" method="POST">
            @csrf

            <div class="match-card match-open">

                <div class="match-title">
                    Round {{ $match->m_round }} – Match #{{ $match->id }}
                </div>

                <input type="hidden" name="match_id" value="{{ $match->id }}">

                {{-- Player 1 --}}
                <div class="player-row">
                    <span class="player-name">
                        {{ $match->player1->p_name }}
                    </span>

                    <input type="number"
                        name="s1"
                        class="player-score"
                        placeholder="0"
                        required>
                </div>

                {{-- Player 2 --}}
                <div class="player-row">
                    <span class="player-name">
                        {{ $match->player2->p_name }}
                    </span>

                    <input type="number"
                        name="s2"
                        class="player-score"
                        placeholder="0"
                        required>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn-primary-custom">
                        Submit Score
                    </button>
                </div>

            </div>

        </form>

        @endforeach


        {{-- ================= FINISHED MATCHES ================= --}}
        <div class="section-title">Finished Matches</div>

        @foreach ($scoredMatches as $match)

        <div class="match-card match-finished">

            <div class="match-title">
                Round {{ $match->m_round }} – Match #{{ $match->id }}
            </div>

            <div class="player-row">
                <span class="player-name {{ $match->p_wid == $match->p_id1 ? 'winner' : 'loser' }}">
                    {{ $match->player1->p_name }}
                </span>
            </div>

            <div class="player-row">
                <span class="player-name {{ $match->p_wid == $match->p_id2 ? 'winner' : 'loser' }}">
                    {{ $match->player2->p_name ?? 'Bye' }}
                </span>
            </div>

            <div class="mt-2">
                <strong>Score:</strong> {{ $match->scores->s_str ?? 'Automatic win, no score' }}
            </div>

        </div>

        @endforeach

    </div>

</body>

</html>