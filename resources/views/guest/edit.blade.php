@extends('master.layout')
@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-6">Edit Guest</h2>
        <form id="guestEditForm" action="{{ route('guests.update', $guest->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700">Guest ID <span class="text-red-500">*</span></label>
                    <div class="flex">
                        <input type="text" value="PXR" readonly class="w-16 border rounded-l-lg px-4 py-2 mt-2 bg-gray-100 cursor-not-allowed">
                        <input type="text" id="guest_id_suffix" class="flex-1 border rounded-r-lg px-4 py-2 mt-2" value="{{ old('guest_id', str_replace('PXR', '', $guest->guest_id)) }}">
                    </div>
                    <input type="hidden" name="guest_id" id="guest_id_hidden" value="{{ old('guest_id', $guest->guest_id) }}">
                    @error('guest_id')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $guest->name) }}" class="w-full border rounded-lg px-4 py-2 mt-2" required>
                    @error('name')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Payment Method</label>
                    <input type="text" name="payment_method" value="{{ old('payment_method', $guest->payment_method) }}" class="w-full border rounded-lg px-4 py-2 mt-2">
                    @error('payment_method')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Currency</label>
                    <input type="text" name="currency" value="{{ old('currency', $guest->currency) }}" class="w-full border rounded-lg px-4 py-2 mt-2">
                    @error('currency')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Amount</label>
                    <input type="number" name="amount" step="0.01" value="{{ old('amount', $guest->amount) }}" class="w-full border rounded-lg px-4 py-2 mt-2">
                    @error('amount')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="flex justify-end mt-6 gap-4">
                <a href="{{ route('guests.index') }}" class="bg-gray-400 hover:bg-gray-500 text-black px-6 py-2 rounded-lg shadow-md">
                    Cancel
                </a>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-black px-6 py-2 rounded-lg shadow-md">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
<script>
document.getElementById('guestEditForm').addEventListener('submit', function(e) {
    var prefix = 'PXR';
    var suffix = document.getElementById('guest_id_suffix').value.trim();
    document.getElementById('guest_id_hidden').value = prefix + suffix;
});
</script>
@endsection
