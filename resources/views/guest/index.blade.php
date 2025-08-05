@extends('master.layout')
@section('content')
<div class="container mx-auto px-6 py-8">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-xl p-6 mb-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-6">
            <h2 class="text-3xl font-extrabold text-white tracking-wide">📋 Guest List</h2>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-4">
                <!-- Create -->
                <a href="{{ route('guests.create') }}"
                    class="flex items-center gap-2 bg-white text-blue-600 font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-gray-100 transition transform hover:scale-105">
                    <i class="fas fa-user-plus"></i>
                    Create Guest
                </a>

                <!-- Export -->
                <a href="{{ route('guests.export') }}"
                    class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition transform hover:scale-105">
                    <i class="fas fa-file-excel"></i>
                    Export Excel
                </a>

                <!-- Import -->
                <form action="{{ route('guests.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition transform hover:scale-105">
                    @csrf
                    <label for="file-upload" class="flex items-center gap-2 cursor-pointer">
                        <i class="fas fa-file-upload"></i>
                        Import Excel
                    </label>
                    <input id="file-upload" type="file" name="file" class="hidden" required onchange="this.form.submit()">
                </form>
            </div>
        </div>
    </div>


    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Guest ID</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Payment Method</th>
                    <th class="px-6 py-4">Currency</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($guests as $index => $guest)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $loop->iteration + ($guests->currentPage() - 1) * $guests->perPage() }}</td>
                    <td class="px-6 py-4 font-medium">{{ $guest->guest_id }}</td>
                    <td class="px-6 py-4">{{ $guest->name }}</td>
                    <td class="px-6 py-4">{{ $guest->payment_method }}</td>
                    <td class="px-6 py-4">{{ $guest->currency }}</td>
                    <td class="px-6 py-4 text-green-600 font-semibold">{{ $guest->amount }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('guests.edit', $guest->id) }}"
                                class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg shadow-md transition transform hover:scale-105">
                                Edit
                            </a>
                            <form action="{{ route('guests.destroy', $guest->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this guest?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg shadow-md transition transform hover:scale-105">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        No guests found 😔
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        {{ $guests->links() }}
    </div>

</div>
@endsection