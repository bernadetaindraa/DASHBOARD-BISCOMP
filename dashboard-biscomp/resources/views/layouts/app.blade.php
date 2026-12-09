<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
</head>
<body>

    {{-- Top Navigation Bar & Mobile Sidebar --}}
    @include('layouts.partials.navbar')

    {{-- Page Breadcrumb, Title & Actions --}}
    @include('layouts.partials.header')

    {{-- Main Page Content --}}
    <main class="container-fluid px-4 px-lg-5 pb-5">
        @include('layouts.partials.alerts')

        @yield('content')
    </main>

    {{-- Shared UI Annual Report Modal --}}
    @include('layouts.partials.annual-report-modal')

    {{-- Shared Global Confirmation Modal --}}
    @include('layouts.partials.confirm-modal')

    {{-- Global Scripts & Page Script Stack --}}
    @include('layouts.partials.scripts')

</body>
</html>
