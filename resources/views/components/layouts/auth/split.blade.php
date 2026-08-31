<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white antialiased dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900">
    <div
        class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">
        <div
            class="relative hidden h-full flex-col overflow-hidden p-10 text-white lg:flex dark:border-e dark:border-neutral-800">
            <img src="{{ asset('assets/images/bg/bg1.jpg') }}" alt=""
                class="absolute inset-0 h-full w-full object-cover grayscale" />
            <div class="absolute inset-0 bg-linear-to-b from-neutral-950/95 via-neutral-950/75 to-neutral-950/95">
            </div>
            {{-- <img src="{{ asset('assets/images/bg/bg2.jpg') }}" alt=""
                class="absolute -top-16 -end-24 h-72 w-72 rotate-6 opacity-[0.08]" /> --}}

            <a href="{{ route('home') }}" class="relative z-20 flex items-center" wire:navigate>
                <img src="{{ asset('assets/images/logo/logo-white.png') }}" alt="Albert & Wand Logo"
                    class="h-16 w-auto">
            </a>

            @php
                [$message, $author] = str(Illuminate\Foundation\Inspiring::quotes()->random())->explode('-');
            @endphp

            <div class="relative z-20 mt-auto">
                <blockquote class="space-y-4 border-s-4 border-amber-400 ps-5">
                    <p class="text-2xl leading-snug font-medium text-white">&ldquo;{{ trim($message) }}&rdquo;</p>
                    <footer>
                        <p class="text-sm font-semibold tracking-wide text-amber-300 uppercase">
                            {{ trim($author) }}</p>
                    </footer>
                </blockquote>
            </div>
        </div>
        <div class="w-full lg:p-8">
            <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[350px]">
                <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-2 font-medium lg:hidden"
                    wire:navigate>
                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Albert & Wand Logo" class="h-14 w-auto">
                </a>
                {{ $slot }}
            </div>
        </div>
    </div>
    @fluxScripts
</body>

</html>
