<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('home.index') }}" class="app-brand-link">
            {{-- <span class="app-brand-logo demo">
            </span> --}}
            <span class="app-brand-text demo menu-text fw-bolder ms-2">{{ config('app.name') }}</span>
        </a>

        <a href="javascript:void(0);"
        class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    @foreach (config('menu.menus') as $menuCategory => $menus)

    @if($menuCategory == basename(request()->segment(1)))
    <ul class="menu-inner py-1">
        @foreach ($menus as $menu)

            @if(!empty($menu['head-title']))
                @if(!empty($menu['can']))
                    @can('isAccessible', $menu['can'])
                    <li class="menu-header small text-uppercase">
                        <span class="menu-header-text">{{ $menu['head-title'] }}</span>
                    </li>
                    @endcan
                @endif

            @endif

            @foreach ($menu['menu'] as $item)
                @can('isAccessible', $item['can'])
                <li class="menu-item {{ '/' . basename(request()->segment(2)) === $item['url']
                || '/' . request()->segment(2) . '/' . request()->segment(3) == $item['url'] ? 'active' : '' }}">
                    <a href="/{{ $menuCategory }}{{ $item['url'] }}" class="menu-link">
                        <i class="menu-icon tf-icons bx {{ $item['icon'] }}"></i>
                        <div data-i18n="{{ $item['text'] }}">{{ $item['text'] }}</div>
                    </a>
                </li>
                @endcan
            @endforeach

        @endforeach
        <li class="menu-item mt-2">
            <a href="{{ route('home.index') }}" class="menu-link" style="background-color: #e3e3e3">
                <i class="menu-icon tf-icons bx bx-arrow-back"></i>
                <div>Kembali</div>
            </a>
        </li>
    </ul>
    @endif

    @endforeach
</aside>
