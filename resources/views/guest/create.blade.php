@extends('master.layout')
@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-6">Add New Guest</h2>
        <form id="guestForm" action="{{ route('guests.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700">Guest ID <span class="text-red-500">*</span></label>
                    <div class="flex">
                        <input type="text" value="PXR" readonly class="w-16 border rounded-l-lg px-4 py-2 mt-2 bg-gray-100 cursor-not-allowed">
                        <input type="text" id="guest_id_suffix" class="flex-1 border rounded-r-lg px-4 py-2 mt-2" placeholder="Enter ID" value="{{ old('guest_id') ? str_replace('PXR', '', old('guest_id')) : '' }}">
                    </div>
                    <input type="hidden" name="guest_id" id="guest_id_hidden" value="{{ old('guest_id', 'PXR') }}">
                    @error('guest_id')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full border rounded-lg px-4 py-2 mt-2" required value="{{ old('name') }}">
                    @error('name')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Payment Method</label>
                    <input type="text" name="payment_method" class="w-full border rounded-lg px-4 py-2 mt-2" value="{{ old('payment_method') }}">
                    @error('payment_method')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Currency</label>
                    <input type="text" name="currency" class="w-full border rounded-lg px-4 py-2 mt-2" value="{{ old('currency') }}">
                    @error('currency')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700">Amount</label>
                    <input type="number" name="amount" step="0.01" class="w-full border rounded-lg px-4 py-2 mt-2" value="{{ old('amount') }}">
                    @error('amount')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="flex justify-end mt-6 gap-4">
                <a href="{{ route('guests.index') }}" class="bg-gray-400 hover:bg-gray-500 text-black px-6 py-2 rounded-lg shadow-md">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-black px-6 py-2 rounded-lg shadow-md">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>
<script>
document.getElementById('guestForm').addEventListener('submit', function(e) {
    var prefix = 'PXR';
    var suffix = document.getElementById('guest_id_suffix').value.trim();
    document.getElementById('guest_id_hidden').value = prefix + suffix;
});
</script>
@endsection