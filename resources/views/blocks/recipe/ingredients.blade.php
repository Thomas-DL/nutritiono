{{--
  Bloc « Ingrédients » (App\Blocks\Recipe\Ingredients).
  Le sélecteur de personnes recalcule les quantités numériques (Alpine) ;
  sans JavaScript, les quantités saisies dans l'éditeur restent affichées.
--}}
<section class="not-prose my-8 rounded-2xl bg-black/1 border border-black/10 p-6" x-data="recipeIngredients({{ $servings }})">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="flex items-center gap-2.5 font-display text-xl font-semibold text-black">
            <x-fas-carrot class="size-5 text-primary" aria-hidden="true" />
            {{ __('Ingrédients', 'nutritiono') }}
        </h2>

        <div class="flex items-center gap-1 rounded-full border border-black/10 p-1" role="group"
            aria-label="{{ __('Nombre de personnes', 'nutritiono') }}">
            <button type="button" x-on:click="decrease()" x-bind:disabled="!canDecrease"
                class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full text-black/70 transition-colors hover:bg-primary/10 hover:text-primary disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent">
                <x-heroicon-m-minus class="size-4" />
                <span class="sr-only">{{ __('Moins de personnes', 'nutritiono') }}</span>
            </button>
            <p class="min-w-24 text-center text-sm text-black/70" aria-live="polite">
                <span class="font-semibold text-black tabular-nums" x-text="servings">{{ $servings }}</span>
                {{ $servingsLabel }}
            </p>
            <button type="button" x-on:click="increase()" x-bind:disabled="!canIncrease"
                class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full text-black/70 transition-colors hover:bg-primary/10 hover:text-primary disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent">
                <x-heroicon-m-plus class="size-4" />
                <span class="sr-only">{{ __('Plus de personnes', 'nutritiono') }}</span>
            </button>
        </div>
    </div>

    <ul role="list" class="mt-5 grid gap-x-6 sm:grid-cols-2">
        @foreach ($items as $item)
            <li class="flex items-baseline gap-3 border-b border-black/5 py-2.5">
                <span aria-hidden="true" class="size-1.5 shrink-0 translate-y-[-2px] rounded-full bg-primary"></span>
                <span class="text-black/80">
                    @if ($item['quantity'] !== '' || $item['unit'] !== '')
                        <strong class="font-semibold text-black tabular-nums">
                            @if ($item['amount'] !== null)
                                <span
                                    x-text="qty({{ $item['amount'] }}, {{ \Illuminate\Support\Js::from($item['quantity']) }})">{{ $item['quantity'] }}</span>
                            @else
                                {{ $item['quantity'] }}
                            @endif
                            {{ $item['unit'] }}
                        </strong>
                    @endif
                    {{ $item['name'] }}
                </span>
            </li>
        @endforeach
    </ul>
</section>
