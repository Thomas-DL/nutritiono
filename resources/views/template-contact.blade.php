{{--
  Template Name: Contact Template
--}}

@extends('layouts.app')

@section('content')
    <div class="isolate bg-white px-6 py-24 sm:py-32 lg:px-8 dark:bg-gray-900">
        <div class="mx-auto max-w-2xl sm:text-center">
            <h2 class="text-4xl font-semibold tracking-tight text-balance text-gray-900 sm:text-5xl dark:text-white">
                Comment nous contacter ?</h2>
            <p class="mt-2 text-lg/8 text-gray-600 dark:text-gray-400">N'hésitez pas à nous contacter pour toute question ou
                assistance.</p>
        </div>
        <div class="mx-auto mt-20 max-w-lg space-y-16">
            <div class="flex gap-x-6">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary dark:bg-primary/50">
                    <x-heroicon-o-envelope class="size-6 text-white" />
                </div>
                <div>
                    <h3 class="text-base/7 font-semibold text-gray-900 dark:text-white">Email</h3>
                    <p class="mt-2 text-base/7 text-gray-600 dark:text-gray-400">Ut cursus est ut amet. Lobortis eget
                        egestas leo vitae eget porttitor risus blandit. Nunc a in lorem vel iaculis porttitor.</p>
                    <p class="mt-4 text-sm/6 font-semibold">
                        <a href="mailto:{!! antispambot($contactEmail()) !!}" class="text-primary dark:text-primary/40">Contactez-nous
                            <span aria-hidden="true">&rarr;</span></a>
                    </p>
                </div>
            </div>
            <div class="flex gap-x-6">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary dark:bg-primary/50">
                    <x-heroicon-o-bug-ant class="size-6 text-white" />
                </div>
                <div>
                    <h3 class="text-base/7 font-semibold text-gray-900 dark:text-white">Signaler un problème</h3>
                    <p class="mt-2 text-base/7 text-gray-600 dark:text-gray-400">Expedita qui non ut quia ipsum
                        voluptatum ipsam pariatur. Culpa vitae ipsum minus eius vero quo quibusdam.</p>
                    <p class="mt-4 text-sm/6 font-semibold">
                        <a href="mailto:{!! antispambot($contactEmail()) !!}" class="text-primary dark:text-primary/40">Signaler un
                            problème <span aria-hidden="true">&rarr;</span></a>
                    </p>
                </div>
            </div>
            {{-- Bloc affiché seulement si l'URL Discord est renseignée (Nutritiono > Réseaux sociaux) --}}
            @if ($discord = $discordUrl())
                <div class="flex gap-x-6">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary dark:bg-primary/50">
                        <x-fab-discord class="size-6 text-white" />
                    </div>
                    <div>
                        <h3 class="text-base/7 font-semibold text-gray-900 dark:text-white">Communauté</h3>
                        <p class="mt-2 text-base/7 text-gray-600 dark:text-gray-400">Sint aut modi porro consequatur
                            architecto commodi qui consequatur. Dignissimos adipisci minima.</p>
                        <p class="mt-4 text-sm/6 font-semibold">
                            <a href="{{ esc_url($discord) }}" target="_blank" rel="noopener noreferrer"
                                class="text-primary dark:text-primary/40">Rejoindre
                                notre Discord <span aria-hidden="true">&rarr;</span></a>
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
