@extends('layouts.app')
@section('title', 'Request Booking')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .req-manage-content {
            min-width: 0;
            margin-left: 230px;
        }

        .req-table-box {
            background-color: #DCE3F7;
            border-radius: 20px;
            padding: 24px 28px;
            color: var(--main-blue);
        }

        .req-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            color: var(--main-blue);
        }

        .req-table thead th {
            font-weight: 700;
            padding: 12px 10px;
            border-bottom: 1.5px solid rgba(57, 77, 150, 0.35);
            text-align: center;
            white-space: nowrap;
        }

        .req-table tbody td {
            padding: 16px 10px;
            border-bottom: 1px solid rgba(57, 77, 150, 0.25);
            vertical-align: middle;
            text-align: center;
        }

        .req-table tbody td.text-start-cell {
            text-align: left;
        }

        .btn-req-pill {
            background-color: var(--main-pink);
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            padding: 5px 16px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-req-pill:hover {
            background-color: var(--main-dark);
            color: #FFFFFF;
        }

        /* Modal Tolak Request (Sesuai Figma /request-2) */
        .modal-tolak-content {
            border-radius: 22px;
            border: none;
            padding: 28px 32px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        }

        .modal-tolak-title {
            color: var(--main-blue);
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .modal-tolak-label {
            color: var(--main-blue);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .modal-tolak-textarea {
            background-color: #E5E7EB;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 13px;
            color: #1F2937;
            resize: none;
        }

        .modal-tolak-textarea:focus {
            background-color: #E5E7EB;
            box-shadow: 0 0 0 2px var(--main-blue);
        }

        .btn-kirim-tolak {
            background-color: #FFFFFF;
            color: var(--main-blue);
            border: 1.5px solid var(--main-blue);
            border-radius: 20px;
            padding: 6px 38px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-kirim-tolak:hover {
            background-color: var(--main-blue);
            color: #FFFFFF;
        }

        @media (max-width: 991.98px) {
            .req-manage-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }
    </style>

    <div class="req-manage-content flex-grow-1 p-4">

        @if (session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h2 class="text-white fw-bold">Request</h2>

            <div class="d-flex align-items-center gap-3">
                <a href="/admin/profil" style="text-decoration:none">
                    <span class="text-white">{{ Auth::user()->nama }}</span>
                    <img src="{{ asset('img/' . Auth::user()->profile) }}"
                         width="45" height="45"
                         class="rounded-circle ms-2">
                </a>
            </div>
        </div>

        {{-- Pencarian --}}
        <form action="{{ url()->current() }}" method="GET" class="d-flex gap-2 mb-4" style="max-width: 480px;">
            <input type="text" name="search" class="form-control rounded-3"
                   placeholder="Cari invoice, nama klien, atau no. telepon..."
                   value="{{ request('search') }}">
            <button type="submit" class="btn text-white rounded-3 px-4" style="background-color: var(--main-dark);">
                <i class="bi bi-search"></i>
            </button>
        </form>

        {{-- Tabel Request --}}
        <div class="req-table-box">
            <div class="table-responsive">
                <table class="req-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Klien</th>
                            <th>Paket & Jadwal</th>
                            <th>Lokasi</th>
                            <th>DP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $req)
                            <tr>
                                <td class="fw-semibold text-decoration-underline">
                                    {{ $req->invoice }}
                                </td>
                                <td class="text-start-cell">
                                    <div class="fw-bold">{{ $req->nama }}</div>
                                    <div class="small text-decoration-underline">{{ $req->email }}</div>
                                    <div class="small text-decoration-underline">{{ $req->no_telp }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $req->package->package ?? '-' }}</div>
                                    <div class="small">
                                        {{ \Carbon\Carbon::parse($req->tanggal)->format('d/m/Y') }}
                                        • {{ \Carbon\Carbon::parse($req->waktu)->format('H:i') }} WIB
                                    </div>
                                </td>
                                <td>{{ $req->alamat ?? '-' }}</td>
                                <td class="fw-semibold text-decoration-underline">
                                    Rp{{ number_format($req->dp_nominal, 0, ',', '.') }}.-
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                                        {{-- Tombol Terima --}}
                                        <form action="{{ route('admin.request.accept', $req->id_reqbook) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-req-pill">Terima</button>
                                        </form>

                                        {{-- Tombol Tolak (Membuka Modal Alasan Penolakan) --}}
                                        <button type="button"
                                            class="btn-req-pill"
                                            data-id="{{ $req->id_reqbook }}"
                                            data-nama="{{ $req->nama }}"
                                            onclick="openTolakModal(this.dataset.id, this.dataset.nama)">
                                            Tolak
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.request.destroy', $req->id_reqbook) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus data request dari {{ $req->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-req-pill">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center">
                                    Belum ada request booking yang menunggu konfirmasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $requests->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- Modal Tolak Request (Sesuai Figma /request-2) --}}
<div class="modal fade" id="modalTolakRequest" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content modal-tolak-content">
            <div class="d-flex justify-content-between align-items-start">
                <h4 class="modal-tolak-title mb-1">Tolak Request</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <p class="small text-muted mb-3" id="tolakKlienSubtitle">Klien: -</p>

            <form id="formTolakRequest" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="alasanPenolakanInput" class="modal-tolak-label">Alasan Penolakan</label>
                    <textarea name="response" id="alasanPenolakanInput" rows="4"
                        class="form-control modal-tolak-textarea"
                        placeholder="Tuliskan alasan penolakan untuk klien..."
                        required></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn-kirim-tolak">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openTolakModal(idReqbook, namaKlien) {
    document.getElementById('tolakKlienSubtitle').textContent = `Klien: ${namaKlien} (Wajib refund 100% DP)`;
    document.getElementById('alasanPenolakanInput').value = '';
    document.getElementById('formTolakRequest').action = `/admin/request/${idReqbook}/decline`;

    const modal = new bootstrap.Modal(document.getElementById('modalTolakRequest'));
    modal.show();
}
</script>
@endsection