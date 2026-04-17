@extends('layouts.app')

@section('title', 'Verifikasi Email')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-sm">
        <div class="card-body text-center p-4">

          <h4 class="fw-bold mb-3 text-primary">
            Verifikasi Alamat Email
          </h4>

          <p class="text-muted mb-4">
            Terima kasih telah mendaftar.  
            Sebelum melanjutkan, silakan verifikasi email Anda melalui tautan yang telah dikirimkan.
          </p>

          @if (session('status') === 'verification-link-sent')
            <div class="alert alert-success">
              Link verifikasi baru telah dikirim ke email Anda.
            </div>
          @endif

          <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary w-100 mb-3">
              Kirim Ulang Email Verifikasi
            </button>
          </form>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger w-100">
              Logout
            </button>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
