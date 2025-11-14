{{-- resources/views/health-worker/vaccinations/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Vaccination Record')

@section('content')
<div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('health-worker.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">💉 Add Vaccination Record</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ Auth::user()->full_name }} ({{ Auth::user()->purok }})</span>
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
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded">
                <div class="flex">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="ml-3 text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-8">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded">
                    <div class="flex">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">There were errors:</h3>
                            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('health-worker.vaccinations.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    <!-- Dog Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Select Dog <span class="text-red-500">*</span>
                        </label>
                        <select name="dog_id" id="dog_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">-- Choose a dog --</option>
                            @forelse($dogs as $dog)
                                <option value="{{ $dog->id }}" 
                                        data-owner="{{ $dog->owner->full_name ?? 'Unknown' }}"
                                        data-breed="{{ $dog->breed }}"
                                        {{ old('dog_id', $selectedDog->id ?? '') == $dog->id ? 'selected' : '' }}>
                                    {{ $dog->dog_name }} - {{ $dog->owner->full_name ?? 'Unknown Owner' }} ({{ $dog->breed }})
                                </option>
                            @empty
                                <option value="" disabled>No dogs found in your Purok</option>
                            @endforelse
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Only showing dogs in your assigned Purok: <strong>{{ Auth::user()->purok }}</strong></p>
                        
                        @if($dogs->isEmpty())
                            <div class="mt-3 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <p class="text-sm text-yellow-700">
                                    ⚠️ No dogs registered in {{ Auth::user()->purok }} yet. Dog owners need to register first.
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Selected Dog Info (Dynamic) -->
                    <div id="dog-info" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="font-semibold text-blue-900 mb-2">Selected Dog Information:</h4>
                        <div class="grid grid-cols-2 gap-2 text-sm text-blue-800">
                            <p><strong>Owner:</strong> <span id="info-owner">-</span></p>
                            <p><strong>Breed:</strong> <span id="info-breed">-</span></p>
                        </div>
                    </div>

                    <!-- Vaccine Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Vaccine Type <span class="text-red-500">*</span>
                        </label>
                        <select name="vaccine_type_id" id="vaccine_type_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">-- Select vaccine type --</option>
                            @foreach($vaccineTypes as $type)
                                <option value="{{ $type->id }}" {{ old('vaccine_type_id') == $type->id ? 'selected' : '' }}>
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
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">-- Select vaccine type first --</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Available batches will load after selecting vaccine type</p>
                    </div>

                    <!-- Vaccination Date -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vaccination Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="vaccination_date" id="vaccination_date"
                                   value="{{ old('vaccination_date', date('Y-m-d')) }}" 
                                   max="{{ date('Y-m-d') }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Next Due Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="next_due_date" id="next_due_date"
                                   value="{{ old('next_due_date') }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Auto-calculated based on vaccine type</p>
                        </div>
                    </div>

                    <!-- Photo Upload (Optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Photo Evidence (Optional)
                        </label>
                        <input type="file" name="photo" accept="image/*" id="photo-upload"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Upload photo of dog, owner, or vaccination card (max 2MB)</p>
                        
                        <!-- Image Preview -->
                        <div id="photo-preview" class="mt-3 hidden">
                            <img id="preview-image" class="max-w-xs rounded-lg border border-gray-300" alt="Photo preview">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Notes (Optional)
                        </label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                  placeholder="Any additional remarks or observations...">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Action Options -->
                    <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                        <h4 class="font-semibold text-gray-800">After Saving:</h4>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="generate_certificate" id="generate_certificate" value="1"
                                   class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="generate_certificate" class="ml-2 text-sm text-gray-700">
                                Generate vaccination certificate immediately
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="add_another" id="add_another" value="1"
                                   class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="add_another" class="ml-2 text-sm text-gray-700">
                                Add another vaccine for this dog (multi-vaccination)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('health-worker.dashboard') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Vaccination Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show dog info when selected
    const dogSelect = document.getElementById('dog_id');
    const dogInfo = document.getElementById('dog-info');
    
    dogSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (this.value) {
            document.getElementById('info-owner').textContent = selectedOption.dataset.owner;
            document.getElementById('info-breed').textContent = selectedOption.dataset.breed;
            dogInfo.classList.remove('hidden');
        } else {
            dogInfo.classList.add('hidden');
        }
    });

    // Dynamic batch loading based on vaccine type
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
                        batchSelect.innerHTML = '<option value="">No available batches for this vaccine</option>';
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
                    console.error('Error:', error);
                });
        } else {
            batchSelect.innerHTML = '<option value="">-- Select vaccine type first --</option>';
        }
    });

    // Auto-calculate next due date (12 months from vaccination date by default)
    const vaccinationDateInput = document.getElementById('vaccination_date');
    const nextDueDateInput = document.getElementById('next_due_date');
    
    function calculateNextDueDate() {
        const vaccinationDate = new Date(vaccinationDateInput.value);
        const nextDueDate = new Date(vaccinationDate);
        nextDueDate.setFullYear(nextDueDate.getFullYear() + 1);
        
        const formattedDate = nextDueDate.toISOString().split('T')[0];
        nextDueDateInput.value = formattedDate;
    }
    
    vaccinationDateInput.addEventListener('change', calculateNextDueDate);
    
    // Calculate on load if date is set
    if (vaccinationDateInput.value && !nextDueDateInput.value) {
        calculateNextDueDate();
    }

    // Photo preview
    const photoUpload = document.getElementById('photo-upload');
    const photoPreview = document.getElementById('photo-preview');
    const previewImage = document.getElementById('preview-image');
    
    photoUpload.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                photoPreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            photoPreview.classList.add('hidden');
        }
    });
});
</script>
@endsection