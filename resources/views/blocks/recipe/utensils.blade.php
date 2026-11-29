{{-- Bloc « Ustensiles » (App\Blocks\Recipe\Utensils) --}}
<section class="not-prose my-8 rounded-2xl bg-black/1 border border-black/10 p-6">
    <h2 class="flex items-center gap-2.5 font-display text-xl font-semibold text-black">
        <x-fas-kitchen-set class="size-5 text-primary" aria-hidden="true" />
        {{ __('Ustensiles', 'nutritiono') }}
    </h2>

    <ul role="list" class="mt-5 flex flex-wrap gap-2">
        @foreach ($items as $item)
            <li
                class="rounded-full border border-primary/10 bg-black/10 px-4 py-1.5 text-sm font-medium text-primary/80">
                {{ $item }}
            </li>
        @endforeach
    </ul>
</section>
