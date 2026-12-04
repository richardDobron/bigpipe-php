@props(['eyebrow', 'title'])

<div class="page-head">
    <div class="eyebrow"><span class="label">{{ $eyebrow }}</span><span class="bar"></span></div>
    <h1 class="hero-title page-title">{{ $title }}</h1>
    <p class="lead mt-3">{{ $slot }}</p>
</div>
