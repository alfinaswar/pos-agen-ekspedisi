@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .error-fade-in {
        animation: fadeIn 0.3s ease-in-out forwards;
    }
    .diskon-error {
        color: #d93025;
        font-size: 0.95em;
        margin-top: 3px;
        display: none;
        animation: fadeIn 0.3s;
    }
    /* Custom style for Tagihan section */
    .tagihan-jatuh-tempo {
        display: none;
    }
</style>

<!-- Content Header dengan Breadcrumb -->
<div class="content-header pb-2">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 h3 fw-bold text-dark">Edit Transaksi</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}" class="text-decoration-none">Transaksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main Form Content -->
<div class="content pb-5">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-10 col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="ti ti-receipt me-2"></i>Form Edit Transaksi
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <!-- Edit form: pakai PATCH dan isi value dari $transaksi -->
                        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" enctype="multipart/form-data" id="formTransaksi">
                            @csrf
                            @method('PATCH')

                            <div class="row">
                                <!-- Kolom Kiri -->
                                <div class="col-md-6">

                                    <!-- Tanggal -->
                                    <div class="mb-4">
                                        <label for="Tanggal" class="form-label fw-semibold">
                                            <i class="ti ti-calendar me-1 text-primary"></i> Tanggal & Waktu <span class="text-danger">*</span>
                                        </label>
                                        <input type="datetime-local"
                                               class="form-control @error('Tanggal') is-invalid @enderror"
                                               id="Tanggal"
                                               name="Tanggal"
                                               value="{{ old('Tanggal', \Carbon\Carbon::parse($transaksi->Tanggal)->format('Y-m-d\TH:i')) }}"
                                               required>
                                        @error('Tanggal')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Ekspedisi -->
                                    <div class="mb-4">
                                        <label for="Ekspedisi" class="form-label fw-semibold">
                                            <i class="ti ti-truck me-1 text-primary"></i> Ekspedisi
                                        </label>
                                        <select class="form-select @error('Ekspedisi') is-invalid @enderror"
                                                id="Ekspedisi"
                                                name="Ekspedisi">
                                            <option value="">-- Pilih Ekspedisi --</option>
                                            @foreach($ekspedisis as $exp)
                                                <option value="{{ $exp->id }}"
                                                    {{ old('Ekspedisi', $transaksi->Ekspedisi) == $exp->id ? 'selected' : '' }}>
                                                    {{ $exp->NamaEkspedisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Pilih jasa ekspedisi yang digunakan.
                                        </div>
                                        @error('Ekspedisi')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <label for="NamaPengirim" class="form-label fw-semibold">
                                            <i class="ti ti-user me-1 text-primary"></i> Nama Pengirim
                                        </label>
                                        <input type="text"
                                               class="form-control @error('NamaPengirim') is-invalid @enderror"
                                               id="NamaPengirim"
                                               name="NamaPengirim"
                                               value="{{ old('NamaPengirim', $transaksi->NamaPengirim) }}"
                                               placeholder="Contoh: Budi Santoso">
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Nama pelanggan/pengirim barang.
                                        </div>
                                        @error('NamaPengirim')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Kontak Pengirim -->
                                    {{-- <div class="mb-4">
                                        <label for="KontakPengirim" class="form-label fw-semibold">
                                            <i class="ti ti-phone me-1 text-primary"></i> Kontak Pengirim
                                        </label>
                                        <input type="text"
                                               class="form-control @error('KontakPengirim') is-invalid @enderror"
                                               id="KontakPengirim"
                                               name="KontakPengirim"
                                               value="{{ old('KontakPengirim', $transaksi->KontakPengirim) }}"
                                               placeholder="Contoh: 0812-3456-7890">
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Nomor WhatsApp/Telepon pengirim.
                                        </div>
                                        @error('KontakPengirim')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div> --}}

                                    <!-- No. Resi -->
                                    <div class="mb-4">
                                        <label for="NoResi" class="form-label fw-semibold">
                                            <i class="ti ti-barcode me-1 text-primary"></i> Nomor Resi
                                        </label>
                                        <input type="text"
                                               class="form-control @error('NoResi') is-invalid @enderror"
                                               id="NoResi"
                                               name="NoResi"
                                               value="{{ old('NoResi', $transaksi->NoResi) }}"
                                               placeholder="Masukkan nomor resi pengiriman">
                                        @error('NoResi')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Kolom Kanan -->
                                <div class="col-md-6">
                                    <!-- Metode Pembayaran -->
                                    <div class="mb-4">
                                        <label for="Metode" class="form-label fw-semibold">
                                            <i class="ti ti-wallet me-1 text-primary"></i> Metode Pembayaran <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('Metode') is-invalid @enderror"
                                                id="Metode"
                                                name="Metode"
                                                required>
                                            <option value="Tunai" {{ old('Metode', $transaksi->Metode) == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                                            <option value="COD" {{ old('Metode', $transaksi->Metode) == 'COD' ? 'selected' : '' }}>COD</option>
                                            <option value="Tagihan" {{ old('Metode', $transaksi->Metode) == 'Tagihan' ? 'selected' : '' }}>Tagihan</option>
                                            <option value="Qris" {{ old('Metode', $transaksi->Metode) == 'Qris' ? 'selected' : '' }}>Qris</option>
                                            <option value="Transfer" {{ old('Metode', $transaksi->Metode) == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                                        </select>
                                        @error('Metode')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Tanggal Jatuh Tempo (Khusus Tagihan) -->
                                    <div class="mb-4" id="TanggalJatuhTempoMetodeWrapper" style="display:none;">
                                        <label for="TanggalJatuhTempoMetode" class="form-label fw-semibold">
                                            <i class="ti ti-calendar-time me-1 text-primary"></i> Tanggal Jatuh Tempo <span class="text-danger">*</span>
                                        </label>
                                        <input type="date"
                                            class="form-control @error('TanggalJatuhTempo') is-invalid @enderror"
                                            id="TanggalJatuhTempoMetode"
                                            name="TanggalJatuhTempo"
                                            value="{{ old('TanggalJatuhTempo', $transaksi->TanggalJatuhTempo) }}">
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>
                                            Wajib diisi untuk pembayaran Tagihan.
                                        </div>
                                        @error('TanggalJatuhTempo')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Pendapatan (Format Rupiah) -->
                                    <div class="mb-4">
                                        <label for="PendapatanFormatted" class="form-label fw-semibold">
                                            <i class="ti ti-cash me-1 text-primary"></i> Pendapatan <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               class="form-control @error('Pendapatan') is-invalid @enderror"
                                               id="PendapatanFormatted"
                                               placeholder="Rp 0"
                                               autocomplete="off"
                                               value="Rp {{ old('Pendapatan', number_format($transaksi->Pendapatan,0,',','.')) }}">
                                        <input type="hidden" name="Pendapatan" id="PendapatanRaw" value="{{ old('Pendapatan', $transaksi->Pendapatan) }}">

                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Ketik angka, format Rupiah akan otomatis muncul.
                                        </div>
                                        @error('Pendapatan')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Diskon (Format Rupiah) -->
                                    <div class="mb-4">
                                        <label for="DiskonFormatted" class="form-label fw-semibold">
                                            <i class="ti ti-discount-2 me-1 text-primary"></i> Diskon
                                        </label>
                                        <input type="text"
                                               class="form-control @error('Diskon') is-invalid @enderror"
                                               id="DiskonFormatted"
                                               placeholder="Rp 0"
                                               autocomplete="off"
                                               inputmode="numeric"
                                               value="Rp {{ old('Diskon', number_format($transaksi->Diskon,0,',','.')) }}">
                                        <input type="hidden" name="Diskon" id="DiskonRaw" value="{{ old('Diskon', $transaksi->Diskon) }}">
                                        <span class="diskon-error" id="DiskonErrorMsg">
                                            <i class="ti ti-alert-circle me-1"></i>Nilai diskon tidak boleh lebih besar dari Pendapatan.
                                        </span>
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Masukkan nilai diskon jika ada.
                                        </div>
                                        @error('Diskon')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Pendapatan Bersih (Readonly) -->
                                    <div class="mb-4">
                                        <label for="PendapatanBersihFormatted" class="form-label fw-semibold">
                                            <i class="ti ti-cash-banknote me-1 text-primary"></i> Pendapatan Bersih
                                        </label>
                                        <input type="text"
                                               class="form-control"
                                               id="PendapatanBersihFormatted"
                                               placeholder="Rp 0"
                                               readonly
                                               value="Rp {{ old('PendapatanBersih', number_format($transaksi->PendapatanBersih,0,',','.')) }}">
                                        <input type="hidden" name="PendapatanBersih" id="PendapatanBersihRaw" value="{{ old('PendapatanBersih', $transaksi->PendapatanBersih) }}">
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Otomatis dihitung: Pendapatan - Diskon.
                                        </div>
                                    </div>

                                    <!-- Kode Bayar (Qris & Transfer saja) -->
                                    {{-- <div class="mb-4" id="KodeBayarWrapper" style="display: none;">
                                        <label for="KodeBayar" class="form-label fw-semibold">
                                            <i class="ti ti-receipt me-1 text-primary"></i> Kode Bayar <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               class="form-control @error('KodeBayar') is-invalid @enderror"
                                               id="KodeBayar"
                                               name="KodeBayar"
                                               value="{{ old('KodeBayar', $transaksi->KodeBayar) }}"
                                               placeholder="Contoh: 8801928374 (VA) atau QRIS">
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Wajib diisi untuk metode QRIS atau Transfer.
                                        </div>
                                        @error('KodeBayar')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div> --}}

                                    <!-- Bukti Bayar: tampil untuk semua Metode non-tunai (Qris, Transfer, Tagihan) -->
                                    <div class="mb-4" id="BuktiBayarWrapper" style="display: none;">
                                        <label for="BuktiBayar" class="form-label fw-semibold">
                                            <i class="ti ti-photo me-1 text-primary"></i> Bukti Pembayaran
                                        </label>
                                        <input type="file"
                                               class="form-control @if($errors->has('BuktiBayar') || $errors->has('BuktiBayar.*')) is-invalid @endif"
                                               id="BuktiBayar"
                                               name="BuktiBayar[]"
                                               accept="image/*,.pdf"
                                               multiple>
                                        <div class="form-text text-muted mt-1">
                                            <i class="ti ti-info-circle me-1"></i>Format: JPG, PNG, atau PDF (Maks. 2MB per file, bisa tambah lebih dari 1 file).
                                        </div>
                                        @error('BuktiBayar')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                        @error('BuktiBayar.*')
                                            <div class="invalid-feedback d-block error-fade-in">
                                                <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                        <div id="BuktiBayarPreview" class="d-flex flex-wrap gap-2 mt-2"></div>

                                        @if(count($transaksi->bukti_bayar_list) > 0)
                                            <div class="mt-3">
                                                <div class="small fw-semibold text-muted mb-2">
                                                    Bukti Pembayaran Saat Ini ({{ count($transaksi->bukti_bayar_list) }} file):
                                                </div>
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($transaksi->bukti_bayar_list as $idx => $filePath)
                                                        @php
                                                            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                            $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                        @endphp
                                                        <div class="border rounded p-2 bg-light d-flex flex-column align-items-center" style="width: 130px;">
                                                            <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="mb-2 text-decoration-none text-center">
                                                                @if($isImg)
                                                                    <img src="{{ asset('storage/' . $filePath) }}" alt="Bukti {{ $idx + 1 }}" class="rounded border" style="height: 64px; width: 100%; object-fit: cover;">
                                                                @else
                                                                    <div class="d-flex align-items-center justify-content-center border rounded bg-white text-danger" style="height: 64px; width: 110px;">
                                                                        <i class="ti ti-file-type-pdf fs-2"></i>
                                                                    </div>
                                                                @endif
                                                                <div class="small text-truncate mt-1" style="max-width: 110px;">File {{ $idx + 1 }}</div>
                                                            </a>
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input" type="checkbox" name="delete_bukti_bayar[]" value="{{ $filePath }}" id="del_bukti_{{ $idx }}">
                                                                <label class="form-check-label small text-danger" for="del_bukti_{{ $idx }}">Hapus</label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Field Baru: StatusTransaksi -->

                                </div>
                            </div>

                            <!-- Keterangan (Full Width) -->
                            <div class="mb-4">
                                <label for="Keterangan" class="form-label fw-semibold">
                                    <i class="ti ti-file-text me-1 text-primary"></i> Keterangan
                                </label>
                                <textarea class="form-control @error('Keterangan') is-invalid @enderror"
                                          id="Keterangan"
                                          name="Keterangan"
                                          rows="3"
                                          placeholder="Catatan tambahan mengenai transaksi ini...">{{ old('Keterangan') }}</textarea>
                                @error('Keterangan')
                                    <div class="invalid-feedback d-block error-fade-in">
                                        <i class="ti ti-alert-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-3 pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 d-flex align-items-center fw-semibold">
                                    <i class="ti ti-device-floppy me-2"></i>Simpan
                                </button>
                                <a href="{{ route('transaksi.index') }}" class="btn btn-light text-muted px-4 d-flex align-items-center border fw-semibold">
                                    <i class="ti ti-x me-2"></i>Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Logika Format Rupiah Otomatis & Pendapatan Bersih

        const inputFormatted = document.getElementById('PendapatanFormatted');
        const inputRaw = document.getElementById('PendapatanRaw');

        const diskonFormatted = document.getElementById('DiskonFormatted');
        const diskonRaw = document.getElementById('DiskonRaw');

        const pendapatanBersihFormatted = document.getElementById('PendapatanBersihFormatted');
        const pendapatanBersihRaw = document.getElementById('PendapatanBersihRaw');

        const diskonErrorMsg = document.getElementById('DiskonErrorMsg');
        const form = document.getElementById('formTransaksi');

        // Fungsi format Rupiah
        const formatRupiah = (number) => {
            number = parseInt(number) || 0;
            return new Intl.NumberFormat('id-ID').format(number);
        };

        // Set nilai awal jika ada old input (misal validasi gagal)
        const initialPendapatan = inputRaw.value;
        if (initialPendapatan && initialPendapatan != '0') {
            inputFormatted.value = 'Rp ' + formatRupiah(initialPendapatan);
        }

        const initialDiskon = diskonRaw.value;
        if (initialDiskon && initialDiskon != '0') {
            diskonFormatted.value = 'Rp ' + formatRupiah(initialDiskon);
        }

        // Set initial Pendapatan Bersih
        function updatePendapatanBersih() {
            let p = parseInt(inputRaw.value) || 0;
            let d = parseInt(diskonRaw.value) || 0;
            let bersih = p - d;
            if (bersih < 0) bersih = 0;
            pendapatanBersihFormatted.value = 'Rp ' + formatRupiah(bersih);
            pendapatanBersihRaw.value = bersih;
        }

        // Validate: Diskon tidak boleh > Pendapatan, show/hide message & prevent submit
        function validateDiskon(showError = true) {
            let p = parseInt(inputRaw.value) || 0;
            let d = parseInt(diskonRaw.value) || 0;
            if (d > p) {
                if (showError) {
                    diskonErrorMsg.style.display = 'inline';
                }
                return false;
            } else {
                diskonErrorMsg.style.display = 'none';
                return true;
            }
        }

        updatePendapatanBersih();
        validateDiskon();

        inputFormatted.addEventListener('input', function(e) {
            let rawValue = this.value.replace(/[^0-9]/g, '');
            inputRaw.value = rawValue;
            diskonFormatted.setAttribute('max', rawValue);

            if (rawValue === '') {
                this.value = '';
            } else {
                this.value = 'Rp ' + formatRupiah(rawValue);
            }
            if (parseInt(diskonRaw.value) > parseInt(rawValue)) {
                diskonRaw.value = rawValue;
                diskonFormatted.value = rawValue === "" ? "" : 'Rp ' + formatRupiah(rawValue);
            }
            updatePendapatanBersih();
            validateDiskon();
        });

        diskonFormatted.addEventListener('input', function(e) {
            let rawValue = this.value.replace(/[^0-9]/g, '');
            let pendapatanValue = parseInt(inputRaw.value) || 0;
            if (rawValue !== "" && parseInt(rawValue) > pendapatanValue) {
                rawValue = pendapatanValue.toString();
            }
            diskonRaw.value = rawValue;
            if (rawValue === '') {
                this.value = '';
            } else {
                this.value = 'Rp ' + formatRupiah(rawValue);
            }
            updatePendapatanBersih();
            validateDiskon();
        });

        form.addEventListener('submit', function(e){
            if (!validateDiskon(true)) {
                diskonFormatted.focus();
                e.preventDefault();
            }
        });

        // 2. Logika Show/Hide Field
        //
        // BuktiBayar muncul untuk metode non-tunai: Qris, Transfer, Tagihan
        // Kode Bayar tetap seperti sebelumnya (Qris & Transfer)

        const metodeSelect = document.getElementById('Metode');
        const kodeBayarWrapper = document.getElementById('KodeBayarWrapper');
        const buktiBayarWrapper = document.getElementById('BuktiBayarWrapper');
        // KodeBayar bisa tetap pakai variable ini meskipun field-nya masih di-comment
        const kodeBayarInput = document.getElementById('KodeBayar');
        const tanggalJatuhTempoMetodeWrapper = document.getElementById('TanggalJatuhTempoMetodeWrapper');
        const tanggalJatuhTempoMetodeInput = document.getElementById('TanggalJatuhTempoMetode');

        function metodeIsNonTunai() {
            // Non-tunai: Qris, Transfer, Tagihan
            return metodeSelect.value === 'Qris' || metodeSelect.value === 'Transfer' || metodeSelect.value === 'Tagihan';
        }

        function toggleMetodeFields() {
            // QRIS & Transfer
            if (metodeSelect.value === 'Qris' || metodeSelect.value === 'Transfer') {
                if (kodeBayarWrapper) {
                    kodeBayarWrapper.style.display = 'block';
                    if (kodeBayarInput) {
                        kodeBayarInput.setAttribute('required', 'required');
                    }
                }
            } else {
                if (kodeBayarWrapper) {
                    kodeBayarWrapper.style.display = 'none';
                    if (kodeBayarInput) {
                        kodeBayarInput.removeAttribute('required');
                        kodeBayarInput.value = '';
                    }
                }
            }

            // Tagihan
            if (metodeSelect.value === 'Tagihan') {
                tanggalJatuhTempoMetodeWrapper.style.display = 'block';
                tanggalJatuhTempoMetodeInput.setAttribute('required', 'required');
            } else {
                tanggalJatuhTempoMetodeWrapper.style.display = 'none';
                tanggalJatuhTempoMetodeInput.removeAttribute('required');
                tanggalJatuhTempoMetodeInput.value = '';
            }

            // Bukti Bayar untuk semua metode non-tunai
            if (metodeIsNonTunai()) {
                buktiBayarWrapper.style.display = 'block';
            } else {
                buktiBayarWrapper.style.display = 'none';
            }
        }

        // Jalankan saat halaman dimuat (untuk handle old input)
        toggleMetodeFields();

        // Jalankan saat user mengganti pilihan
        metodeSelect.addEventListener('change', toggleMetodeFields);

        // 3. Preview Multiple File Baru Bukti Pembayaran
        const buktiBayarInput = document.getElementById('BuktiBayar');
        const buktiBayarPreview = document.getElementById('BuktiBayarPreview');
        let activeObjectUrls = [];

        function renderBuktiBayarPreview() {
            activeObjectUrls.forEach(u => URL.revokeObjectURL(u));
            activeObjectUrls = [];
            buktiBayarPreview.innerHTML = '';
            const files = Array.from(buktiBayarInput.files || []);
            files.forEach((file, index) => {
                const card = document.createElement('div');
                card.className = 'position-relative border rounded p-2 bg-light d-flex flex-column align-items-center';
                card.style.width = '120px';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-0 d-flex align-items-center justify-content-center';
                removeBtn.style.width = '20px';
                removeBtn.style.height = '20px';
                removeBtn.title = 'Hapus file ini';
                removeBtn.innerHTML = '<i class="ti ti-x" style="font-size: 12px;"></i>';
                removeBtn.addEventListener('click', () => {
                    const dt = new DataTransfer();
                    Array.from(buktiBayarInput.files).forEach((f, i) => {
                        if (i !== index) dt.items.add(f);
                    });
                    buktiBayarInput.files = dt.files;
                    renderBuktiBayarPreview();
                });
                card.appendChild(removeBtn);

                if (file.type.startsWith('image/')) {
                    const url = URL.createObjectURL(file);
                    activeObjectUrls.push(url);
                    const link = document.createElement('a');
                    link.href = url;
                    link.target = '_blank';
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = file.name;
                    img.className = 'rounded border';
                    img.style.height = '70px';
                    img.style.width = '100px';
                    img.style.objectFit = 'cover';
                    link.appendChild(img);
                    card.appendChild(link);
                } else {
                    const iconBox = document.createElement('div');
                    iconBox.className = 'd-flex align-items-center justify-content-center border rounded bg-white text-danger';
                    iconBox.style.height = '70px';
                    iconBox.style.width = '100px';
                    iconBox.innerHTML = '<i class="ti ti-file-type-pdf fs-2"></i>';
                    card.appendChild(iconBox);
                }

                const nameEl = document.createElement('div');
                nameEl.className = 'small text-truncate mt-1 w-100 text-center';
                nameEl.title = file.name;
                nameEl.textContent = file.name;
                card.appendChild(nameEl);

                buktiBayarPreview.appendChild(card);
            });
        }

        if (buktiBayarInput && buktiBayarPreview) {
            buktiBayarInput.addEventListener('change', renderBuktiBayarPreview);
        }
    });
</script>
@endsection
