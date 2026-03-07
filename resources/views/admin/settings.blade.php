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

            <button x-on:click="selectedTab = 'affiliation'" x-bind:aria-selected="selectedTab === 'affiliation'"
                x-bind:tabindex="selectedTab === 'affiliation' ? '0' : '-1'"
                x-bind:class="selectedTab === 'affiliation' ? 'nav-tab nav-tab-active' : 'nav-tab'">
                Affiliation
            </button>

            <button x-on:click="selectedTab = 'newsletter'" x-bind:aria-selected="selectedTab === 'newsletter'"
                x-bind:tabindex="selectedTab === 'newsletter' ? '0' : '-1'"
                x-bind:class="selectedTab === 'newsletter' ? 'nav-tab nav-tab-active' : 'nav-tab'">
                Newsletter
            </button>

            <button x-on:click="selectedTab = 'ctas'" x-bind:aria-selected="selectedTab === 'ctas'"
                x-bind:tabindex="selectedTab === 'ctas' ? '0' : '-1'"
                x-bind:class="selectedTab === 'ctas' ? 'nav-tab nav-tab-active' : 'nav-tab'">
                CTAs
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

        <template x-if="selectedTab === 'affiliation'">
            <div>
                @include('admin.partials.affiliation')
            </div>
        </template>

        <template x-if="selectedTab === 'newsletter'">
            <div>
                @include('admin.partials.newsletter')
            </div>
        </template>

        <template x-if="selectedTab === 'ctas'">
            <div>
                @include('admin.partials.calls-to-action')
            </div>
        </template>

    </div>
@endsection
