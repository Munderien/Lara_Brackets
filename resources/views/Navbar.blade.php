<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>
    <ul class="nav nav-tabs">
  <li class="nav-item">
    <a class="nav-link" href="{{ route('index') }}">Index</a>
  </li>
  <a class="nav-link" href="{{ route('home') }}">Home</a>
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle"
       data-bs-toggle="dropdown"
       href="#" role="button">
        Tournaments
    </a>
    <ul class="dropdown-menu">
      @foreach ($tournaments as $tournament)
            <li>
                <a class="dropdown-item"
                   href="{{ route('tournament.show', $tournament->id) }}">
                    {{ $tournament->t_name }}
                </a>
            </li>
        @endforeach
    </ul>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">To be continued</a>
  </li>
  <li class="nav-item">
    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
  </li>
</ul>
</body>

</html>