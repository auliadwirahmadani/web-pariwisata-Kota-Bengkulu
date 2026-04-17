@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
          <h5 class="mb-0">
            <i class="bi bi-person-gear me-1"></i>
            Edit Akun
          </h5>
        </div>

        <div class="card-body">

          {{-- Notifikasi sukses --}}
          @if (session('status') === 'profile-updated')
            <div class="alert alert-success">
              ✅ Perubahan akun berhasil disimpan.
            </div>
          @endif

          {{-- FORM EDIT AKUN --}}
          <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            {{-- ================= NAMA ================= --}}
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Nama Lengkap
              </label>
              <input type="text"
                     name="name"
                     class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', $user->name) }}"
                     required>

              @error('name')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
              @enderror
            </div>

            {{-- ================= EMAIL ================= --}}
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Email
              </label>
              <input type="email"
                     name="email"
                     class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email', $user->email) }}"
                     required>

              @error('email')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
              @enderror
            </div>

            <hr>

            {{-- ================= PASSWORD BARU ================= --}}
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Password Baru
              </label>
              <input type="password"
                     name="password"
                     class="form-control @error('password') is-invalid @enderror"
                     placeholder="Kosongkan jika tidak ingin mengganti">

              @error('password')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
              @enderror
            </div>

            {{-- ================= KONFIRMASI PASSWORD ================= --}}
            <div class="mb-4">
              <label class="form-label fw-semibold">
                Konfirmasi Password Baru
              </label>
              <input type="password"
                     name="password_confirmation"
                     class="form-control">
            </div>

            {{-- ================= TOMBOL ================= --}}
            <div class="d-flex justify-content-end gap-2">
              <a href="{{ url()->previous() }}"
                 class="btn btn-secondary">
                Batal
              </a>

              <button type="submit"
                      class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
