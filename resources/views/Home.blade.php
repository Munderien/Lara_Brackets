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
    <center>
        <h1 class="div_deg">Add Tourney</h1>

        <form action="{{ route('add_tourney') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="div_deg">
                <label>Title</label>
                <input type="text" name="t_name">
            </div>

            <div class="div_deg">
                <label>date</label>
                <input type="date" name="t_date">
            </div>

            <div>
                <input type="submit" class="btn btn-primary" value="add_tourney">
            </div>
        </form>
    </center>
</body>

</html>