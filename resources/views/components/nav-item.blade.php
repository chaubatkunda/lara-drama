@props([
    'route',
    'icon',
    'activeIcon',
    'label' => null,
    'active' => false,
])

<a href="{{ route($route) }}"
   class="flex items-center gap-1 px-6 py-2 rounded-full
   {{ $active ? 'bg-secondary' : 'bg-light/[14%]' }}">

    <img class="w-6 h-6 {{ $active ? 'scale-125' : '' }}"
         src="{{ asset($active ? $activeIcon : $icon) }}">

    @if($active && $label)
        <span class="leading-8 text-black font-semibold tracking-[-0.41px]">
            {{ $label }}
        </span>
    @endif
</a>
