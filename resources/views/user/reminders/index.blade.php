@extends('user.layouts.app')

@section('content')
<div class="card">
    <h1 class="text-xl font-bold mb-4">Pengingat Saya</h1>

    <a href="{{ route('user.reminders.create') }}"
       class="btn btn-primary mb-4">
        + Tambah Reminder
    </a>

    {{-- SORT BAR (SAMA DENGAN ADMIN) --}}
    <form method="GET"
          action="{{ route('user.reminders.index') }}"
          class="sort-bar">

        <div class="sort-group">
            <label>Urutkan</label>
            <select name="order">
                <option value="time_asc" {{ request('order','time_asc') === 'time_asc' ? 'selected' : '' }}>
                    Waktu (Terbaru)
                </option>
                <option value="time_desc" {{ request('order') === 'time_desc' ? 'selected' : '' }}>
                    Waktu (Terlama)
                </option>
                <option value="status_waiting" {{ request('order') === 'status_waiting' ? 'selected' : '' }}>
                    Status (Menunggu dulu)
                </option>
                <option value="status_sent" {{ request('order') === 'status_sent' ? 'selected' : '' }}>
                    Status (Terkirim dulu)
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-sort">
            Terapkan
        </button>
    </form>

    {{-- TABLE --}}
    <table class="table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($reminders as $r)
            <tr>
                <td>{{ $r->title }}</td>
                <td>{{ $r->remind_at->format('d M Y H:i') }}</td>
                <td>
                    @if($r->email_sent)
                        <span class="status approved">Terkirim</span>
                    @else
                        <span class="status pending">Menunggu</span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('user.reminders.edit', $r) }}"
                           class="btn btn-edit">
                            Edit
                        </a>

                        <button onclick="openDeleteModal({{ $r->id }})"
                                class="btn btn-delete">
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Belum ada reminder
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- ================= MODAL DELETE ================= --}}
<div id="deleteModal"
     class="fixed inset-0 z-50 hidden
            bg-black/50 flex items-center justify-center">

    <div class="card max-w-md w-full">
        <h3 class="text-lg font-bold mb-3">
            Hapus Reminder
        </h3>

        <p class="text-muted mb-6">
            Apakah kamu yakin ingin menghapus reminder ini?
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

{{-- ================= SCRIPT ================= --}}
<script>
function openDeleteModal(id) {
    document.getElementById('deleteForm').action =
        `/user/reminders/${id}`;
    document.getElementById('deleteModal')
        .classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal')
        .classList.add('hidden');
}
</script>
@endsection
