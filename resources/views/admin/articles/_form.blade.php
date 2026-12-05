@csrf
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Penulis</label>
        <input type="text" name="author" value="{{ old('author', $article->author ?? auth()->user()->name) }}" class="form-control @error('author') is-invalid @enderror">
        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Isi Artikel</label>
    <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['Terbit', 'Draft'] as $status)
                <option value="{{ $status }}" @selected(old('status', $article->status ?? 'Terbit') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8 mb-3">
        <label class="form-label">Gambar (opsional, png/jpg/webp, maks 2MB)</label>
        @if (! empty($article?->image))
            <div class="mb-2"><img src="{{ asset('assets/images/'.$article->image) }}" class="img-thumbnail" style="max-width: 160px;"></div>
        @endif
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
<button type="submit" class="btn btn-primary">Simpan</button>
