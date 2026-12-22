@foreach($items as $item)
    @php
        $hasChildren = $item->activeChildren && $item->activeChildren->isNotEmpty();
        $cleanUrl = trim($item->url, '/');
        $isActive = ($item->url === '/' && Request::is('/')) || ($cleanUrl !== '' && $cleanUrl !== '#' && Request::is($cleanUrl . '*'));
        $linkClass = ($depth === 0 ? 'elementor-item' : 'elementor-sub-item')
            . ($item->url === '#' ? ' elementor-item-anchor' : '')
            . ($isActive ? ' elementor-item-active' : '')
            . ' menu-link';
    @endphp
    <li class="menu-item {{ $item->url === '/' ? 'menu-item-home' : '' }} {{ $hasChildren ? 'menu-item-has-children' : '' }} {{ $isActive ? 'current-menu-item current_page_item' : '' }}">
        <a href="{{ $item->url }}"
           @if($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif
           {!! $isActive ? 'aria-current="page"' : '' !!}
           class="{{ $linkClass }}">{{ $item->label }}</a>
        @if($hasChildren)
            <ul class="sub-menu elementor-nav-menu--dropdown">
                @include('partials.nav_items', ['items' => $item->activeChildren, 'depth' => $depth + 1])
            </ul>
        @endif
    </li>
@endforeach
