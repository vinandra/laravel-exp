@props(['highlight' => false])


<div @class(['highlight' => $highlight, 'card'])>
    {{ $slot }}
    <a {{ $attributes }} class="btn">view detail</a>
</div>
