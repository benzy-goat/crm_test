@props(['job'])
<div class="px-3 py-4 bg-white/14 rounded-xl flex flex-row space-x-6 border border-transparent hover:border-blue-800 group transition-colors duration-1000">

   <x-employer-logo></x-employer-logo>
    <x-logo :$job ></x-logo>

    <div class="flex-1 flex flex-col">
        <a class="self-start  text-sm text-gray-400">{{$job->employer->name}}</a>
        <a href="{{$job->url}}" target="_blank" class="font-bold text-xl mt-2 group-hover:text-blue-600 transition-colors duration-1000">{{$job->title}}</a>
        <p  class="text-sm text-gray-400 mt-auto">{{$job->schedule}} - {{$job->salary}}</p>
    </div>

    <div >
        @foreach($job->tags as $tag)
            <x-job-tag :$tag />
        @endforeach
    </div>



    </div>


