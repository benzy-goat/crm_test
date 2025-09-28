@props(['width'=>90,'job'])

@php

    @endphp


<div>
        <a href="/home">
            <img style="width:{{$width}}px;height:{{$width}}px" class="rounded-lg"
                 src="{{$job->employer->logo}}">
        </a>


</div>
