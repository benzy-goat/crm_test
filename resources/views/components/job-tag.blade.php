@props(['tag','size' => 'base'])
@php
$classes = "bg-white/9 text-bold hover:bg-white/38 transition-colors duration-300 rounded-xl";

if ($size === "small"){
    $classes .=" py-1 px-3 text-xs";
}
if ($size === "base"){
    $classes .=" py-1 px-5 text-md";
}

@endphp

<a href="/tags/{{$tag->name}}" class="{{$classes}}">{{$tag->name}}</a>
