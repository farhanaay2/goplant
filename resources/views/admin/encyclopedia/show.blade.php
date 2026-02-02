@extends('admin.layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">{{ $item->title }}</h1>

{{-- GAMBAR --}}
@if($item->gambar)
    <img src="{{ asset('storage/'.$item->image) }}"
         class="rounded mb-4 max-w-xl">
@endif

{{-- VIDEO --}}
@if($item->video_url)
    <iframe width="100%" height="315"
        src="{{ str_replace('watch?v=', 'embed/', $item->video_url) }}"
        allowfullscreen>
    </iframe>
@endif

<p class="mt-4">
    {!! nl2br(e($item->content)) !!}
</p>
@endsection
