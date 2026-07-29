@extends('layouts.app')

@section('title', 'Detail Transaksi Penjualan')

@section('content')

    @include('layouts.navbar')

    <style>
        :root {
            --bg-main: #f9fafb;
            --card-bg: #ffffff;
            --card-border: #e5e7eb;
            --btn-black: #000000;
            --btn-black-hover: #1f2937;
        }

        body {
            background-color: var(--bg-main) !important;
            color: #111827 !important;
            font-family: 'Inter', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Animasi Masuk */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .anim-fade {
            animation: fadeUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Card Minimalis */
        .card-monochrome {
            background: var(--card-bg) !important;
            border: 1px solid var(--card-border);
            border-radius: 0.875rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        /* Tombol Outline & Hitam */
        .btn-outline-mono {
            background-color: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.6rem 1.25rem;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-outline-mono:hover {
            background-color: #f3f4f6;
            color: #000000;
            border-color: #9ca3af;
        }

        .btn-black {
            background-color: var(--btn-black);
            color: #ffffff;
            border: 1px solid var(--btn-black);
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.6rem 1.25rem;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-black:hover {
            background-color: var(--btn-black-hover);
            color: #ffffff;
            border-color: var(--btn-black-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Table Styling */
        .table-monochrome {
            margin-bottom: 0;
            --bs-table-bg: transparent !important;
        }

        .table-monochrome th {
            background-color: #f9fafb !important;
            color: #4b5563 !important;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #d1d5db !important;
            padding: 1rem;
        }

        .table-monochrome td {
            border-bottom: 1px solid #f3f4f6 !important;
            padding: 1rem;
            vertical-align: middle;
            font-size: 0.85rem;
            color: #111827 !important;
        }

        .table-monochrome tbody tr:hover td {
            background-color: #f3f4f6 !important;
        }
    </style>

    <div class="container py-4 anim-fade" style="max-width: 900px;">

        {{-- HEADER HALAMAN & TOMBOL AKSI --}}
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 mb-4 border-bottom border-secondary border-opacity-10">
            <div>
                <h1 class="fw-bold mb-1" style="font-size: 1.5rem; letter-spacing: -0.02em; color: #111827;">
                    Detail Transaksi
                </h1>
                <p class="text-muted mb-0 small font-monospace">Nota:
                    {{ $penjualan->no_nota ?? ($penjualan->invoice ?? 'INV-' . $penjualan->id) }}</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('penjualan.index') }}" class="btn btn-outline-mono">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button onclick="window.print()" class="btn btn-black">
                    <i class="bi bi-printer"></i> Cetak Nota
                </button>
            </div>
        </div>

        {{-- INFORMASI UTAMA TRANSAKSI --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card card-monochrome p-3 h-100">
                    <span class="text-muted small d-block mb-1">Kasir / Operator</span>
                    <span class="fw-semibold text-dark">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ $penjualan->user->name ?? ($penjualan->kasir ?? 'Admin') }}
                    </span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-monochrome p-3 h-100">
                    <span class="text-muted small d-block mb-1">Tanggal Transaksi</span>
                    <span class="fw-semibold text-dark font-monospace">
                        {{ $penjualan->created_at ? $penjualan->created_at->format('d M Y, H:i') : '-' }}
                    </span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-monochrome p-3 h-100">
                    <span class="text-muted small d-block mb-1">Metode Pembayaran</span>
                    <span class="badge rounded-pill border px-2 py-1 align-self-start mt-1"
                        style="background: #f3f4f6; border-color: #d1d5db !important; color: #374151; font-size: 0.75rem;">
                        {{ $penjualan->metode_pembayaran ?? 'CASH' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- DAFTAR PRODUK YANG DIBELI --}}
        <div class="card card-monochrome mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom border-secondary border-opacity-10">
                <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.95rem;">
                    <i class="bi bi-box-seam me-1"></i> Daftar Barang Dibeli
                </h6>
            </div>
            <div class="table-responsive">
                <table class="table table-monochrome align-middle">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Harga Satuan</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $details = $penjualan->details ?? ($penjualan->detailPenjualan ?? []);
                        @endphp

                        @forelse ($details as $index => $detail)
                            <tr>
                                <td class="text-center text-muted font-monospace">
                                    {{ $index + 1 }}
                                </td>
                                <td class="fw-semibold text-dark">
                                    {{ $detail->produk->nama ?? ($detail->nama_produk ?? 'Produk Dihapus') }}
                                </td>
                                <td class="text-center font-monospace text-muted">
                                    Rp {{ number_format($detail->harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-center font-monospace">
                                    {{ $detail->qty ?? 0 }}
                                </td>
                                <td class="text-end font-monospace fw-bold text-dark">
                                    Rp {{ number_format(($detail->harga ?? 0) * ($detail->qty ?? 0), 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Tidak ada detail produk untuk transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #f9fafb;">
                            <td colspan="4" class="text-end fw-bold text-dark py-3">Total Keseluruhan:</td>
                            <td class="text-end fw-black font-monospace text-dark py-3" style="font-size: 1.05rem;">
                                Rp
                                {{ number_format($penjualan->total_harga ?? ($penjualan->grand_total ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

@endsection
