@extends('layouts.app')


@section('title', 'Register - La Palma Hotel')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 pt-40">
  <div class="bg-white shadow-lg rounded-2xl flex overflow-hidden max-w-4xl w-full">
    <!-- Left: Image -->
    <div class="w-1/2 hidden md:block">
      <img src="{{ asset('images/hotel-hero.jpg') }}" alt="La Palma Hotel" class="h-full w-full object-cover">
    </div>

    <!-- Right: Form -->
    <div class="w-full md:w-1/2 p-10">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">Create Account</h2>

      <form method="POST" action="{{ route('register') }}">
        @csrf
        <!-- Nama -->
        <div class="mb-4">
          <label class="block text-gray-600 text-sm mb-2">Full Name</label>
          <input type="text" name="name" required placeholder="John Doe"
            class="w-full px-4 py-3 border rounded-lg focus:ring focus:ring-yellow-400">
        </div>

        <!-- Email -->
        <div class="mb-4">
          <label class="block text-gray-600 text-sm mb-2">Email</label>
          <input type="email" name="email" required placeholder="example@gmail.com"
            class="w-full px-4 py-3 border rounded-lg focus:ring focus:ring-yellow-400">
        </div>

        <!-- Password -->
        <div class="mb-4">
          <label class="block text-gray-600 text-sm mb-2">Password</label>
          <input type="password" name="password" required placeholder="********"
            class="w-full px-4 py-3 border rounded-lg focus:ring focus:ring-yellow-400">
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
          <label class="block text-gray-600 text-sm mb-2">Confirm Password</label>
          <input type="password" name="password_confirmation" required placeholder="********"
            class="w-full px-4 py-3 border rounded-lg focus:ring focus:ring-yellow-400">
        </div>

        <!-- Tombol Register -->
        <button type="submit" 
          class="w-full bg-yellow-600 text-white py-3 rounded-lg hover:bg-yellow-700 transition">
          Sign Up
        </button>
      </form>

      <p class="mt-6 text-sm text-gray-500">
        Already have an account? 
        <a href="{{ route('login') }}" class="text-yellow-600 font-semibold hover:underline">Log In</a>
      </p>
    </div>
  </div>
</div>
@endsection
