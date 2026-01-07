@extends('layouts.app')

@section('title', 'Sensor Details')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Sensor Details</h1>
            <p class="text-gray-600 mt-1">View sensor reading information</p>
        </div>

        <!-- Details Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- ID -->
                <div class="border-b border-gray-200 pb-4">
                    <div class="text-sm text-gray-600 mb-1">Sensor ID</div>
                    <div class="text-lg font-bold text-gray-900">#{{ $sensor->id }}</div>
                </div>

                <!-- Created Date -->
                <div class="border-b border-gray-200 pb-4">
                    <div class="text-sm text-gray-600 mb-1">Created Date</div>
                    <div class="text-lg font-medium text-gray-900">{{ $sensor->created_at->format('d M Y, H:i') }}</div>
                </div>

                <!-- Temperature -->
                <div class="border-b border-gray-200 pb-4">
                    <div class="text-sm text-gray-600 mb-1">Temperature</div>
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full mr-2 {{ $sensor->suhu > 30 ? 'bg-red-500' : 'bg-green-500' }}"></span>
                        <span class="text-2xl font-bold text-gray-900">{{ $sensor->suhu }}°C</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        @if($sensor->suhu > 30)
                            High temperature
                        @else
                            Normal temperature
                        @endif
                    </p>
                </div>

                <!-- Humidity -->
                <div class="border-b border-gray-200 pb-4">
                    <div class="text-sm text-gray-600 mb-1">Humidity</div>
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full mr-2 {{ $sensor->kelembapan > 70 ? 'bg-blue-500' : 'bg-yellow-500' }}"></span>
                        <span class="text-2xl font-bold text-gray-900">{{ $sensor->kelembapan }}%</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        @if($sensor->kelembapan > 70)
                            High humidity
                        @else
                            Normal humidity
                        @endif
                    </p>
                </div>

                <!-- Last Updated -->
                <div class="pb-4">
                    <div class="text-sm text-gray-600 mb-1">Last Updated</div>
                    <div class="text-lg font-medium text-gray-900">{{ $sensor->updated_at->format('d M Y, H:i') }}</div>
                </div>

                <!-- Status -->
                <div class="pb-4">
                    <div class="text-sm text-gray-600 mb-1">Status</div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        Active
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between">
            <a href="{{ route('sensors.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to List
            </a>

            <div class="flex space-x-3">
                <a href="{{ route('sensors.edit', $sensor) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>

                <form action="{{ route('sensors.destroy', $sensor) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this sensor data?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
