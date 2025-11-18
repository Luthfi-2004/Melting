<!doctype html>
<html lang="en">
<head>
    <title>@yield('title', $title ?? 'SandLab')</title>
    
    {{-- Ini akan memanggil semua isi dari layouts/head.blade.php --}}
    @include('components.head') 
    
    {{-- Ini untuk CSS tambahan per halaman (jika ada) --}}
    @stack('styles')
</head>

<body data-sidebar="dark">
    <div id="layout-wrapper">
        
        {{-- Memanggil Topbar --}}
        @include('components.topbar')

        {{-- Memanggil Sidebar --}}
        @include('components.sidebar')

        {{-- Area Konten Utama --}}
        <div class="main-content">
            <div class="page-content">
                {{ $slot  }}
            </div>

            {{-- Memanggil Footer --}}
            @include('components.footer')
        </div>
        {{-- Memanggil Rightbar --}}
        @include('components.rightbar')

    </div>
    {{-- Overlay untuk Rightbar --}}
    <div class="rightbar-overlay"></div>

    {{-- Memanggil semua file JS dari layouts/scripts.blade.php --}}
    @include('components.scripts')

    {{-- Ini untuk JS tambahan per halaman (jika ada) --}}
    @stack('scripts')
</body>
</html>