@extends('admin.layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Ensiklopedia</h1>

<form action="{{ route('admin.encyclopedia.update', $item->id) }}"
      method="POST"
      enctype="multipart/form-data"
      style="max-width:600px">

    @csrf
    @method('PUT')

    <div class="form-group mb-3">
        <label>Judul</label>
        <input type="text"
               name="title"
               value="{{ $item->title }}"
               class="w-full">
    </div>

    <div class="form-group mb-3">
        <label>Isi Artikel</label>
        <textarea name="content"
                  rows="6"
                  class="w-full">{{ $item->content }}</textarea>
    </div>

    <div class="form-group mb-3">
        <label>Gambar</label><br>

        @if($item->image)
            <img src="{{ asset('storage/'.$item->image) }}"
                 style="max-width:150px; display:block; margin-bottom:10px;">
        @endif

        <input type="file" name="image">
        <small style="color:#666">Kosongkan jika tidak ingin mengganti gambar</small>
    </div>

    <div class="form-group mb-4">
        <label>Video URL</label>
        <input type="url"
               name="video_url"
               value="{{ $item->video_url }}"
               class="w-full">
    </div>

    <button class="bg-green-600 text-white px-4 py-2">
        Update
    </button>

    <a href="{{ route('admin.encyclopedia.index') }}"
       style="margin-left:10px">
       Batal
    </a>
</form>
@endsection
