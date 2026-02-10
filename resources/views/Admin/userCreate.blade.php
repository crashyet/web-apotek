@extends('Layout.app')

@section('content')
<section class="flex gap-8">
  @include('Layout.sidebarAdmin')
  <div class="w-full px-8 pt-16">
    <h1>Tambah User</h1>
    <form action="">
      <div class="flex gap-8">
        <div class="w-1/2">
          <label for="name">Nama</label>
          <input type="text" name="name" id="name" class="w-full border border-blue-500 rounded-lg p-2">
        </div>
        <div class="w-1/2">
          <label for="email">Email</label>
          <input type="email" name="email" id="email" class="w-full border border-blue-500 rounded-lg p-2">
        </div>
      </div>
      <div class="flex gap-8">
        <div class="w-1/2">
          <label for="role">Role</label>
          <select name="role" id="role" class="w-full border border-blue-500 rounded-lg p-2">
            <option value="admin">Admin</option>
            <option value="user">User</option>
          </select>
        </div>
        <div class="w-1/2">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" class="w-full border border-blue-500 rounded-lg p-2">
        </div>
      </div>
      <button type="submit" class="bg-blue-500 py-2 px-6 rounded-lg">Simpan</button>
    </form>
  </div>
</section>
@endsection