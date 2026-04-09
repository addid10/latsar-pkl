<!DOCTYPE html>

<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="../assets/"
    data-template="vertical-menu-template-free">

<head>
    @include('layouts.head')
</head>

<body>
    @include('layouts.navbar')
    @yield('content')
    @include('layouts.footer')

    @include('layouts.js')
</body>

</html>
