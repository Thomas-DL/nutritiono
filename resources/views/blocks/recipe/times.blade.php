{{-- Bloc « Temps de la recette » (App\Blocks\Recipe\Times) --}}
<section class="not-prose my-8 rounded-2xl bg-black/1 border border-black/10 p-6">
    <div class="flex items-baseline justify-between gap-4">
        <h2 class="flex items-center gap-2.5 font-display text-xl font-semibold text-black">
            <x-fas-mortar-pestle class="size-5 text-primary" aria-hidden="true" />
            {{ __('Préparation', 'nutritiono') }}
        </h2>
        <p class="text-sm text-black/60">
            {{ __('Total', 'nutritiono') }} <span class="font-semibold text-black">{{ $total }}</span>
        </p>
    </div>

    <dl class="mt-5 grid grid-cols-3 gap-3">
        @foreach ($steps as $step)
            <div @class([
                'flex flex-col items-center rounded-xl px-3 py-4 text-center',
                'bg-black/5' => $step['minutes'] > 0,
                'bg-black/[0.03]' => $step['minutes'] === 0,
            ])>
                <x-dynamic-component :component="$step['icon']" @class([
                    'size-5',
                    'text-primary' => $step['minutes'] > 0,
                    'text-black/25' => $step['minutes'] === 0,
                ]) aria-hidden="true" />
                <dt class="mt-2 text-xs font-medium tracking-wide text-black/50 uppercase">{{ $step['label'] }}</dt>
                <dd @class([
                    'mt-1 font-semibold tabular-nums',
                    'text-black' => $step['minutes'] > 0,
                    'text-black/30' => $step['minutes'] === 0,
                ])>{{ $step['formatted'] ?: '–' }}</dd>
            </div>
        @endforeach
    </dl>
</section>
