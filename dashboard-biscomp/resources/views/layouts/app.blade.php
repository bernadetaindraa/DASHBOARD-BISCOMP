<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
</head>
<body>

    @include('layouts.partials.navbar')

    @include('layouts.partials.header')

    <main class="container-fluid px-4 px-lg-5 pb-5">
        @include('layouts.partials.alerts')

        @yield('content')
    </main>

    @include('layouts.partials.confirm-modal')

    @include('layouts.partials.scripts')

</body>
</html>
