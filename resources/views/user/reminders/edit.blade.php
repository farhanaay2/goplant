@extends('user.layouts.app')

@section('content')
<h1 class="mb-4 text-xl font-bold">Edit Pengingat</h1>

<form id="updateReminderForm"
      action="{{ route('user.reminders.update', $reminder) }}"
      method="POST">
    @csrf
    @method('PUT')

    @include('user.reminders._form')

    <div class="mt-4 flex gap-3">
        {{-- tombol buka modal --}}
        <button type="button"
                onclick="openUpdateModal()"
                class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('user.reminders.index') }}"
           class="btn btn-secondary">
            Batal
        </a>
    </div>
</form>

{{-- ================= MODAL UPDATE ================= --}}
<div id="updateModal"
     class="fixed inset-0 z-50 hidden
            bg-black/50 flex items-center justify-center">

    <div class="card max-w-md w-full">
        <h3 class="text-lg font-bold mb-3">
            Simpan Perubahan
        </h3>

        <p class="text-muted mb-6">
            Apakah kamu yakin ingin menyimpan perubahan pada pengingat ini?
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
    document.getElementById('updateReminderForm').submit();
}
</script>
@endsection
