<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Penjualan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi Kesalahan!</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('penjualan.update', $penjualan->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="kode_barang" class="form-label">Pilih Barang *</label>
                            <select class="form-control @error('kode_barang') is-invalid @enderror" 
                                    id="kode_barang" name="kode_barang" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->kode_barang }}" 
                                            data-harga="{{ $barang->harga_barang }}"
                                            data-stok="{{ $barang->stok_barang }}"
                                            {{ old('kode_barang', $penjualan->kode_barang) == $barang->kode_barang ? 'selected' : '' }}>
                                        {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok_barang }})
                                    </option>
                                @endforeach
                            </select>
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted" id="stok-info"></small>
                        </div>

                        <div class="mb-3">
                            <label for="pelanggan_id" class="form-label">Pilih Pelanggan *</label>
                            <select class="form-control @error('pelanggan_id') is-invalid @enderror" 
                                    id="pelanggan_id" name="pelanggan_id" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->id }}" 
                                            {{ old('pelanggan_id', $penjualan->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>
                                        {{ $pelanggan->nama }} - {{ $pelanggan->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pelanggan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_jual" class="form-label">Jumlah Jual *</label>
                            <input type="number" class="form-control @error('jumlah_jual') is-invalid @enderror" 
                                   id="jumlah_jual" name="jumlah_jual" 
                                   value="{{ old('jumlah_jual', $penjualan->jumlah_jual) }}" min="1" required>
                            @error('jumlah_jual')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total Harga</label>
                            <input type="text" class="form-control" id="total_harga_preview" value="Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}" readonly>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kodeBarangSelect = document.getElementById('kode_barang');
            const jumlahJualInput = document.getElementById('jumlah_jual');
            const totalHargaPreview = document.getElementById('total_harga_preview');
            const stokInfo = document.getElementById('stok-info');

            function updatePreview() {
                const selectedOption = kodeBarangSelect.options[kodeBarangSelect.selectedIndex];
                const harga = selectedOption ? selectedOption.getAttribute('data-harga') : 0;
                const stok = selectedOption ? selectedOption.getAttribute('data-stok') : 0;
                const jumlah = parseInt(jumlahJualInput.value) || 0;

                // Update stok info
                if (selectedOption && stok) {
                    stokInfo.textContent = `Stok tersedia: ${stok}`;
                } else {
                    stokInfo.textContent = '';
                }

                // Update total harga
                if (harga && jumlah) {
                    const total = harga * jumlah;
                    totalHargaPreview.value = 'Rp ' + total.toLocaleString('id-ID');
                } else {
                    totalHargaPreview.value = '';
                }
            }

            kodeBarangSelect.addEventListener('change', updatePreview);
            jumlahJualInput.addEventListener('input', updatePreview);

            // Initial update
            updatePreview();
        });
    </script>
</x-app-layout>
