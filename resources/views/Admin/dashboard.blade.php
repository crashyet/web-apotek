@extends('Layout.app')

@section('content')
  <section class="flex gap-8">
    @include('Layout.sidebarAdmin')

    <div class="w-full">
      <div class="flex justify-between gap-8">
        <div class="w-full border border-blue-500 rounded-xl py-8 px-4">
          <div class="">
            <h1>Total Jenis Obat</h1>
            <p>{{ $data['total_jenis'] }}</p>
          </div>
        </div>
        <div class="w-full border border-blue-500 rounded-xl py-8 px-4">
          <div class="">
            <h1>Total Stok</h1>
            <p>{{ $data['total_obat'] }}</p>
          </div>
        </div>
        <div class="w-full border border-blue-500 rounded-xl py-8 px-4">
          <div class="">
            <h1>Total Transaksi</h1>
            <p>{{ $data['total_transaksi'] }}</p>
          </div>
        </div>
        <div class="w-full border border-blue-500 rounded-xl py-8 px-4">
          <div class="">
            <h1>Total Omset</h1>
            <p>Rp. {{ number_format($data['total_omset']) }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection 