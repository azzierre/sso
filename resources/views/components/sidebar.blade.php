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
