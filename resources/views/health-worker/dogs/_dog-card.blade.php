{{-- resources/views/health-worker/dogs/_dog-card.blade.php --}}
<div class="border-2 rounded-lg p-4 hover:shadow-md transition
    @if($urgency == 'overdue') border-red-300 bg-red-50
    @elseif($urgency == 'due_soon') border-yellow-300 bg-yellow-50
    @else border-gray-300 bg-gray-50 @endif">
    
    <div class="flex items-start justify-between mb-3">
        <div class="flex items-center">
            <span class="text-2xl mr-2">🐕</span>
            <div>
                <h4 class="font-bold text-gray-800">{{ $dog->dog_name }}</h4>
                <p class="text-xs text-gray-600">{{ $dog->breed }}</p>
            </div>
        </div>
        @if($urgency == 'overdue')
            <span class="px-2 py-1 bg-red-200 text-red-800 text-xs font-bold rounded-full">URGENT</span>
        @endif
    </div>

    <div class="space-y-1 text-sm text-gray-700 mb-3">
        <p><strong>Owner:</strong> {{ $dog->owner->full_name ?? $dog->owner_name }}</p>
        <p><strong>Age:</strong> 
            @php $age = $dog->age; @endphp
            {{ $age['years'] }}y {{ $age['months'] }}m
        </p>
        
        @php
            $latest = $dog->vaccinations->sortByDesc('vaccination_date')->first();
        @endphp
        
        @if($latest)
            <p><strong>Last:</strong> {{ $latest->vaccination_date->format('M d, Y') }}</p>
            <p><strong>Due:</strong> 
                <span class="font-semibold
                    @if($urgency == 'overdue') text-red-600
                    @elseif($urgency == 'due_soon') text-yellow-600
                    @endif">
                    {{ $latest->next_due_date->format('M d, Y') }}
                    @if($urgency == 'overdue')
                        ({{ abs($latest->days_until_due) }} days ago)
                    @elseif($urgency == 'due_soon')
                        (in {{ $latest->days_until_due }} days)
                    @endif
                </span>
            </p>
        @else
            <p class="text-red-600 font-medium">⚠️ No vaccination record</p>
        @endif
    </div>

    <a href="{{ route('health-worker.vaccinations.create', ['dog_id' => $dog->id]) }}" 
       class="block w-full text-center px-3 py-2 
              @if($urgency == 'overdue') bg-red-600 hover:bg-red-700
              @elseif($urgency == 'due_soon') bg-yellow-600 hover:bg-yellow-700
              @else bg-gray-600 hover:bg-gray-700 @endif
              text-white rounded-lg font-semibold text-sm transition">
        💉 Vaccinate Now
    </a>
</div>