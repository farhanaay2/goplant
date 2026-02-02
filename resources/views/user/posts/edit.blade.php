@extends('user.layouts.app')

@section('content')
<div class="form-wrapper">
    <h1 class="text-xl font-bold mb-4">Edit Postingan</h1>

    <form id="updateForm"
          method="POST"
          action="{{ route('user.posts.update', $post) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" value="{{ $post->title }}">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category">
                <option value="news" {{ $post->category=='news'?'selected':'' }}>Berita</option>
                <option value="info" {{ $post->category=='info'?'selected':'' }}>Informasi</option>
                <option value="announcement" {{ $post->category=='announcement'?'selected':'' }}>Pengumuman</option>
            </select>
        </div>

        <div class="form-group">
            <label>Isi</label>
            <textarea name="content">{{ $post->content }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar</label>
            @if($post->image)
                <img src="{{ asset('storage/'.$post->image) }}"
                     style="max-width:120px;">
            @endif
            <input type="file" name="image">
        </div>

        <div class="flex gap-3 mt-4">
            {{-- tombol buka modal --}}
            <button type="button"
                    onclick="openUpdateModal()"
                    class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('user.posts.index') }}"
               class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>

{{-- ================= MODAL UPDATE ================= --}}
<div id="updateModal"
     class="fixed inset-0 z-50 hidden
            bg-black/50 flex items-center justify-center">

    <div class="card max-w-md w-full">
        <h3 class="text-lg font-bold mb-3">
            Simpan Perubahan
        </h3>

        <p class="text-muted mb-6">
            Apakah kamu yakin ingin menyimpan perubahan pada postingan ini?
        </p>

        <div class="flex justify-end gap-3">
            <button onclick="closeUpdateModal()"
                    class="btn btn-secondary">
                Batal
            </button>

            <button onclick="submitUpdateForm()"
                    class="btn btn-primary">
                Ya, Simpan
            </button>
        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
function openUpdateModal() {
    document.getElementById('updateModal')
        .classList.remove('hidden');
}

function closeUpdateModal() {
    document.getElementById('updateModal')
        .classList.add('hidden');
}

function submitUpdateForm() {
    document.getElementById('updateForm').submit();
}
</script>
@endsection
