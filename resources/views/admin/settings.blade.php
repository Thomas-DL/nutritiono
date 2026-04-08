@extends('layouts.admin')

@section('content')
    <div x-data="{ selectedTab: 'identity' }" class="content">
        @php settings_errors(); @endphp

        <nav class="nav-tab-wrapper">
            <button x-on:click="selectedTab = 'identity'" x-bind:aria-selected="selectedTab === 'identity'"
                x-bind:tabindex="selectedTab === 'identity' ? '0' : '-1'"
                x-bind:class="selectedTab === 'identity' ? 'nav-tab nav-tab-active' : 'nav-tab'">
                Identité
            </button>

            <button x-on:click="selectedTab = 'social'" x-bind:aria-selected="selectedTab === 'social'"
                x-bind:tabindex="selectedTab === 'social' ? '0' : '-1'"
                x-bind:class="selectedTab === 'social' ? 'nav-tab nav-tab-active' : 'nav-tab'">
                Réseaux sociaux
            </button>

            <button x-on:click="selectedTab = 'blog'" x-bind:aria-selected="selectedTab === 'blog'"
                x-bind:tabindex="selectedTab === 'blog' ? '0' : '-1'"
                x-bind:class="selectedTab === 'blog' ? 'nav-tab nav-tab-active' : 'nav-tab'">
                Blog
            </button>
        </nav>

        <template x-if="selectedTab === 'identity'">
            <div>
                @include('admin.partials.identity')
            </div>
        </template>

        <template x-if="selectedTab === 'social'">
            <div>
                @include('admin.partials.social-medias')
            </div>
        </template>

        <template x-if="selectedTab === 'blog'">
            <div>
                @include('admin.partials.blog')
            </div>
        </template>

    </div>
@endsection
