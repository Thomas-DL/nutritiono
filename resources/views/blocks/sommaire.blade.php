<nav class="not-prose my-8 rounded-xl bg-black/5 border border-black/25 border-dashed p-6">
    <div class="flex items-center gap-4 mb-4">
        <div class="shrink-0 text-black/80">
            <x-heroicon-s-list-bullet class="h-6 w-6" />
        </div>
        <p class="text-xs font-semibold uppercase tracking-widest text-black/80">
            {{ __('Sommaire', 'nutritiono') }}
        </p>
    </div>
    <ol class="space-y-2">
        @foreach ($headings as $heading)
            <li style="padding-left: {{ ($heading['level'] - 2) * 1.25 }}rem">
                <a href="#{{ $heading['id'] }}" class="text-sm text-black/70 hover:text-primary transition-colors">
                    {{ $heading['text'] }}
                </a>
            </li>
        @endforeach
    </ol>
</nav>
