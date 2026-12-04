<!doctype html>
<html lang="en" @yield('html_attributes')>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#09090b">
        @yield('meta_description')
        <title>{{ $__env->yieldContent('title', 'Project Moon Board') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="@yield('body_class', 'discussion-body')">
        <x-navbar :show-discussions="true" />
        <x-auth-panel />
        @yield('transition')
        @if (session('status'))
            <div class="discussion-flash" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
        @auth
            <x-report-dialog />
        @endauth
    </body>
</html>
