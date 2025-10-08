@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Available Rooms</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($rooms as $room)
            <div class="p-4 border rounded-lg shadow">
                <h2 class="text-xl font-semibold">{{ $room['name'] }}</h2>
                <p class="text-gray-600">Rp {{ number_format($room['price'], 0, ',', '.') }}/night</p>
                <button class="mt-3 px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700">
                    Book hasd                </button>
            </div>
        @endforeach
    </div>
</div>
@endsection
