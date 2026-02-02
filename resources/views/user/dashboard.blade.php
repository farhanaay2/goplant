@extends('user.layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Post -->
    <div class="bg-white rounded shadow p-6">
        <div class="text-gray-500">Post Saya</div>
        <div class="text-3xl font-bold mt-2">{{ $postCount }}</div>
        <a href="{{ route('user.posts.index') }}"
           class="text-green-700 mt-4 inline-block">
            Lihat Post →
        </a>
    </div>

    <!-- Forum -->
    <div class="bg-white rounded shadow p-6">
        <div class="text-gray-500">Forum Aktif</div>
        <div class="text-3xl font-bold mt-2">{{ $forumCount }}</div>
        <a href="{{ route('user.forums.index') }}"
           class="text-green-700 mt-4 inline-block">
            Lihat Forum →
        </a>
    </div>

    <!-- Reminder -->
    <div class="bg-white rounded shadow p-6">
        <div class="text-gray-500">Reminder</div>
        <div class="text-3xl font-bold mt-2">{{ $reminderCount }}</div>
        <a href="{{ route('user.reminders.index') }}"
           class="text-green-700 mt-4 inline-block">
            Lihat Reminder →
        </a>
    </div>

</div>
@endsection
