<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
{{-- The theme before the first paint, so a dark page never flashes light: the choice of the switch, or the system. --}}
<script>
    (function () {
        document.documentElement.classList.add('js');
        var theme;
        try { theme = localStorage.getItem('theme'); } catch (e) {}
        document.documentElement.dataset.theme = theme === 'dark' || theme === 'light'
            ? theme
            : (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    })();
</script>
<title>{{ $title ?? 'BigPipe' }}</title>
<meta name="description" content="BigPipe for PHP: send the page at once and every part of it as soon as it is ready, and drive the DOM, dialogs and JavaScript modules from the server.">
<meta property="og:type" content="website">
<meta property="og:site_name" content="BigPipe">
<meta property="og:title" content="{{ $title ?? 'BigPipe' }}">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
@if (request()->is('app', 'app/*'))
    <meta name="robots" content="noindex">
@endif

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Familjen+Grotesk:wght@500;600&family=IBM+Plex+Sans:wght@400;500&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

{{-- The built CSS is a stylesheet of its own; on the dev server app.js injects it. --}}
@if (\Illuminate\Support\Facades\Vite::isRunningHot())
    {{-- Dev: the stylesheet is linked too, so the first paint is styled before app.js has run. --}}
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\Vite::asset('resources/css/app.css') }}">
@else
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\Vite::asset('style.css') }}">
@endif
@vite('resources/js/app.js')
