<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Lara Brackets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('Style/Tournament.css') }}">
</head>

<body>
    @include('navbar')

    <div class="container">

        {{-- ================= HEADER ================= --}}
        <div class="tournament-header">
            <div>
                <div class="tournament-title">
                    {{ $tournament->name }}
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


        {{-- ================= SUCCESS MESSAGE ================= --}}
        @if (\Session::has('success'))
        <div class="alert-success mb-4">
            {!! \Session::get('success') !!}
        </div>
        @endif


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
                        Player {{ $match->p_id1 }}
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
                        Player {{ $match->p_id2 }}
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
                    Player {{ $match->p_id1 }}
                </span>
            </div>

            <div class="player-row">
                <span class="player-name {{ $match->p_wid == $match->p_id2 ? 'winner' : 'loser' }}">
                    Player {{ $match->p_id2 }}
                </span>
            </div>

            <div class="mt-2">
                <strong>Score:</strong> {{ $match->score->s_str ?? '' }}
            </div>

        </div>

        @endforeach

    </div>

</body>

</html>