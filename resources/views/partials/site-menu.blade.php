{{-- Main menu items (ElementsKit nav markup). Items: resources/data/navigation.php. --}}
@foreach (app(\App\Support\ContentRepository::class)->get('navigation')['menu'] as $item)
    @php
        $url = route($item['route'], $item['params'] ?? []);
        $isCurrent = url()->current() === $url;
        $typeClasses = $item['type'] === 'page'
            ? 'menu-item-type-post_type menu-item-object-page'
            : 'menu-item-type-custom menu-item-object-custom';
    @endphp
<li id="menu-item-{{ $item['id'] }}" class="menu-item {{ $typeClasses }}{{ $isCurrent ? ' current-menu-item current_page_item' : '' }}{{ ! empty($item['home']) ? ' menu-item-home' : '' }} menu-item-{{ $item['id'] }} nav-item elementskit-mobile-builder-content{{ $isCurrent ? ' active' : '' }}" data-vertical-menu=750px><a href="{{ $url }}" class="ekit-menu-nav-link{{ $isCurrent ? ' active' : '' }} menu-link"@if ($isCurrent) aria-current="page"@endif>{{ $item['label'] }}</a></li>
@endforeach
