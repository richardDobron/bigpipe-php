@extends('layouts.base')

@section('canvas')
    <section>
        <div class="page page-tight">
            <div class="eyebrow">
                <a href="/#tutorials" class="label">← Tutorials</a><span class="bar"></span>
            </div>

            <div class="tut-head">
                <div>
                    <h1 class="hero-title tut-title">@yield('header')</h1>
                    <div class="lead tut-intro mt-5">@yield('description')</div>
                    <div class="tut-intro mt-2">@yield('bullet-description')</div>
                </div>
                <div class="code-window">
                    <div class="chrome"><i></i><i></i><i></i><span>Controller.php</span></div>
                    <pre class="line-numbers"><code class="language-php">@yield('code')</code></pre>
                </div>
            </div>
        </div>
    </section>

    <section class="page playground">
        <div class="eyebrow"><span class="label">Try it</span></div>
        <div class="playground-grid">
            <div class="examples">@yield('examples')</div>
            <aside class="inspector">
                <div class="inspector-head">
                    <span class="live"></span>
                    <span class="title">Server responses</span>
                </div>
                <p class="inspector-empty">Use an example: what the server sends back shows up here, as DOM operations, module calls and payload.</p>
                <ol id="inspector-log"></ol>
            </aside>
        </div>
    </section>

    @php(\dobron\BigPipe\BigPipe::page()->call('tutorial/Code', 'highlight'))
    @php(\dobron\BigPipe\BigPipe::page()->call('tutorial/Inspector', 'init'))
@endsection
