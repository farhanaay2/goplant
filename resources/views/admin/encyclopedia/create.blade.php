@extends('admin.layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Ensiklopedia</h1>

<form action="{{ route('admin.encyclopedia.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="title" class="w-full">
    </div>

    <div class="form-group">
        <label>Isi Artikel</label>
        <textarea name="content" rows="6" class="w-full"></textarea>
    </div>

    

    <div class="form-group">
        <label>Foto</label>
        <input type="file" name="image">
    </div>

    <div class="form-group">
        <label>Video URL</label>
        <input type="url" name="video_url" class="w-full">
    </div>

    <button class="bg-green-600 text-white px-4 py-2">
        Simpan
    </button>
	<a href="{{ route('admin.encyclopedia.index') }}"
       style="margin-left:10px">
       Batal
    </a>
</form>
@endsection
