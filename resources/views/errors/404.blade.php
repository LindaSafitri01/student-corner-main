<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="icon" href="{{ asset('gambar/logo-bps.jpg') }}" type="image/jpg">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <title>404 - Halaman Tidak Ditemukan</title>
</head>

<body class="min-h-screen flex items-center justify-center">

  <img src="{{ asset('gambar/404.jpg') }}" alt="404 Not Found" width="400">

</body>

</html>
