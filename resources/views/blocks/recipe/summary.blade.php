{{-- Bloc « Résumé de la recette » (App\Blocks\Recipe\Summary) --}}
<ul role="list"
    class="not-prose my-8 grid grid-cols-1 divide-y divide-black/10 rounded-2xl border border-black/10 bg-black/1 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
    @if ($total)
        <li class="flex items-center gap-3 px-5 py-4">
            <x-fas-clock class="size-5 shrink-0 text-primary" aria-hidden="true" />
            <div>
                <p class="text-xs font-medium tracking-wide text-black/50 uppercase">
                    {{ __('Temps total', 'nutritiono') }}</p>
                <p class="font-semibold text-black">{{ $total }}</p>
            </div>
        </li>
    @endif

    <li class="flex items-center gap-3 px-5 py-4">
        <x-fas-gauge class="size-5 shrink-0 text-primary" aria-hidden="true" />
        <div>
            <p class="text-xs font-medium tracking-wide text-black/50 uppercase">{{ __('Difficulté', 'nutritiono') }}
            </p>
            <p class="flex items-center gap-2 font-semibold text-black">
                {{ $difficulty['label'] }}
                <span class="flex items-end gap-0.5" aria-hidden="true">
                    @for ($i = 1; $i <= $difficulty['max']; $i++)
                        <span @class([
                            'w-1 rounded-full',
                            'bg-primary' => $i <= $difficulty['level'],
                            'bg-black/15' => $i > $difficulty['level'],
                        ]) style="height: {{ 4 + $i * 3 }}px"></span>
                    @endfor
                </span>
            </p>
        </div>
    </li>

    <li class="flex items-center gap-3 px-5 py-4">
        <x-fas-euro-sign class="size-5 shrink-0 text-primary" aria-hidden="true" />
        <div>
            <p class="text-xs font-medium tracking-wide text-black/50 uppercase">{{ __('Budget', 'nutritiono') }}</p>
            <p class="flex items-center gap-2 font-semibold text-black">
                {{ $budget['label'] }}
                <span class="text-sm tracking-tight" aria-hidden="true">
                    <span class="text-primary">{{ str_repeat('€', $budget['level']) }}</span><span
                        class="text-black/20">{{ str_repeat('€', $budget['max'] - $budget['level']) }}</span>
                </span>
            </p>
        </div>
    </li>
</ul>
