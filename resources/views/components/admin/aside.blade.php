@php
    $links = [
        [
            'name' => 'Dashboard',
            'data-feather' => 'home',
            'route' => route('dashboard'),
            'active' => request()->routeIs('dashboard')
        ],
        [
            'name' => 'Dominios',
            'data-feather' => 'database',
            'route' => route('dominios.index'),
            'active' => request()->routeIs('dominios.*')
        ],
        [
            'name' => 'Clientes',
            'data-feather' => 'users',
            'route' => route('clientes.index'),
            'active' => request()->routeIs('clientes.*')
        ],

    ];
@endphp

<aside class="sidebar-wrapper">
    <div class="sidebar sidebar-collapse" id="sidebar">
        <div class="sidebar__menu-group">
            <ul class="sidebar_nav">
                <li class="menu-title">
                    <span>Menú principal</span>
                </li>
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['route'] }}" class="{{ $link['active'] ? 'active' : '' }}">
                            <span data-feather="{{ $link['data-feather'] }}" class="nav-icon"></span>
                            <span class="menu-text">{{ $link['name'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</aside>
