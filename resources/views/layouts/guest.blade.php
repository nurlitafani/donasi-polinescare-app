<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolinesCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white min-h-screen flex flex-col">

    <x-navbar />

    <main class="flex-1 flex items-center justify-center py-10">
        {{ $slot }}
    </main>

    <x-footer />

</body>
</html>