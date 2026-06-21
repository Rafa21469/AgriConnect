@props(['name'])

{{-- Renders an inline SVG from resources/icons when $name ends in .svg,
     otherwise falls back to rendering the value as-is (e.g. an emoji). --}}
@if (is_string($name) && str_ends_with($name, '.svg') && file_exists(resource_path('icons/' . $name)))
    <span {{ $attributes }}>{!! file_get_contents(resource_path('icons/' . $name)) !!}</span>
@else
    <span {{ $attributes }}>{{ $name }}</span>
@endif
