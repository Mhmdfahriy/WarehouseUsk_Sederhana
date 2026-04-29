{{-- ADMIN --}}
@if($role == 'admin')
    <a href="/supplier" class="text-white d-block mb-2">Supplier</a>
    <a href="/barang" class="text-white d-block mb-2">Data Barang</a>
    <a href="/inventory-in" class="text-white d-block mb-2">Barang Masuk</a>
    <a href="/inventory-out" class="text-white d-block mb-2">Barang Keluar</a>
    <a href="/stock-opname" class="text-white d-block mb-2">Stock Opname</a>
@endif

{{-- PETUGAS --}}
@if($role == 'petugas gudang')
    <a href="/inventory-in" class="text-white d-block mb-2">Barang Masuk</a>
    <a href="/inventory-out" class="text-white d-block mb-2">Barang Keluar</a>
    <a href="/stock-opname" class="text-white d-block mb-2">Stock Opname</a>
@endif

{{-- MANAGER --}}
@if($role == 'manager')
    <a href="/laporan/transaksi" class="text-white d-block mb-2">Laporan</a>
@endif