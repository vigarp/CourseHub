@extends('admin.template')
@section('title', 'Profil Perusahaan - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Profil Perusahaan</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="name" value="{{ old('name', $profile->name) }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" class="form-control @error('tagline') is-invalid @enderror">
                    @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Tentang Kami</label>
                <textarea name="about" rows="4" class="form-control @error('about') is-invalid @enderror">{{ old('about', $profile->about) }}</textarea>
                @error('about')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Visi</label>
                    <textarea name="vision" rows="3" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
                    @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Misi</label>
                    <textarea name="mission" rows="3" class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $profile->mission) }}</textarea>
                    @error('mission')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="address" value="{{ old('address', $profile->address) }}" class="form-control @error('address') is-invalid @enderror">
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Logo / Foto (opsional)</label>
                @if ($profile->image)
                    <div class="mb-2"><img src="{{ asset('assets/images/'.$profile->image) }}" class="img-thumbnail" style="max-width: 160px;"></div>
                @endif
                <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan Profil</button>
        </form>
    </div></div>
</div>
@endsection
