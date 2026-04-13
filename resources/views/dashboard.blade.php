<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welcome, {{ Auth::user()->name }}!</h3>
                    
                    @if(Auth::user()->is_admin)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 bg-indigo-50 rounded-lg">
                                <h4 class="font-bold text-indigo-700 mb-2">Resource Management</h4>
                                <p class="text-sm text-gray-600 mb-4">Add, edit, or remove rooms and services.</p>
                                <a href="{{ route('admin.resources.index') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700 transition">Manage Resources</a>
                            </div>
                            <div class="p-6 bg-green-50 rounded-lg">
                                <h4 class="font-bold text-green-700 mb-2">Booking Approvals</h4>
                                <p class="text-sm text-gray-600 mb-4">Review and manage pending booking requests.</p>
                                <a href="{{ route('admin.bookings.index') }}" class="inline-block bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700 transition">Review Bookings</a>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 bg-blue-50 rounded-lg">
                                <h4 class="font-bold text-blue-700 mb-2">Book a Resource</h4>
                                <p class="text-sm text-gray-600 mb-4">Browse available rooms and services to book.</p>
                                <a href="{{ route('bookings.index') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 transition">Start Booking</a>
                            </div>
                            <div class="p-6 bg-gray-50 rounded-lg">
                                <h4 class="font-bold text-gray-700 mb-2">My History</h4>
                                <p class="text-sm text-gray-600 mb-4">Check your previous and pending bookings.</p>
                                <a href="{{ route('bookings.index') }}" class="inline-block bg-gray-600 text-white px-4 py-2 rounded text-sm hover:bg-gray-700 transition">View History</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
