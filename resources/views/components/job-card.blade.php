@props(['job'])
<div class="px-3 py-4 bg-white/14 rounded-xl flex flex-col text-center border border-transparent hover:border-blue-800 group transition-colors duration-1000">
    <div class="self-start font-bold text-sm">{{$job->employer->name}}</div>

    <div class="py-4 ">
        <a href="{{$job->url}}" target="_blank" class="group-hover:text-blue-600 transition-colors duration-1000 text-xl font-bold">
            {{$job->title}}</a>
        <p class="text-sm mt-4">{{$job->schedule}} - FROM {{$job->salary}}</p>
    </div>


    <div class="flex justify-between items-center mt-auto">
        <div class=" ">
            @foreach($job->tags as $tag)
            <x-job-tag :$tag size="small"/>
            @endforeach
        </div>
        <x-logo :job="$job" width="30"></x-logo>
    </div>

</div>

