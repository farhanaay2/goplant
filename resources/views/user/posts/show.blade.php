@extends('user.layouts.app')

@section('content')
<div class="card">

    {{-- JUDUL --}}
    <h1 class="text-xl font-bold mb-2">
        {{ $post->title }}
    </h1>

    {{-- META --}}
    <p style="color:#555;">
        <strong>Kategori:</strong> {{ ucfirst($post->category) }} |
        <strong>Penulis:</strong> {{ $post->user->name }} |
        <strong>Tanggal:</strong> {{ $post->created_at->format('d M Y') }}
    </p>

    {{-- GAMBAR --}}
    @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}"
             style="max-width:500px; margin:20px 0;">
    @endif

    {{-- KONTEN --}}
    <div style="margin-top:15px; line-height:1.7;">
        {!! nl2br(e($post->content)) !!}
    </div>

    {{-- AKSI PEMILIK --}}
    @if($post->user_id === auth()->id())
		<div class="mt-5 flex gap-3">
			<a href="{{ route('user.posts.edit', $post) }}"
			   class="btn btn-edit">
				Edit
			</a>

			<button onclick="openDeleteModal()"
					class="btn btn-delete">
				Hapus
			</button>
		</div>
	@endif

    <hr style="margin:30px 0;">

    {{-- KOMENTAR --}}
    <h2 class="text-lg font-bold mb-4">Komentar</h2>

    @if($post->comments->isEmpty())
        <p><em>Belum ada komentar.</em></p>
    @else
        @include('user.comments.post._item', [
			'comments' => $post->comments
		])
    @endif

    <hr style="margin:30px 0;">

    {{-- TAMBAH KOMENTAR --}}
    <h2 class="text-lg font-bold mb-3">Tulis Komentar</h2>

    <form method="POST"
          action="{{ route('user.posts.comments.store', $post) }}">
        @csrf

        <textarea name="comment"
                  rows="4"
                  required
                  placeholder="Tulis komentar Anda..."
                  style="width:100%; padding:10px;"></textarea>

        <div style="margin-top:10px;">
            <button type="submit" class="btn-primary">
                Kirim
            </button>
            <button type="reset"
                    class="btn-secondary"
                    style="margin-left:6px;">
                Hapus
            </button>
        </div>
    </form>

    {{-- KEMBALI --}}
    <a href="{{ route('user.posts.index') }}"
       class="btn-secondary"
       style="margin-top:25px; display:inline-block;">
        ← Kembali ke Postingan
    </a>

</div>

{{-- ================= MODAL DELETE ================= --}}
<div id="deleteModal"
     class="fixed inset-0 z-50 hidden
            bg-black/50 flex items-center justify-center">

    <div class="card max-w-md w-full">
        <h3 class="text-lg font-bold mb-3">
            Hapus Postingan
        </h3>

        <p class="text-muted mb-6">
            Apakah kamu yakin ingin menghapus postingan ini?
            <br>
            <span class="text-red-600 font-semibold">
                Tindakan ini tidak dapat dibatalkan.
            </span>
        </p>

        <div class="flex justify-end gap-3">
            <button onclick="closeDeleteModal()"
                    class="btn btn-secondary">
                Batal
            </button>

            <form method="POST"
                  action="{{ route('user.posts.destroy', $post) }}">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="btn btn-delete">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openDeleteModal() {
    document.getElementById('deleteModal')
        .classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal')
        .classList.add('hidden');
}
</script>
@endsection

