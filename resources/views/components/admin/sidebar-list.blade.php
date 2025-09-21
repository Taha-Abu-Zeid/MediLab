@props(['page', 'link', 'active'])

<li class="menu-item @if ($active ?? false) active @endif">
    <a href="{{ route($link) }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">{{ $page }}</div>
    </a>
</li>
