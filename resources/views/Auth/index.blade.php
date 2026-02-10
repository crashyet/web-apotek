@extends('Layout.app')

@section('content')
  <section>
    <div class="flex min-h-screen">
      <div class="flex-1 bg-blue-500">
        <div class="flex flex-col items-center justify-center h-full">
          <img src="https://pnc.ac.id/wp-content/uploads/2020/03/Logo-PNC.png" class="w-50 h-50 object-cover" alt="">
          <div class="flex flex-col gap-2 text-center mt-4">
            <h1 class="text-2xl font-bold text-white">Selamat Datang</h1>
            <p class="text-lg text-white">Silahkan login untuk melanjutkan</p>
          </div>
        </div>
      </div>

      <div class="flex-1 flex items-center justify-center">
        <form action="/login" method="POST" class="flex flex-col gap-2 border border-gray-300 rounded-md p-4">
          @csrf
          <div class="flex flex-col gap-2">
            <label for="username" class="text-lg font-bold">Username</label>
            <input type="text" name="username" id="username" placeholder="Username" class="border border-gray-300 w-2xl rounded-md px-4 py-2">
          </div>
          <div class="flex flex-col gap-2">
            <label for="password" class="text-lg font-bold">Password</label>
            <input type="password" name="password" id="password" placeholder="Password" class="border border-gray-300 w-2xl rounded-md px-4 py-2">
          </div>
          <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md mt-4">Login</button>
        </form>
      </div>
    </div>
  </section>
@endsection