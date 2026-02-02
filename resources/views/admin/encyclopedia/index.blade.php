@extends('admin.layouts.app')

@section('content')
<div class="card">
    <h1 class="text-xl font-bold mb-4">Ensiklopedia Tanaman</h1>

    <a href="{{ route('admin.encyclopedia.create') }}"
       class="btn btn-primary mb-4">
        + Tambah Ensiklopedia
    </a>

    {{-- FILTER BAR --}}
    <form method="GET"
          action="{{ route('admin.encyclopedia.index') }}"
          class="filter-bar">

        <input type="text"
               name="q"
               value="{{ request('q') }}"
               placeholder="Cari judul atau isi...">

        <select name="sort">
            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>
                Tanggal (Terbaru)
            </option>
            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                Tanggal (Terlama)
            </option>
            <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>
                Judul (A–Z)
            </option>
            <option value="za" {{ request('sort') == 'za' ? 'selected' : '' }}>
                Judul (Z–A)
            </option>
        </select>

        <button type="submit" class="btn btn-sort">Terapkan</button>

        <a href="{{ route('admin.encyclopedia.index') }}"
           class="btn btn-secondary">
            Reset
        </a>
    </form>

    @if($data->isEmpty())
        <p class="text-muted">Belum ada data.</p>
    @else
        @foreach ($data as $item)
            <div class="card item-card">

                <h3 class="text-lg font-semibold mb-2">
                    {{ $item->title }}
                </h3>

                @if($item->image)
                    <img src="{{ asset('storage/'.$item->image) }}"
                         class="item-image">
                @endif

                <p class="item-content">
                    {{ $item->content }}
                </p>

                @if($item->video_url)
                    <iframe class="item-video"
                        src="{{ str_replace('watch?v=', 'embed/', $item->video_url) }}"
                        allowfullscreen>
                    </iframe>
                @endif

                <div class="action-buttons">
                    <a href="{{ route('admin.encyclopedia.edit', $item->id) }}"
                       class="btn btn-edit">
                        Edit
                    </a>

                    <button onclick="openDeleteModal({{ $item->id }})"
                            class="btn btn-delete">
                        Hapus
                    </button>
                </div>
            </div>
        @endforeach
    @endif
</div>

{{-- MODAL DELETE --}}
<div id="deleteModal"
     class="fixed inset-0 z-50 hidden
            bg-black/50 flex items-center justify-center">

    <div class="card max-w-md w-full">
        <h3 class="text-lg font-bold mb-3">
            Hapus Ensiklopedia
        </h3>

        <p class="text-muted mb-6">
            Apakah kamu yakin ingin menghapus data ini?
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

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
function openDeleteModal(id) {
    const modal = document.getElementById('deleteModal');
    const form  = document.getElementById('deleteForm');

    form.action = `/admin/encyclopedia/${id}`;
    modal.classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal')
        .classList.add('hidden');
}
</script>
@endsection
