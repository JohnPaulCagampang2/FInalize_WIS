{{-- resources/views/health-worker/vaccinations/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Vaccination Record')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('health-worker.vaccinations.index') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">✏️ Edit Vaccination Record</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ Auth::user()->full_name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Time Limit Warning -->
        @php
            $hoursLeft = 24 - $vaccination->created_at->diffInHours(now());
        @endphp
        @if($hoursLeft <= 6)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded">
                <div class="flex">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <p class="ml-3 text-sm text-yellow-700">
                        <strong>Edit time limit:</strong> You can only edit this record for {{ $hoursLeft }} more hour(s).
                    </p>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-8">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded">
                    <ul class="text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Dog Info (Read-only) -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-blue-900 mb-2">Dog Information (Cannot be changed)</h3>
                <div class="grid grid-cols-2 gap-2 text-sm text-blue-800">
                    <p><strong>Dog:</strong> {{ $vaccination->dog->dog_name }}</p>
                    <p><strong>Breed:</strong> {{ $vaccination->dog->breed }}</p>
                    <p><strong>Owner:</strong> {{ $vaccination->dog->owner->full_name ?? $vaccination->dog->owner_name }}</p>
                    <p><strong>Recorded:</strong> {{ $vaccination->created_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('health-worker.vaccinations.update', $vaccination) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Vaccine Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Vaccine Type <span class="text-red-500">*</span>
                        </label>
                        <select name="vaccine_type_id" id="vaccine_type_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            @foreach($vaccineTypes as $type)
                                <option value="{{ $type->id }}" 
                                        {{ old('vaccine_type_id', $vaccination->vaccine_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} (Booster: {{ $type->recommended_interval_months }} months)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Vaccine Batch -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Vaccine Batch <span class="text-red-500">*</span>
                        </label>
                        <select name="vaccine_batch_id" id="vaccine_batch_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}" 
                                        {{ old('vaccine_batch_id', $vaccination->vaccine_batch_id) == $batch->id ? 'selected' : '' }}>
                                    {{ $batch->batch_number }} (Stock: {{ $batch->quantity_remaining }}, Expires: {{ $batch->expiry_date->format('M d, Y') }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Available batches for this vaccine type</p>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vaccination Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="vaccination_date" 
                                   value="{{ old('vaccination_date', $vaccination->vaccination_date->format('Y-m-d')) }}" 
                                   max="{{ date('Y-m-d') }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Next Due Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="next_due_date" 
                                   value="{{ old('next_due_date', $vaccination->next_due_date->format('Y-m-d')) }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Notes (Optional)
                        </label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                  placeholder="Any corrections or additional notes...">{{ old('notes', $vaccination->notes) }}</textarea>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                    <div>
                        <a href="{{ route('health-worker.vaccinations.index') }}" 
                           class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 inline-block">
                            Cancel
                        </a>
                    </div>
                    <div class="flex space-x-4">
                        <button type="button" onclick="if(confirm('Delete this vaccination record? This cannot be undone.')) document.getElementById('delete-form').submit();"
                                class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold">
                            🗑️ Delete Record
                        </button>
                        <button type="submit" 
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                            💾 Save Changes
                        </button>
                    </div>
                </div>
            </form>

            <!-- Hidden Delete Form -->
            <form id="delete-form" method="POST" action="{{ route('health-worker.vaccinations.destroy', $vaccination) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dynamic batch loading when vaccine type changes
    const vaccineTypeSelect = document.getElementById('vaccine_type_id');
    const batchSelect = document.getElementById('vaccine_batch_id');
    
    vaccineTypeSelect.addEventListener('change', function() {
        const vaccineTypeId = this.value;
        batchSelect.innerHTML = '<option value="">Loading batches...</option>';
        
        if (vaccineTypeId) {
            fetch(`/health-worker/api/batches/${vaccineTypeId}`)
                .then(response => response.json())
                .then(batches => {
                    if (batches.length === 0) {
                        batchSelect.innerHTML = '<option value="">No available batches</option>';
                    } else {
                        batchSelect.innerHTML = '<option value="">-- Select batch --</option>';
                        batches.forEach(batch => {
                            const option = document.createElement('option');
                            option.value = batch.id;
                            option.textContent = `${batch.batch_number} (Stock: ${batch.quantity_remaining}, Expires: ${batch.expiry_date})`;
                            batchSelect.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    batchSelect.innerHTML = '<option value="">Error loading batches</option>';
                });
        }
    });
});
</script>
@endsection