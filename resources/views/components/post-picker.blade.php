@props(['posts', 'selected' => [], 'name', 'fieldPrefix' => 'featured_post_', 'max' => 2])

@php
    $postsData = array_map(
        fn($p) => [
            'id' => $p->ID,
            'title' => $p->post_title,
            'date' => get_the_date('d M Y', $p->ID),
            'category' => ($cats = get_the_category($p->ID)) ? $cats[0]->name : null,
            'thumb' => get_the_post_thumbnail_url($p->ID, 'thumbnail') ?: null,
        ],
        $posts,
    );
@endphp

<div x-data="{
    posts: {{ json_encode($postsData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) }},
    selectedIds: {{ json_encode(array_slice(array_values($selected), 0, (int) $max)) }},
    max: {{ (int) $max }},
    search: '',
    open: false,
    get filteredPosts() {
        const q = this.search.toLowerCase();
        return this.posts.filter(p =>
            !this.selectedIds.includes(p.id) &&
            (!q || p.title.toLowerCase().includes(q))
        );
    },
    get selectedPosts() {
        return this.selectedIds
            .map(id => this.posts.find(p => p.id === id))
            .filter(Boolean);
    },
    select(id) {
        if (this.selectedIds.length < this.max && !this.selectedIds.includes(id)) {
            this.selectedIds.push(id);
            this.search = '';
            this.open = false;
        }
    },
    remove(id) {
        this.selectedIds = this.selectedIds.filter(i => i !== id);
    }
}" @click.outside="open = false" class="w-[480px]">
    {{-- Hidden inputs --}}
    @for ($i = 1; $i <= (int) $max; $i++)
        <input type="hidden" name="{{ $name }}[{{ $fieldPrefix }}{{ $i }}]" :value="selectedIds[{{ $i - 1 }}] ?? ''">
    @endfor

    {{-- Search input --}}
    <div class="relative">
        <div class="flex items-center gap-2 border rounded-lg px-3 py-2.5 bg-white transition-all"
            :class="selectedIds.length >= max ?
                'border-gray-200 bg-gray-50 opacity-60 cursor-not-allowed' :
                'border-gray-300 focus-within:ring-2 focus-within:ring-primary focus-within:border-primary'">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 15.803a7.5 7.5 0 0 0 10.607 0Z" />
            </svg>

            <input type="text" x-model="search" @focus="if (selectedIds.length < max) open = true" @input="open = true"
                :disabled="selectedIds.length >= max"
                :placeholder="selectedIds.length >= max ? (max === 1 ? '1 article sélectionné' : max + ' articles sélectionnés') : 'Rechercher un article par titre…'"
                class="flex-1 text-sm outline-none bg-transparent placeholder:text-gray-400 disabled:cursor-not-allowed">

            <span x-text="selectedIds.length + '/' + max" class="text-xs text-gray-400 flex-shrink-0 tabular-nums"></span>
        </div>

        {{-- Dropdown --}}
        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1"
            class="absolute z-50 w-full mt-1.5 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden">
            <template x-if="filteredPosts.length === 0">
                <p class="text-sm text-gray-400 px-4 py-4 text-center">Aucun article trouvé.</p>
            </template>

            <ul class="max-h-72 overflow-y-auto divide-y divide-gray-100" x-show="filteredPosts.length > 0">
                <template x-for="post in filteredPosts" :key="post.id">
                    <li>
                        <button type="button" @click="select(post.id)"
                            class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 transition-colors">
                            <template x-if="post.thumb">
                                <img :src="post.thumb" :alt="post.title"
                                    class="w-12 h-12 rounded-md object-cover flex-shrink-0">
                            </template>
                            <template x-if="!post.thumb">
                                <div
                                    class="w-12 h-12 rounded-md bg-gray-100 flex-shrink-0 flex items-center justify-center text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                    </svg>
                                </div>
                            </template>

                            <div class="flex-1 min-w-0">
                                <p x-text="post.title"
                                    class="text-sm font-semibold text-gray-800 truncate leading-snug"></p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <template x-if="post.category">
                                        <span x-text="post.category"
                                            class="text-[10px] font-semibold text-primary uppercase tracking-wider"></span>
                                    </template>
                                    <template x-if="post.category">
                                        <span class="text-gray-300 text-xs">·</span>
                                    </template>
                                    <span x-text="post.date" class="text-xs text-gray-400"></span>
                                </div>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 flex-shrink-0"
                                fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </button>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    {{-- Selected chips --}}
    <div class="flex flex-wrap gap-2 mt-3 empty:hidden">
        <template x-for="post in selectedPosts" :key="post.id">
            <div
                class="flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary rounded-full pl-1 pr-3 py-1 text-sm font-medium">
                <template x-if="post.thumb">
                    <img :src="post.thumb" :alt="post.title"
                        class="w-6 h-6 rounded-full object-cover flex-shrink-0">
                </template>
                <template x-if="!post.thumb">
                    <div class="w-6 h-6 rounded-full bg-primary/20 flex-shrink-0"></div>
                </template>
                <span x-text="post.title" class="max-w-[280px] truncate leading-none"></span>
                <button type="button" @click="remove(post.id)"
                    class="ml-0.5 text-primary/60 hover:text-primary transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </template>
    </div>
</div>
