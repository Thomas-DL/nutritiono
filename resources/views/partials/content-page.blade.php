    <div class="bg-white py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="prose max-w-none">
                @php(the_content())
            </div>
        </div>
    </div>

    @if ($pagination())
        <nav class="page-nav" aria-label="Page">
            {!! $pagination !!}
        </nav>
    @endif
