<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-layer-group"></i>
            <span>NIGMAGRID INDONESIA</span>
        </div>
        <ul class="sidebar-menu">
            @foreach(config('menu') as $menu)
                <li>    
                    <a href="{{ $menu['route'] === '#' ? '#' : route($menu['route']) }}"
                       class="{{ request()->routeIs($menu['route']) ? 'active' : '' }}">
                        <i class="{{ $menu['icon'] }}"></i> {{ $menu['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <input type="text" placeholder="Type here...">
            <div class="user-menu">
                <span style="color: #666; font-size: 0.875rem;">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
                </form>
            </div>
        </div>

        <div class="content-area">
            @yield('content')
        </div>
    </div>
</body>
</html>
