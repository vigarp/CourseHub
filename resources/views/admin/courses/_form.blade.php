@csrf
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Judul Kursus</label>
        <input type="text" name="title" value="{{ old('title', $course->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" list="category-list" value="{{ old('category', $course->category ?? '') }}" class="form-control @error('category') is-invalid @enderror">
        <datalist id="category-list">
            @foreach ($categories as $category)<option value="{{ $category }}">@endforeach
        </datalist>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Instruktur</label>
        <input type="text" name="instructor" value="{{ old('instructor', $course->instructor ?? '') }}" class="form-control @error('instructor') is-invalid @enderror">
        @error('instructor')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Durasi</label>
        <input type="text" name="duration" value="{{ old('duration', $course->duration ?? '') }}" placeholder="36 Jam (8 Minggu)" class="form-control @error('duration') is-invalid @enderror">
        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Harga (Rp, 0 = Gratis)</label>
        <input type="number" name="price" min="0" step="1" value="{{ old('price', isset($course) ? (int) $course->price : 0) }}" class="form-control @error('price') is-invalid @enderror">
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Gambar (png/jpg/webp, maks 2MB)</label>
    @isset($course)
        <div class="mb-2"><img src="{{ asset('assets/images/'.$course->image) }}" class="img-thumbnail" style="max-width: 160px;"></div>
    @endisset
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Batal</a>
<button type="submit" class="btn btn-primary">Simpan</button>
