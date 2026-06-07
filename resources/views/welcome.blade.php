<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name') }}</title>
        <meta name="description" content="{{ config('app.name') }} — compassionate, quality healthcare for the Giwa community.">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fluxAppearance
    </head>
    <body class="min-h-screen bg-zinc-50 font-sans text-zinc-800 antialiased dark:bg-zinc-950 dark:text-zinc-200">
        {{-- Header --}}
        <header class="sticky top-0 z-30 border-b border-zinc-200 bg-zinc-50/80 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/80">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4">
                <a href="#top" class="flex items-center gap-3">
                    <span class="flex aspect-square size-10 items-center justify-center rounded-xl bg-teal-600 text-white shadow-sm">
                        <x-app-logo-icon class="size-6" />
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span class="text-sm font-semibold text-zinc-900 dark:text-white">{{ config('app.name') }}</span>
                        <span class="text-xs text-zinc-500 dark:text-zinc-400">Giwa, Kaduna State</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-zinc-600 md:flex dark:text-zinc-300">
                    <a href="#services" class="transition-colors hover:text-teal-600 dark:hover:text-teal-400">Services</a>
                    <a href="#about" class="transition-colors hover:text-teal-600 dark:hover:text-teal-400">About</a>
                    <a href="#contact" class="transition-colors hover:text-teal-600 dark:hover:text-teal-400">Contact</a>
                </nav>

                @if (Route::has('login'))
                    <div class="flex items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="inline-flex items-center rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-teal-700">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 transition-colors hover:border-zinc-400 hover:bg-white dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-900">
                                Staff Log in
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </header>

        <main id="top">
            {{-- Hero --}}
            <section class="relative overflow-hidden border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:py-28">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-teal-50 px-3 py-1 text-xs font-medium text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                            <span class="size-1.5 rounded-full bg-teal-500"></span>
                            Caring for the Giwa community
                        </span>
                        <h1 class="mt-5 text-4xl font-bold tracking-tight text-zinc-900 sm:text-5xl dark:text-white">
                            {{ config('app.name') }}
                        </h1>
                        <p class="mt-5 max-w-lg text-lg leading-relaxed text-zinc-600 dark:text-zinc-300">
                            Compassionate, quality healthcare close to home. From routine check-ups to maternity
                            and emergency care, our team is here for you and your family.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a href="#contact"
                               class="inline-flex items-center rounded-lg bg-teal-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-teal-700">
                                Book an appointment
                            </a>
                            <a href="#services"
                               class="inline-flex items-center rounded-lg border border-zinc-300 px-6 py-3 text-sm font-semibold text-zinc-700 transition-colors hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                                Our services
                            </a>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="flex aspect-square w-full items-center justify-center rounded-3xl bg-gradient-to-br from-teal-500 to-emerald-600 shadow-xl lg:aspect-auto lg:h-96">
                            <x-app-logo-icon class="size-40 text-white/90" />
                        </div>
                        <dl class="absolute -bottom-6 left-1/2 grid w-[90%] -translate-x-1/2 grid-cols-3 gap-4 rounded-2xl border border-zinc-200 bg-white p-5 shadow-lg dark:border-zinc-700 dark:bg-zinc-800">
                            <div class="text-center">
                                <dt class="text-2xl font-bold text-teal-600 dark:text-teal-400">24/7</dt>
                                <dd class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Emergency care</dd>
                            </div>
                            <div class="text-center">
                                <dt class="text-2xl font-bold text-teal-600 dark:text-teal-400">10+</dt>
                                <dd class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Services</dd>
                            </div>
                            <div class="text-center">
                                <dt class="text-2xl font-bold text-teal-600 dark:text-teal-400">Caring</dt>
                                <dd class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Local team</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </section>

            {{-- Services --}}
            <section id="services" class="mx-auto max-w-6xl px-6 py-20">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">Our services</h2>
                    <p class="mt-3 text-zinc-600 dark:text-zinc-300">
                        A broad range of medical services delivered with care and professionalism.
                    </p>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @php
                        $services = [
                            ['title' => 'General Consultation', 'desc' => 'Expert diagnosis and treatment for everyday health concerns.'],
                            ['title' => 'Maternity & Antenatal', 'desc' => 'Safe care for mothers throughout pregnancy and delivery.'],
                            ['title' => 'Pediatrics', 'desc' => 'Dedicated healthcare for infants, children and adolescents.'],
                            ['title' => 'Laboratory', 'desc' => 'Accurate, timely diagnostic tests and screening.'],
                            ['title' => 'Pharmacy', 'desc' => 'Quality medication dispensed by qualified pharmacists.'],
                            ['title' => 'Emergency Care', 'desc' => 'Round-the-clock response for urgent medical needs.'],
                        ];
                    @endphp

                    @foreach ($services as $service)
                        <div class="group rounded-2xl border border-zinc-200 bg-white p-6 transition-all hover:-translate-y-1 hover:border-teal-300 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-teal-700">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-teal-50 text-teal-600 transition-colors group-hover:bg-teal-600 group-hover:text-white dark:bg-teal-950 dark:text-teal-300">
                                <x-app-logo-icon class="size-6" />
                            </span>
                            <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ $service['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">{{ $service['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- About --}}
            <section id="about" class="border-y border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-2 lg:items-center">
                    <div>
                        <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">About our clinic</h2>
                        <p class="mt-5 leading-relaxed text-zinc-600 dark:text-zinc-300">
                            {{ config('app.name') }} is committed to providing accessible, high-quality healthcare
                            to the people of Giwa and surrounding communities. Our experienced team combines modern
                            medical practice with genuine compassion to ensure every patient feels cared for.
                        </p>
                        <p class="mt-4 leading-relaxed text-zinc-600 dark:text-zinc-300">
                            Built in memory of Halima, our mission is to treat every patient with the dignity, warmth
                            and attention they deserve — because good health is the foundation of a thriving community.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-zinc-700 dark:text-zinc-200">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-700 dark:bg-teal-900 dark:text-teal-300">✓</span>
                                Qualified, friendly medical staff
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-700 dark:bg-teal-900 dark:text-teal-300">✓</span>
                                Affordable, patient-centred care
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-700 dark:bg-teal-900 dark:text-teal-300">✓</span>
                                Clean, safe and welcoming facilities
                            </li>
                        </ul>
                    </div>
                    <div class="flex aspect-video items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg">
                        <x-app-logo-icon class="size-32 text-white/90" />
                    </div>
                </div>
            </section>

            {{-- Contact --}}
            <section id="contact" class="mx-auto max-w-6xl px-6 py-20">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">Visit us</h2>
                    <p class="mt-3 text-zinc-600 dark:text-zinc-300">
                        We're here to help. Reach out or stop by during our opening hours.
                    </p>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                        <h3 class="text-sm font-semibold text-zinc-900 dark:text-white">Address</h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                            Halima Memorial Clinic<br>Giwa, Kaduna State, Nigeria
                        </p>
                    </div>
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                        <h3 class="text-sm font-semibold text-zinc-900 dark:text-white">Phone</h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                            <a href="tel:+234000000000" class="hover:text-teal-600 dark:hover:text-teal-400">+234 000 000 0000</a>
                        </p>
                    </div>
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                        <h3 class="text-sm font-semibold text-zinc-900 dark:text-white">Email</h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                            <a href="mailto:info@halimaclinic.com" class="hover:text-teal-600 dark:hover:text-teal-400">info@halimaclinic.com</a>
                        </p>
                    </div>
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                        <h3 class="text-sm font-semibold text-zinc-900 dark:text-white">Opening hours</h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                            Mon – Sat: 8am – 8pm<br>Emergencies: 24/7
                        </p>
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="border-t border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-6 py-8 sm:flex-row">
                <div class="flex items-center gap-3">
                    <span class="flex aspect-square size-8 items-center justify-center rounded-lg bg-teal-600 text-white">
                        <x-app-logo-icon class="size-5" />
                    </span>
                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ config('app.name') }}</span>
                </div>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </p>
            </div>
        </footer>
    </body>
</html>
