@extends('layouts.app')

@section('title', ($d->nama ?? 'Detail Destinasi') . ' | Dinas Pariwisata Kota Bengkulu')

@section('content')
<!-- ===== HERO / HEADER ===== -->
<section class="desc-hero position-relative text-white">
  <div class="desc-hero__bg"></div>
  <div class="container position-relative" style="z-index:2;">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <nav aria-label="breadcrumb" class="mb-2">
          <ol class="breadcrumb breadcrumb-light m-0 small">
            <li class="breadcrumb-item">
              <a href="{{ route('admin.preview.destinasi') }}" class="text-white-50 text-decoration-none">Destinasi</a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">
              {{ $d->nama ?? 'Detail' }}
            </li>
          </ol>
        </nav>

        <h1 class="fw-bold mb-2" style="font-size:clamp(1.6rem,4.6vw,2.8rem);">
          {{ $d->nama ?? '-' }}
        </h1>

        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
          <span class="badge rounded-pill bg-warning text-dark fw-semibold px-3 py-2">
            <i class="bi bi-tags me-1"></i>{{ $d->kategori ?? 'Umum' }}
          </span>
          @if($d->latitude && $d->longitude)
          <span class="badge rounded-pill bg-light text-dark fw-medium px-3 py-2">
            <i class="bi bi-geo-alt me-1"></i>{{ $d->latitude }}, {{ $d->longitude }}
          </span>
          @endif
        </div>

        @if(!empty($d->deskripsi))
          <p class="lead m-0 text-white-90">{{ $d->deskripsi }}</p>
        @endif

        <div class="d-flex flex-wrap gap-2 mt-4">
           @if(Auth::check() && Auth::user()->role === 'admin')
              <a href="{{ route('admin.preview.peta') }}" class="btn btn-warning text-primary fw-semibold rounded-pill px-4">
                <i class="bi bi-map-fill me-2"></i>Lihat Peta Interaktif
              </a>
              <a href="{{ route('admin.preview.destinasi') }}" class="btn btn-outline-light fw-semibold rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
              </a>
          @else
              <a href="{{ route('peta') }}" class="btn btn-warning text-primary fw-semibold rounded-pill px-4">
                <i class="bi bi-map-fill me-2"></i>Lihat Peta Interaktif
              </a>
              <a href="{{ route('destinasi') }}" class="btn btn-outline-light fw-semibold rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
              </a>
           @endif
        </div>
      </div>

      <div class="col-lg-5">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg bg-light-subtle">
          @if(!empty($d->gambar))
            <img src="{{ asset('storage/'.$d->gambar) }}"
                 alt="Gambar {{ $d->nama }}"
                 class="w-100 h-100 object-fit-cover" loading="lazy">
          @else
            <div class="d-flex align-items-center justify-content-center w-100 h-100">
              <div class="text-center text-muted">
                <i class="bi bi-image fs-1 d-block mb-2"></i>
                <small>Gambar belum tersedia</small>
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- wave pemisah -->
  <div class="desc-wave">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path fill="#fff" d="M0,120L1440,0L1440,120L0,120Z"></path>
    </svg>
  </div>
</section>

<!-- ===== BODY ===== -->
<section class="py-section bg-white">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <!-- Kolom kiri: konten -->
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Tentang Destinasi</h5>
            <p class="mb-0">{{ $d->deskripsi ?? 'Belum ada deskripsi.' }}</p>
          </div>
        </div>

        <!-- ===== RATING & KOMENTAR (SERVER-BACKED) ===== -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
          <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
              <h6 class="fw-bold m-0">Bagikan Penilaian</h6>
              <small class="text-muted">Klik bintang untuk memberi rating</small>
            </div>

            {{-- Stars (interactive) --}}
            <div id="rating-widget-{{ $d->id }}" class="d-flex align-items-center gap-1 rating-widget" data-id="{{ $d->id }}">
              @for($i=1;$i<=5;$i++)
                <button type="button" class="btn btn-sm btn-icon star-btn" data-value="{{ $i }}" aria-label="Beri rating {{ $i }}">
                  <i class="bi bi-star" data-value="{{ $i }}"></i>
                </button>
              @endfor

              <div class="ms-3 small text-muted" id="rating-summary-{{ $d->id }}">
                @php
                  $avg = $rating_avg ?? ($d->reviews()->avg('rating') ?? 0);
                  $count = $rating_count ?? $d->reviews->count();
                @endphp
                {{ $count > 0 ? number_format($avg,1).' dari '.$count.' ulasan' : 'Belum ada ulasan' }}
              </div>
            </div>

            <div class="mt-3">
              <label class="form-label">Tinggalkan Komentar</label>
              <textarea id="comment-box-{{ $d->id }}" class="form-control" rows="3" placeholder="Tulis komentarmu di sini..."></textarea>
              <div class="d-flex justify-content-end">
                <button id="save-comment-{{ $d->id }}" class="btn btn-primary mt-2">
                  <i class="bi bi-send me-1"></i> Simpan Komentar
                </button>
              </div>
            </div>

            <div class="mt-4">
              <h6 class="fw-bold">Komentar</h6>
              <div id="comments-container-{{ $d->id }}" class="comment-list small">
                {{-- server-side render existing reviews --}}
                @foreach($d->reviews as $r)
                  <div class="border-start ps-3 py-2 my-2 position-relative">

                    <div class="d-flex justify-content-between align-items-start">
                      <div>
                        <strong>{{ $r->name ?? 'Pengunjung' }}</strong>
                        <div class="small text-muted">
                          {{ optional($r->created_at)->format('d M Y H:i') }}
                        </div>
                      </div>

                      @if(Auth::check() && Auth::id() === $r->user_id)
                      <div class="dropdown">
                        <button class="btn btn-sm btn-light"
                          data-bs-toggle="dropdown"
                          data-bs-auto-close="outside">

                          <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <li>
                            <button
                              type="button"
                              class="dropdown-item edit-review-btn"
                              data-id="{{ $r->id }}"
                              data-comment="{{ e($r->comment) }}"
                              data-rating="{{ $r->rating ?? 1 }}">
                              ✏️ Edit
                            </button>


                          </li>
                          <li>
                            <button class="dropdown-item text-danger"
                              onclick="openDeleteConfirm({{ $r->id }})">
                              🗑️ Hapus
                            </button>
                          </li>
                        </ul>
                      </div>
                      @endif
                    </div>

                    {{-- rating --}}
                    <div class="mt-1 small">
                      @for($i=1;$i<=5;$i++)
                        <i class="bi {{ $r->rating && $i <= $r->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                      @endfor
                    </div>

                    @if($r->comment)
                      <p class="mt-2 mb-0">{{ $r->comment }}</p>
                    @endif

                  </div>
                @endforeach

              </div>
            </div>

          </div>
        </div>
        <!-- ===== END RATING & KOMENTAR ===== -->

      </div>

      <!-- Kolom kanan: info & peta -->
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Informasi</h5>

            <div class="d-grid gap-2">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-geo-alt-fill fs-4 text-primary"></i>
                <div>
                  <div class="fw-semibold">Koordinat</div>
                  <div class="text-muted">
                    {{ $d->latitude ?? '-' }}, {{ $d->longitude ?? '-' }}
                  </div>
                </div>
              </div>

              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-tags fs-4 text-primary"></i>
                <div>
                  <div class="fw-semibold">Kategori</div>
                  <div class="text-muted">{{ $d->kategori ?? '-' }}</div>
                </div>
              </div>
            </div>
          </div>

          @if($d->latitude && $d->longitude)
            <div class="ratio ratio-4x3 rounded-bottom-4 overflow-hidden" id="map"></div>
          @else
            <div class="p-4 pt-0 text-muted">
              <small>Lokasi belum tersedia.</small>
            </div>
          @endif
        </div>

        <!-- TOMBOL ADMIN PREVIEW -->
        <div class="d-grid gap-2 mt-3">
          @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.preview.destinasi') }}" class="btn btn-outline-primary rounded-pill">
              <i class="bi bi-grid-3x3-gap me-2"></i> Lihat Semua Destinasi
            </a>
            <a href="{{ route('admin.preview.peta') }}" class="btn btn-primary rounded-pill">
              <i class="bi bi-map me-2"></i> Buka Peta Interaktif
            </a>
          @else
            <a href="{{ route('destinasi') }}" class="btn btn-outline-primary rounded-pill">
              <i class="bi bi-grid-3x3-gap me-2"></i> Lihat Semua Destinasi
            </a>
            <a href="{{ route('peta') }}" class="btn btn-primary rounded-pill">
              <i class="bi bi-map me-2"></i> Buka Peta Interaktif
            </a>
           @endif 
        </div>
      </div>
    </div>
  </div>
</section>
{{-- ===== MODAL EDIT REVIEW (WAJIB DI DALAM CONTENT) ===== --}}
<div class="modal fade" id="editReviewModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Ulasan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="editReviewId">

        <div class="mb-3">
          <label class="form-label">Rating</label>
          <select id="editReviewRating" class="form-select">
            @for($i=1;$i<=5;$i++)
              <option value="{{ $i }}">{{ $i }} ⭐</option>
            @endfor
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Komentar</label>
          <textarea id="editReviewComment" class="form-control" rows="4"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" onclick="saveEditReview()">Simpan</button>
      </div>
    </div>
  </div>
</div>
<!-- ===== MODAL KONFIRMASI HAPUS ===== -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title text-danger">
          <i class="bi bi-exclamation-triangle me-2"></i>
          Konfirmasi Hapus
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <p class="mb-0">Yakin ingin menghapus komentar ini?</p>
      </div>

      <div class="modal-footer justify-content-center">
        <button class="btn btn-secondary" data-bs-dismiss="modal">
          Batal
        </button>
        <button class="btn btn-danger" id="confirmDeleteBtn">
          Ya, Hapus
        </button>
      </div>

    </div>
  </div>
</div>

@endsection

@push('head')
<style>
  :root{
    --brand-1:#0b66c3;
    --brand-2:#3acfd5;
  }
  .py-section{ padding-block:clamp(2.5rem, 5vw, 4.5rem); }

  /* ===== HERO ===== */
  .desc-hero{ overflow:clip; padding-block:clamp(3.5rem, 6vw, 5.5rem); }
  .desc-hero__bg{
    position:absolute; inset:0;
    background: linear-gradient(135deg, var(--brand-1) 0%, var(--brand-2) 100%);
    z-index:1;
  }
  .desc-wave{ position:absolute; left:0; right:0; bottom:-1px; z-index:1; line-height:0; }
  .desc-wave svg{ width:100%; height:min(16vw, 100px); display:block; }

  .text-white-90{ color:rgba(255,255,255,.92); }

  /* Util image */
  .object-fit-cover{ object-fit:cover; }
</style>
@endpush

@push('scripts')

  {{-- Leaflet Map --}}
  @if($d->latitude && $d->longitude)
  <script>
    // ===== EDIT KOMENTAR =====
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.edit-review-btn');
  if (!btn) return;

  e.preventDefault();
  e.stopPropagation();

  // 🔍 AMBIL DATA DARI BUTTON
  const id = btn.dataset.id;
  const comment = btn.dataset.comment;
  const rating = btn.dataset.rating;

  // 📝 ISI FORM MODAL
  document.getElementById('editReviewId').value = id;
  document.getElementById('editReviewComment').value = comment || '';
  document.getElementById('editReviewRating').value = rating || 1;

  // 🚀 BUKA MODAL
  const modalEl = document.getElementById('editReviewModal');
  const modal = new bootstrap.Modal(modalEl);
  modal.show();
});

    document.addEventListener('DOMContentLoaded', () => {
      const lat = parseFloat(@json($d->latitude));
      const lng = parseFloat(@json($d->longitude));
      const map = L.map('map', { zoomControl: true }).setView([lat, lng], 14);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);

      L.marker([lat, lng]).addTo(map).bindPopup({!! json_encode($d->nama) !!});
      setTimeout(() => map.invalidateSize(), 200);
    });
  </script>
  @endif

  {{-- Rating & Komentar JS --}}
  
  <script>
const CSRF_TOKEN = document
  .querySelector('meta[name="csrf-token"]')
  ?.getAttribute('content');

document.addEventListener('DOMContentLoaded', function () {
  const destId = {{ $d->id }};
  const reviewApi = `/api/destinasi/${destId}/reviews`;

  let selectedRating = 0;

  // ===== STAR RATING =====
  document.querySelectorAll(`#rating-widget-${destId} .star-btn`).forEach(btn => {
    btn.addEventListener('click', () => {
      selectedRating = Number(btn.dataset.value);
      document.querySelectorAll(`#rating-widget-${destId} i`).forEach(i => {
        const v = Number(i.dataset.value);
        i.className = v <= selectedRating
          ? 'bi bi-star-fill text-warning'
          : 'bi bi-star';
      });
    });
  });

  // ===== SIMPAN KOMENTAR =====
  const saveBtn = document.getElementById(`save-comment-${destId}`);
  const commentBox = document.getElementById(`comment-box-${destId}`);

  saveBtn.addEventListener('click', async () => {
    const comment = commentBox.value.trim();

    if (!comment && selectedRating === 0) {
      alert('Isi komentar atau pilih rating');
      return;
    }

    try {
      const res = await fetch(reviewApi, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN
        },
        body: JSON.stringify({
          comment: comment || null,
          rating: selectedRating || null
        })
      });

      if (!res.ok) throw new Error(await res.text());
      location.reload();

    } catch (e) {
      console.error(e);
      alert('Gagal mengirim komentar');
    }
  });
});




window.saveEditReview = async function () {
  const id = document.getElementById('editReviewId').value;
  const comment = document.getElementById('editReviewComment').value.trim();
  const rating = Number(document.getElementById('editReviewRating').value);

  try {
    const res = await fetch(`/api/destinasi/reviews/${id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF_TOKEN
      },
      body: JSON.stringify({
        comment: comment || null,
        rating: rating || null
      })
    });

    if (!res.ok) throw new Error(await res.text());

    // ✅ TUTUP MODAL
    bootstrap.Modal.getInstance(
      document.getElementById('editReviewModal')
    ).hide();

    // ✅ REFRESH KOMENTAR
    location.reload();

  } catch (e) {
    console.error(e);
    alert('Gagal mengedit komentar');
  }
};


// ===== HAPUS KOMENTAR =====
let deleteReviewId = null;

// buka modal konfirmasi
window.openDeleteConfirm = function (id) {
  deleteReviewId = id;

  const modal = new bootstrap.Modal(
    document.getElementById('confirmDeleteModal')
  );
  modal.show();
};

// klik "Ya, Hapus"
document.getElementById('confirmDeleteBtn')
  ?.addEventListener('click', async function () {

    if (!deleteReviewId) return;

    try {
      await fetch(`/api/destinasi/reviews/${deleteReviewId}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': CSRF_TOKEN
        }
      });

      bootstrap.Modal.getInstance(
        document.getElementById('confirmDeleteModal')
      ).hide();

      location.reload();

    } catch (e) {
      console.error(e);
      alert('Gagal menghapus komentar');
    }
});
</script>


@endpush
