{{-- resources/views/admin/vaccine-batches/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Add Vaccine Batch')

@section('content')
<div class="flex-1 overflow-auto bg-gray-50">
    <div class="bg-white border-b border-gray-200 px-8 py-6">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.vaccine-batches.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">📦 Add Vaccine Batch</h1>
        </div>
    </div>

    <div class="p-8">
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-md p-8">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded">
                    <ul class="text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.vaccine-batches.store') }}">
                @csrf
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vaccine Type <span class="text-red-500">*</span>
                            </label>
                            <select name="vaccine_type_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">Select vaccine type</option>
                                @foreach($vaccineTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('vaccine_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Batch Number <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="batch_number" value="{{ old('batch_number') }}" required
                                   placeholder="e.g., RABIES-2025-001"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Manufacturer <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="manufacturer" value="{{ old('manufacturer') }}" required
                                   placeholder="e.g., Zoetis Philippines"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Assign to Purok <span class="text-red-500">*</span>
                            </label>
                            <select name="purok" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">Select purok</option>
                                <option value="Purok 1" {{ old('purok') == 'Purok 1' ? 'selected' : '' }}>Purok 1</option>
                                <option value="Purok 2" {{ old('purok') == 'Purok 2' ? 'selected' : '' }}>Purok 2</option>
                                <option value="Purok 3" {{ old('purok') == 'Purok 3' ? 'selected' : '' }}>Purok 3</option>
                                <option value="Purok 4" {{ old('purok') == 'Purok 4' ? 'selected' : '' }}>Purok 4</option>
                                <option value="Purok 5" {{ old('purok') == 'Purok 5' ? 'selected' : '' }}>Purok 5</option>
                                <option value="Purok 6" {{ old('purok') == 'Purok 6' ? 'selected' : '' }}>Purok 6</option>
                                <option value="Purok 7" {{ old('purok') == 'Purok 7' ? 'selected' : '' }}>Purok 7</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Quantity Received <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="quantity_received" value="{{ old('quantity_received') }}" required min="1"
                                   placeholder="e.g., 50"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Expiry Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="expiry_date" value="{{ old('expiry_date') }}" required
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Received Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="received_date" value="{{ old('received_date', date('Y-m-d')) }}" required
                                   max="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                            <textarea name="notes" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                      placeholder="Additional information about this batch...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t">
                    <a href="{{ route('admin.vaccine-batches.index') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        Add Batch
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection