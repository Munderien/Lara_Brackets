<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style type="text/css">
        .div_deg {
            padding: 10px;
        }

        label {
            display: inline-block;
            width: 180px;
        }
    </style>
</head>

<body>
    @include('navbar')
    <h1>{{ $tournament->t_name }}</h1>
    <p>ID: {{ $tournament->id }}</p>
    <center>
        <h1 class="div_deg">Go to tournament standings</h1>
        <a href="{{ route('matches.show', $tournament->id) }}">Match Standings</a>
        <h1 class="div_deg">Edit Tournament</h1>
        <form action="{{ route('edit_tourney', $tournament->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="div_deg">
                <label>Title</label>
                <input type="text" name="t_name">
            </div>

            <div class="div_deg">
                <label>tournament date</label>
                <input type="date" name="t_date">
            </div>

            <div class="div_deg">
                <label>tournament started</label>
                <input type="checkbox" name="t_started">

            </div>

            <div>
                <input type="submit" class="btn btn-primary" value="edit_tourney">
            </div>
        </form>

        <h1 class="div_deg">delete Tournament</h1>
        <form action="{{ route('delete_tourney', $tournament->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="submit" class="btn btn-primary" value="delete_tourney">
        </form>

        <h1 class="div_deg">Add Player</h1>
        <form action="{{ route('add_player') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="div_deg">
                <label>Player name</label>
                <input type="text" name="p_name">
            </div>

            <div class="div_deg">
                <label>Player School</label>
                <input type="text" name="p_school">
            </div>

            <div class="div_deg">
                <label>Tournament id, is hidden </label>
                <input type="hidden" name="t_id" value="{{ $tournament->id }}">
            </div>
            <div class="div_deg">
                <label>Import XML file</label>
                <input type="file" id="XMLfile" name="XMLfile" multiple>
            </div>
            <div>
                <input type="submit" class="btn btn-primary" value="add_player">
            </div>
        </form>

        <h1 class="div_deg">delete players</h1>
        <form action="{{ route('delete_player', $tournament->id) }}" method="POST">
            @csrf

            <label for="playerSelect">Select Player:</label>
            <select name="player_id">
                <option value="">-- Select --</option>
                @foreach ($players as $player)
                <option value="{{ $player->id }}">{{ $player->p_name }}</option>
                @endforeach
            </select>
            <br> <br>
            <button type="submit" class="btn btn-danger">Delete Player</button>
        </form>

        <h1 class="div_deg">All Players</h1>
        <form id="edit_player" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="playerSelect">Select Player:</label>
            <select name="player_id" id="playerSelect">
                <option value="">-- Select --</option>
                @foreach ($players as $player)
                <option value="{{ $player->id }}">{{ $player->p_name }}</option>
                @endforeach
            </select>

            <div class="div_deg">
                <input type="text" name="p_name" id="p_name" placeholder="Name">
            </div>

            <input type="text" name="p_school" id="p_school" placeholder="School">
            <div class="div_deg">
                <input type="number" name="t_id" id="t_id" placeholder="Tournament ID">
            </div>

            <div>
                <input type="submit" class="btn btn-primary" value="edit_player">
            </div>
        </form>

        <script>
            // Note: For some reason this is erroring, but is works perfectly so, i guess we keep it? -Marijn
            const players = @json($players);

            document.getElementById('playerSelect').addEventListener('change', function() {
                const id = this.value;
                const player = players.find(p => p.id == id);

                // Set form action
                document.getElementById('edit_player').action = '/edit_player/' + id;

                // Fill inputs
                document.getElementById('p_name').value = player.p_name;
                document.getElementById('p_school').value = player.p_school;
                document.getElementById('t_id').value = player.t_id;
            });
        </script>
    </center>

</body>

</html>