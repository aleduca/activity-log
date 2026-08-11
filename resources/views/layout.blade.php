<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Activity Logs</title>

    @vite([
      'resources/css/app.css',
      'resources/js/app.js'
    ])

</head>

<body class="bg-slate-950 text-slate-100">

<div class="min-h-screen p-8">
  @yield('content')
</div>

</body>

</html>