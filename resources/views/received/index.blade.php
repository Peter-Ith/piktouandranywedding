@extends('master.layout')
@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-xl shadow-lg p-6 max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold mb-8">Update Guest Payment</h2>

        @if(session('success'))
        <div class="mb-6 px-6 py-4 rounded-lg bg-green-100 text-green-900 border-2 border-green-500 font-semibold">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-6 px-6 py-4 rounded-lg bg-red-50 text-red-700 border border-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form id="paymentForm" action="{{ route('received.update') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-8">
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Guest ID <span class="text-red-500">*</span></label>
                    <div class="flex">
                        <input type="text" value="PXR" readonly
                            class="w-16 border rounded-l-lg px-4 py-2 bg-gray-100 cursor-not-allowed">
                        <input type="text" id="guest_id_suffix"
                            class="flex-1 border rounded-r-lg px-4 py-2"
                            placeholder="Enter ID"
                            value="{{ old('guest_id') ? str_replace('PXR', '', old('guest_id')) : '' }}">
                    </div>
                    <input type="hidden" name="guest_id" id="guest_id_hidden" value="{{ old('guest_id', 'PXR') }}">
                    @error('guest_id')
                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Payment Method <span class="text-red-500">*</span></label>
                    <select name="payment_method"
                        class="w-full border rounded-lg px-4 py-2"
                        required>
                        <option value="" disabled {{ old('payment_method') ? '' : 'selected' }}>-- Select Payment Method --</option>
                        <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="ABA" {{ old('payment_method') == 'ABA' ? 'selected' : '' }}>ABA</option>
                        <option value="Other Method" {{ old('payment_method') == 'Other Method' ? 'selected' : '' }}>Other Method</option>
                    </select>
                    @error('payment_method')
                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Currency <span class="text-red-500">*</span></label>
                    <select name="currency"
                        class="w-full border rounded-lg px-4 py-2"
                        required>
                        <option value="" disabled {{ old('currency') ? '' : 'selected' }}>-- Select Currency --</option>
                        <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="KHR" {{ old('currency') == 'KHR' ? 'selected' : '' }}>KHR</option>
                    </select>
                    @error('currency')
                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Amount <span class="text-red-500">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0"
                        class="w-full border rounded-lg px-4 py-2"
                        value="{{ old('amount') }}"
                        required>
                    @error('amount')
                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end mt-8 gap-4">
                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-black px-6 py-2 rounded-lg shadow-md">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const prefix = 'PXR';
        const suffix = document.getElementById('guest_id_suffix').value.trim();
        document.getElementById('guest_id_hidden').value = prefix + suffix;
    });
</script>
@endsection
