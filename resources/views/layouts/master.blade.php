<!DOCTYPE html>
<html lang="en">

@include('layouts.body.head')

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">

    {{-- Preloader --}}
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>

    {{-- Sidebar --}}
    @include('layouts.body.sidebar')

    {{-- Header / Navbar --}}
    @include('layouts.body.navbar')

    {{-- Main Content --}}
    <div class="pc-container">
        <div class="pc-content">
            @yield('content')
        </div>
    </div>

    {{-- Footer scripts --}}
    @include('layouts.body.footer-scripts')

</body>
</html>
