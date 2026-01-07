@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Welcome Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">
                Welcome, {{ Auth::user()->name }}!
            </h1>
            <p class="text-gray-600">
                Role: <span class="font-medium">{{ ucfirst(Auth::user()->role) }}</span>
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Account Status -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="text-sm text-gray-600 mb-1">Account Status</div>
                <div class="text-2xl font-bold text-green-600">Active</div>
            </div>

            <!-- Member Since -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="text-sm text-gray-600 mb-1">Member Since</div>
                <div class="text-xl font-bold text-gray-900">
                    {{ Auth::user()->created_at->format('M d, Y') }}
                </div>
            </div>

            <!-- Role -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="text-sm text-gray-600 mb-1">Your Role</div>
                <div class="text-xl font-bold text-gray-900">
                    {{ ucfirst(Auth::user()->role) }}
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('profile.show') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:shadow-md transition">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div>
                            <div class="font-medium text-gray-900">Profile</div>
                            <div class="text-sm text-gray-500">Edit your profile</div>
                        </div>
                    </div>
                </a>

                @if(Auth::user()->isAdmin())
                <a href="{{ route('sensors.index') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:shadow-md transition">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                        <div>
                            <div class="font-medium text-gray-900">Sensors</div>
                            <div class="text-sm text-gray-500">Manage sensors (Admin)</div>
                        </div>
                    </div>
                </a>
                @endif

                <a href="/" class="block p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:shadow-md transition">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <div>
                            <div class="font-medium text-gray-900">Home</div>
                            <div class="text-sm text-gray-500">Back to homepage</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Account Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Account Information</h2>
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Name:</span>
                    <span class="font-medium text-gray-900">{{ Auth::user()->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Email:</span>
                    <span class="font-medium text-gray-900">{{ Auth::user()->email }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Role:</span>
                    <span class="font-medium text-gray-900">{{ ucfirst(Auth::user()->role) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Joined:</span>
                    <span class="font-medium text-gray-900">{{ Auth::user()->created_at->format('F d, Y') }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-600">Last Updated:</span>
                    <span class="font-medium text-gray-900">{{ Auth::user()->updated_at->format('F d, Y') }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
