<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'PoziFynda' }}</title>
  <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>

<body data-page="{{ $page ?? '' }}">
{!! $slot !!}
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
