<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">My Live Trainings</h1>
            <p class="text-neutral-500 dark:text-neutral-400">Your registered live training sessions</p>
        </div>
        <a href="{{ route('courses.index') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-[#ffbb10] px-4 py-2 text-sm font-medium text-[#525155] transition hover:bg-[#ffbb10]/90">
            Browse Live Trainings
        </a>
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($this->registrations as $registration)
            @php($training = $registration->liveTraining)
            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-start justify-between gap-2">
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                        {{ \Illuminate\Support\Str::headline($training->status) }}
                    </span>
                    <span class="rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700 dark:bg-neutral-700 dark:text-neutral-300">
                        {{ \Illuminate\Support\Str::headline($registration->attendance_status) }}
                    </span>
                </div>

                <h4 class="mt-3 text-lg font-semibold text-neutral-900 dark:text-white">{{ $training->title }}</h4>
                <p class="mt-2 text-sm text-neutral-500">{{ $training->start_time?->format('M d, Y g:i A') }}</p>

                <div class="mt-5 flex items-center justify-between gap-2">
                    <a href="{{ route('live-trainings.show', $training->id) }}"
                        class="text-sm font-medium text-neutral-600 hover:underline dark:text-neutral-300">
                        View details
                    </a>

                    @if ($this->canJoin($registration))
                        <a href="{{ $training->meeting_link }}" target="_blank" rel="noopener"
                            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 transition">
                            Join Now
                        </a>
                    @else
                        <span class="rounded-lg bg-neutral-100 px-4 py-2 text-sm font-medium text-neutral-500 dark:bg-neutral-700 dark:text-neutral-400">
                            Not yet open
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center rounded-xl border border-neutral-200 bg-white py-16 dark:border-neutral-700 dark:bg-neutral-800">
                <h4 class="text-lg font-medium text-neutral-900 dark:text-white">No live trainings yet</h4>
                <p class="mt-1 text-neutral-500">Register for a session to see it here</p>
                <a href="{{ route('courses.index') }}"
                    class="mt-4 rounded-lg bg-[#ffbb10] px-6 py-2.5 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                    Browse Live Trainings
                </a>
            </div>
        @endforelse
    </div>

    @if ($this->registrations->hasPages())
        <div class="mt-4">
            {{ $this->registrations->links() }}
        </div>
    @endif
</div>
