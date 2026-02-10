@extends('Layout.app')

@section('content')

<section class="flex gap-8">
  @include('Layout.sidebarAdmin')

  <div class="w-full px-8 pt-16">
    <div class="flex justify-between mb-8">
      <h1 class="text-2xl font-bold">Kelola User</h1>
      <a href="{{ route('admin.kelola-user.create') }}" class="bg-blue-500 py-2 px-6 rounded-lg">Tambah User</a>
    </div>
    <table class="w-full border border-blue-500">
      <thead>
        <tr>
          <th class="p-2 border border-blue-500">No</th>
          <th class="p-2 border border-blue-500">Nama</th>
          <th class="p-2 border border-blue-500">Email</th>
          <th class="p-2 border border-blue-500">Role</th>
          <th class="p-2 border border-blue-500">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($data['user'] as $user)
          <tr>
            <td class="p-2 border border-blue-500">{{ $loop->iteration }}</td>
            <td class="p-2 border border-blue-500">{{ $user->name }}</td>
            <td class="p-2 border border-blue-500">{{ $user->email }}</td>
            <td class="p-2 border border-blue-500">{{ $user->role }}</td>
            <td class="p-2 border border-blue-500">
              <a href="{{ route('admin.kelola-user.edit', $user->id) }}" class="bg-green-500 py-2 px-6 rounded-lg">Edit</a>
              <a href="{{ route('admin.kelola-user.delete', $user->id) }}" class="bg-red-500 py-2 px-6 rounded-lg">Hapus</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

@endsection