<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('Style/DisplayTournaments.css') }}" rel="stylesheet">
    <link href="{{ asset('Style/Forms.css') }}" rel="stylesheet">
</head>

<body>
    <script src="{{ asset('Style/ConfirmMessage.js') }}"></script>
    <div class="page-container">
        @include('navbar');
        <div class="form-container">
            <h1 class="div_deg">Add Tourney</h1>
            <form action="{{ route('add_tourney') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label>Title</label>
                <input type="text" name="t_name" placeholder="Tournooi naam" required>

                <label>date</label>
                <input type="date" name="t_date" required>

                <button type="submit" value="add_tourney">Add tournament </button>
            </form>
        </div>
        <br>
        <table>
            <tr>
                <th>Tournament</th>
                <th>Datum</th>
                <th>Gestart</th>
                <th>Aangemaakt</th>
                <th>Updated</th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            @foreach ($tournaments as $tournament)
            <tr>
                <td>
                    {{ $tournament->t_name }}
                </td>
                <td>
                    {{ $tournament->t_date }}
                </td>
                <td>
                    {{ $tournament->t_started ? "Ja" : "Nee" }}
                </td>
                <td>
                    {{ $tournament->created_at }}
                </td>
                <td>
                    {{ $tournament->updated_at }}
                </td>
                <td>
                    <a href="{{ route('tournament.show', $tournament->id) }}" class="button">
                        <span class="span-mother">
                            <span>E</span><span>d</span><span>i</span><span>t</span>
                        </span>
                        <span class="span-mother2">
                            <span>E</span><span>d</span><span>i</span><span>t</span>
                        </span>
                    </a>
                </td>
                <td>
                    <a href="{{ route('matches.show', $tournament->id) }}" class="button">
                        <span class="span-mother">
                            <span>M</span><span>a</span><span>t</span><span>c</span><span>h</span><span>e</span><span>s</span>
                        </span>
                        <span class="span-mother2">
                            <span>M</span><span>a</span><span>t</span><span>c</span><span>h</span><span>e</span><span>s</span>
                        </span>
                    </a>
                </td>
                <td>
                    <button
                        type="button"
                        class="button button-default link delete-btn"
                        data-id="{{ $tournament->id }}"
                        data-name="{{ $tournament->t_name }}">

                        <span class="span-mother">
                            <span>D</span><span>e</span><span>l</span><span>e</span><span>t</span><span>e</span>
                        </span>

                        <span class="span-mother2">
                            <span>D</span><span>e</span><span>l</span><span>e</span><span>t</span><span>e</span>
                        </span>
                    </button>
                </td>
            </tr>
            @endforeach
        </table>
        <!--Hidden form for delete !-->
        <form id="deleteForm" method="POST" style="display:none;">
            @csrf
        </form>
    </div>
    
</body>

</html>