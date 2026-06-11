<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">My Certificates</h1>
            <p class="text-neutral-500 dark:text-neutral-400">Your achievements and credentials</p>
        </div>
    </div>

    <!-- Certificates Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($this->certificates as $certificate)
            <div
                class="rounded-xl border border-neutral-200 bg-white overflow-hidden dark:border-neutral-700 dark:bg-neutral-800">
                <div class="bg-gradient-to-br from-[#ffbb10] to-[#ffdd00] p-6 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-14 w-14 text-white" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <h4 class="mt-3 font-semibold text-white">{{ $certificate->certificate_type }}</h4>
                    <p class="mt-1 text-sm text-white/80 truncate px-2">{{ $certificate->course->title }}</p>
                </div>
                <div class="p-5">
                    <div class="mb-4">
                        <p class="text-xs text-neutral-500 mb-1">Certificate ID</p>
                        <p class="font-mono text-sm font-medium text-neutral-900 dark:text-white break-all">
                            {{ $certificate->certificate_code }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-xs text-neutral-500 mb-1">Issued Date</p>
                        <p class="text-sm text-neutral-700 dark:text-neutral-300">
                            {{ $certificate->issued_at->format('F d, Y') }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="viewCertificate({{ $certificate->id }})"
                            class="flex-1 rounded-lg border border-neutral-200 py-2 text-sm font-medium hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800 transition">
                            View
                        </button>
                        <button wire:click="downloadCertificate({{ $certificate->id }})"
                            class="flex-1 rounded-lg bg-[#ffbb10] py-2 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                            Download
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div
                class="col-span-full flex flex-col items-center justify-center rounded-xl border border-neutral-200 bg-white py-16 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="rounded-full bg-neutral-100 p-4 dark:bg-neutral-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-neutral-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <h4 class="mt-4 text-lg font-medium text-neutral-900 dark:text-white">No certificates yet</h4>
                <p class="mt-1 text-neutral-500">Complete courses to earn certificates</p>
                <a href="{{ route('courses.index') }}"
                    class="mt-4 rounded-lg bg-[#ffbb10] px-6 py-2.5 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                    Browse Courses
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($this->certificates->hasPages())
        <div class="mt-4">
            {{ $this->certificates->links() }}
        </div>
    @endif

    <!-- Certificate Modal -->
    @if ($showCertificateModal && $selectedCertificate)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
            <div class="relative w-full max-w-3xl">
                <button wire:click="closeCertificateModal"
                    class="absolute -top-12 right-0 rounded-full bg-white/10 p-2 text-white hover:bg-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="rounded-lg bg-gradient-to-br from-[#fff9e6] via-white to-[#fff9e6] p-8 text-center"
                    style="border: 16px solid #ffbb10;">
                    <div class="border-2 border-[#525155] p-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-[#ffbb10]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        <p class="mt-4 text-xs font-bold uppercase tracking-widest text-[#525155]">
                            {{ $selectedCertificate->certificate_type }}</p>
                        <h3 class="mt-3 text-2xl font-bold text-[#525155]">{{ $selectedCertificate->user->name }}
                        </h3>
                        <p class="mt-1 text-[#525155]">has successfully completed</p>
                        <h4 class="mt-3 text-xl font-bold text-[#ffbb10]">
                            {{ $selectedCertificate->course->title }}</h4>
                        <div class="mt-5">
                            <p class="text-sm text-[#525155]">Issued on
                                {{ $selectedCertificate->issued_at->format('F d, Y') }}</p>
                            <p class="text-xs text-[#525155]/70 mt-1">Certificate ID:
                                {{ $selectedCertificate->certificate_code }}</p>
                        </div>
                        <div class="mt-8 flex items-center justify-between border-t border-[#525155]/20 pt-5">
                            <div class="text-left">
                                <div class="border-b-2 border-[#525155] pb-1">
                                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo"
                                        class="h-10">
                                </div>
                                <p class="mt-1 text-xs text-neutral-500">Albert and Wand Consultancy</p>
                            </div>
                            <div class="text-right">
                                <div class="inline-block min-w-[120px] border-b-2 border-[#525155]"></div>
                                <p class="mt-1 text-xs text-neutral-500">Authorized Signature</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <button wire:click="downloadCertificate({{ $selectedCertificate->id }})"
                        class="rounded-lg bg-[#ffbb10] px-6 py-2.5 font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                        Download Certificate
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
