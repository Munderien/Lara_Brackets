<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Lara Brackets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>
    @include('navbar')
    <h1 class="div_deg">Make first round test</h1>
    <a href="{{ route('generate_Matches', [$tournament->id, 1]) }}">
        Generate Match test
    </a>
    @if (\Session::has('success'))
    <div class="alert alert-success">
        <ul>
            <li>{!! \Session::get('success') !!}</li>
        </ul>
    </div>
    @endif
    @foreach ($openMatches as $match)
    <form action="{{ route('giveScores') }}" method="POST">
        @csrf

        <p>Match {{ $match->id }} (Round {{ $match->m_round }})</p>

        <input type="hidden" name="match_id" value="{{ $match->id }}">

        <input type="number" name="s1" placeholder="Score player 1">
        <input type="number" name="s2" placeholder="Score player 2">

        <input type="submit" class="btn btn-primary" value="giveScores">Give score</button>
    </form>
    @endforeach

    <h3>Finished matches</h3>

    @foreach ($scoredMatches as $match)
    <p>
        Match {{ $match->id }} – Score ID: {{ $match->s_id }}
        – Winner: Player {{ $match->p_wid }}
    </p>
    @endforeach
</body>

</html>