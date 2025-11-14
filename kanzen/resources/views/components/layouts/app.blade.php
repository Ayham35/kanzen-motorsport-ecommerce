<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'kanzen' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href= "{{ url('./style.css')}}" />
        @livewireStyles



    </head>
    <body class="[#FAF9F6]">

        @livewire('partial.navbar')
        <main>
            {{ $slot }}
        </main>
        @livewire('partial.footer')
        @livewireScripts
    </body>
</html>
