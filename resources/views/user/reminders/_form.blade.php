@csrf

<div class="form-wrapper">

    <div class="form-group">
        <label>Judul Pengingat</label>
        <input type="text"
               name="title"
               value="{{ old('title', $reminder->title ?? '') }}"
               required>
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="description">{{ old('description', $reminder->description ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label>Waktu Pengingat</label>
        <input type="datetime-local"
               name="remind_at"
               value="{{ old('remind_at',
                   isset($reminder)
                   ? $reminder->remind_at->format('Y-m-d\TH:i')
                   : ''
               ) }}"
               required>

        <small style="color:#6b7280">
            Pilih tanggal dan jam, lalu klik di luar kolom
        </small>
    </div>

</div>
