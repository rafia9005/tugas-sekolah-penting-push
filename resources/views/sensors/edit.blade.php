@extends('layouts.app')

@section('title', 'Edit Sensor')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Sensor Data</h1>
            <p class="text-gray-600 mt-1">Update sensor reading information</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <form action="{{ route('sensors.update', $sensor) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Temperature Field -->
                <div class="mb-5">
                    <label for="suhu" class="block text-sm font-medium text-gray-700 mb-1">
                        Temperature (°C) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        id="suhu"
                        name="suhu"
                        min="0"
                        max="100"
                        value="{{ old('suhu', $sensor->suhu) }}"
                        required
                        placeholder="e.g. 25.5"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('suhu') border-red-300 @enderror"
                    >
                    @error('suhu')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Range: 0 - 100°C</p>
                </div>

                <!-- Humidity Field -->
                <div class="mb-5">
                    <label for="kelembapan" class="block text-sm font-medium text-gray-700 mb-1">
                        Humidity (%) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        id="kelembapan"
                        name="kelembapan"
                        min="0"
                        max="100"
                        value="{{ old('kelembapan', $sensor->kelembapan) }}"
                        required
                        placeholder="e.g. 65.5"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('kelembapan') border-red-300 @enderror"
                    >
                    @error('kelembapan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Range: 0 - 100%</p>
                </div>

                <!-- Info -->
                <div class="mb-5 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-blue-800">
                            <p class="font-medium">Sensor ID: #{{ $sensor->id }}</p>
                            <p class="text-blue-600 mt-1">Created: {{ $sensor->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('sensors.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Update Sensor
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
