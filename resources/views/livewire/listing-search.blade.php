<div class="space-y-6" data-page="find">

    <div class="max-w-md">



        <label for="campus" class="block text-sm font-medium text-gray-700">Select Campus</label>

        <select 
            wire:change="$set('selectedCampus', $event.target.value)"
            id="campus" 
            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
        >
            <option value="">All Campuses</option>
        @foreach($campuses as $campus)
                <option value="{{ $campus->id }}" @selected($selectedCampus === $campus->id)>{{ $campus->name }} ({{ $campus->city }})</option>
            @endforeach
        </select>

        @if($selectedCampus)
            <p class="mt-2 text-sm text-gray-600">Found {{ $selectedCampusCount }} accommodations</p>
        @endif
    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($listings as $listing)
            <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition res-card">



                <div class="aspect-video w-full bg-gray-200 overflow-hidden relative">
                    {{-- Always reserve image space; show real photo if available, otherwise placeholder --}}
                    @if($listing->photos->isNotEmpty())
                        <img src="{{ $listing->photos->first()->url }}" alt="{{ $listing->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex items-center justify-center h-full">
                            <div class="pic-placeholder" aria-label="No accommodation photo">
                                <div class="pic-placeholder-icon">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                                <div class="pic-placeholder-text">No photo available</div>
                            </div>
                        </div>
                    @endif
                </div>


                <div class="left">
                    <div class="res-title">{{ $listing->name }}</div>
                    <div class="res-meta">
                        <span><i class="fa-solid fa-location-dot"></i> {{ $listing->address }}</span>
                        <span><i class="fa-solid fa-coins"></i> R {{ number_format($listing->price_monthly) }}/mo</span>
                        <span><i class="fa-solid fa-star"></i> {{ number_format($listing->rating ?? 4.2, 1) }}</span>
                        <span><i class="fa-solid fa-bed"></i> {{ $listing->available_rooms ?? 0 }} available</span>
                        <span><i class="fa-solid fa-route"></i> {{ $listing->distanceKm ?? 0 }} km</span>
                    </div>

                    <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
                        {!! $listing->verified ? '<span class="badge good">Verified</span>' : '<span class="badge warn">Unverified</span>' !!}
                        @if($listing->nsfas_accredited) <span class="badge">NSFAS</span> @endif
                        @if($listing->backup_power) <span class="badge">Backup power</span> @endif
                        @if(($listing->available_rooms ?? 0) > 0) <span class="badge good">Available</span> @else <span class="badge warn">Full</span> @endif
                    </div>

                    <div class="res-actions">
                        <button class="btn small ghost" type="button" data-view="{{ $listing->id }}">
                            <i class="fa-solid fa-eye"></i> Details
                        </button>
                        <button class="btn small" type="button" data-fav="{{ $listing->id }}" data-fav-state="unsaved">
                            <i class="fa-solid fa-heart"></i> Save
                        </button>
                    </div>
                </div>

            </div>

        @empty
            <p class="col-span-full text-center text-gray-500 py-10">No accommodations found for this selection.</p>
        @endforelse
    </div>
</div>