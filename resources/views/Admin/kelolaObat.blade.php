@extends('Layout.app')

@section('content')
<section class="flex gap-8">
  @include('Layout.sidebarAdmin')

  <div class="w-full px-8 pt-16">
    <div class="flex justify-between mb-8">
      <h1>Kelola Obat</h1>
      <a href="{{ route('admin.kelola-obat.create') }}" class="bg-blue-500 py-2 px-6 rounded-lg">Tambah Obat</a>
    </div>
    <table class="w-full border border-blue-500">
      <thead>
        <tr>
          <th class="p-2 border border-blue-500">No</th>
          <th class="p-2 border border-blue-500">Nama Obat</th>
          <th class="p-2 border border-blue-500">Kategori</th>
          <th class="p-2 border border-blue-500">Supplier</th>
          <th class="p-2 border border-blue-500">Stok</th>
          <th class="p-2 border border-blue-500">Harga Beli</th>
          <th class="p-2 border border-blue-500">Harga Jual</th>
          <th class="p-2 border border-blue-500">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($data['obat'] as $obat)
          <tr>
            <td class="p-2 border border-blue-500">{{ $loop->iteration }}</td>
            <td class="p-2 border border-blue-500">{{ $obat->nama_obat }}</td>
            <td class="p-2 border border-blue-500">{{ $obat->kategori }}</td>
            <td class="p-2 border border-blue-500">{{ $obat->supplier }}</td>
            <td class="p-2 border border-blue-500">{{ $obat->stok }}</td>
            <td class="p-2 border border-blue-500">{{ $obat->harga_beli }}</td>
            <td class="p-2 border border-blue-500">{{ $obat->harga_jual }}</td>
            <td class="p-2 border border-blue-500">
              <a href="{{ route('admin.kelola-obat.edit', $obat->id) }}" class="bg-green-500 py-2 px-6 rounded-lg">Edit</a>
              <a href="{{ route('admin.kelola-obat.delete', $obat->id) }}" class="bg-red-500 py-2 px-6 rounded-lg">Hapus</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>
@endsection