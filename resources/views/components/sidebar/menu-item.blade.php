@props(['item'])

@php
  $isActive = Request::is($item['segment']);

  $activeClass = 'bg-base-300 text-base-content font-bold';
  $inactiveClass = 'text-base-100 font-normal';
  $hoverClass = 'hover:bg-base-100 hover:text-base-content';

  $classes = 'flex items-center gap-2 p-3 rounded-lg ' . ($isActive ? $activeClass : $inactiveClass) . ' ' . $hoverClass;
@endphp

<a class="{{ $classes }}" wire:navigate href="{{ isset($item['params']) ? route($item['route'], $item['params']) : route($item['route']) }}">
  <i class="{{ $item['icon'] }} w-6 text-center"></i>
  <span class="capitalize">{{ $item['text'] }}</span>
</a>