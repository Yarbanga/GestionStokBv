<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AgriStock') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen lg:flex">
            <!-- Branding panel -->
            <div class="relative hidden lg:flex lg:w-[44%] flex-col justify-between overflow-hidden bg-emerald-800 px-12 py-12 text-emerald-50">
                <!-- Decorative background -->
                <div class="pointer-events-none absolute inset-0">
                    <div class="absolute -left-24 -top-24 h-96 w-96 rounded-full bg-emerald-600/40 blur-3xl"></div>
                    <div class="absolute -bottom-32 -right-16 h-[28rem] w-[28rem] rounded-full bg-emerald-700/50 blur-3xl"></div>
                    <svg class="absolute inset-0 h-full w-full opacity-[0.07]" viewBox="0 0 200 200" preserveAspectRatio="xMidYMid slice">
                        <defs>
                            <pattern id="grid" width="14" height="14" patternUnits="userSpaceOnUse">
                                <path d="M 14 0 L 0 0 0 14" fill="none" stroke="white" stroke-width="0.5"/>
                            </pattern>
                        </defs>
                        <rect width="200" height="200" fill="url(#grid)" />
                    </svg>
                </div>

                <div class="relative flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20">
                        <svg class="h-6 w-6 text-emerald-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 3.75c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold tracking-tight">AgriStock</span>
                </div>

                <div class="relative max-w-sm">
                    <h1 class="text-3xl font-bold leading-tight tracking-tight">
                        La gestion de votre commerce d'aliments pour bétail, simplifiée.
                    </h1>
                    <p class="mt-4 text-emerald-100/80">
                        Stock en temps réel, ventes au sac ou au kilogramme, crédits clients et rapports — tout au même endroit.
                    </p>

                    <ul class="mt-10 space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 flex-none items-center justify-center rounded-full bg-emerald-500/20 text-emerald-200">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            </span>
                            <span class="text-sm text-emerald-100/90">Stock suivi au kilogramme, affiché en sacs</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 flex-none items-center justify-center rounded-full bg-emerald-500/20 text-emerald-200">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            </span>
                            <span class="text-sm text-emerald-100/90">Ventes, crédits clients et paiements suivis</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 flex-none items-center justify-center rounded-full bg-emerald-500/20 text-emerald-200">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            </span>
                            <span class="text-sm text-emerald-100/90">Marges, bénéfices et rapports en un clic</span>
                        </li>
                    </ul>
                </div>

                <p class="relative text-xs text-emerald-200/60">&copy; {{ now()->year }} AgriStock. Tous droits réservés.</p>
            </div>

            <!-- Form panel -->
            <div class="flex flex-1 flex-col justify-center bg-gray-50 px-6 py-12 sm:px-10 lg:px-16">
                <div class="mx-auto w-full max-w-sm">
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 3.75c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                            </svg>
                        </div>
                        <span class="text-lg font-bold tracking-tight text-gray-900">AgriStock</span>
                    </div>

                    <div class="rounded-2xl bg-white p-8 shadow-xl shadow-gray-200/60 ring-1 ring-gray-900/5">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
