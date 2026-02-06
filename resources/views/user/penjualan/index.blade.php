<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Penjualan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="alert alert-primary m-0">
                    <a href="{{ route('penjualan.create') }}" class="btn btn-success"><i class="bi bi-plus me-2"></i>Tambah Data</a>
                    <a href="{{ route('penjualan.print') }}" class="btn btn-warning"><i class="bi bi-printer me-2"></i>Print</a>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($message = Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="p-6 text-gray-900">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Pelanggan</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Option</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                                $totalPendapatan = 0;
                            @endphp
                            @forelse($penjualans as $penjualan)
                                @php
                                    $totalPendapatan += $penjualan->total_harga;
                                @endphp
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $penjualan->kode_barang }}</td>
                                    <td>{{ $penjualan->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $penjualan->pelanggan->nama ?? '-' }}</td>
                                    <td>{{ $penjualan->jumlah_jual }}</td>
                                    <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ $penjualan->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        <a href="{{ route('penjualan.edit', $penjualan->id) }}" class="btn btn-primary"><i class="bi bi-pen me-2"></i>Edit</a>
                                        <form action="{{ route('penjualan.destroy', $penjualan->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data penjualan</td>
                                </tr>
                            @endforelse
                            @if($penjualans->count() > 0)
                                <tr class="table-info">
                                    <td colspan="5" class="text-end"><strong>Total Pendapatan:</strong></td>
                                    <td colspan="3"><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>