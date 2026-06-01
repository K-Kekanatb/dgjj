@props(['role' => null, 'title', 'description' => null])

<div class="mb-8 rounded-lg border border-zinc-200 bg-zinc-50 p-6 dark:border-zinc-700 dark:bg-zinc-900">
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">
                {{ $title }}
            </h1>

            @if($description)
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                {{ $description }}
            </p>
            @endif

            {{-- Display user's role badge --}}
            @if($role || auth()->check())
            <div class="mt-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-zinc-100 px-4 py-2 text-sm font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                    @if(auth()->user() && strtoupper(auth()->user()->role) === 'ADMIN')
                    <svg class="size-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" />
                    </svg>
                    <span>Admin User</span>
                    @elseif(auth()->user() && strtoupper(auth()->user()->role) === 'OWNER')
                    <svg class="size-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span>Property Owner</span>
                    @elseif(auth()->user() && strtoupper(auth()->user()->role) === 'STUDENT')
                    <svg class="size-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span>Student</span>
                    @endif
                </span>
            </div>
            @endif
        </div>

        {{-- Optional action slot for custom buttons --}}
        @if(isset($action))
        <div class="ml-4">
            {{ $action }}
        </div>
        @endif
    </div>
</div>