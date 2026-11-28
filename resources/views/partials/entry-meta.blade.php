<div class="flex items-center gap-x-4 my-4 text-sm leading-6">
    <div class="flex items-center gap-x-2">
        <x-heroicon-s-calendar-date-range class="w-5 h-5 text-black" />
        <time class="dt-published" datetime="{{ get_post_time('c', true) }}">
            {{ get_the_date() }}
        </time>
    </div>
    <span>・</span>
    @isset($readingTime)
        <div class="flex items-center gap-x-2">
            <x-heroicon-o-clock class="w-5 h-5 text-black" />
            <span>{{ $readingTime() }}</span>
        </div>
    @endisset

</div>
