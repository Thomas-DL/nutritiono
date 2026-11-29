{{--
  Template Name: About Template
--}}

{{--
  Page « À propos ». Les passages surlignés (<mark>) sont à compléter ou valider
  avant publication : il suffit de remplacer le texte et de retirer la balise <mark>.
  Données dynamiques (composer Front/About) : portrait = image mise en avant de la page,
  liens = réglages « Réseaux sociaux », date = dernière modification de la page.
--}}

@extends('layouts.app')

@php
    $todo = 'rounded bg-primary/15 px-1.5 py-px text-inherit';
    $todoDark = 'rounded bg-primary/80 px-1.5 py-px text-white';
    $values = [
        ['Composition analysée ligne par ligne', '100 %', false],
        ['Sources citées', '100 %', false],
        ['dont études scientifiques', 'en priorité', true],
        ['Liens affiliés signalés', '100 %', false],
        ['Avis achetés par une marque', '0 %', false],
        ['Promesses miracles', '0 %', false],
    ];
    $method = [
        [
            'Composition',
            'Ce qu’il y a vraiment dedans',
            'Ingrédients, dosages réels, additifs, mélanges qui cachent les quantités.',
        ],
        [
            'Science',
            'Ce que disent les études',
            'Je compare les doses aux études et je distingue ce qui est démontré de ce qui reste à prouver.',
        ],
        [
            'Qualité',
            'Traçabilité et contrôles',
            'Origine, labels, analyses par des laboratoires indépendants quand elles existent.',
        ],
        ['Prix', 'Le coût par dose utile', 'Pas le prix du pot, le prix de ce que tu consommes vraiment.'],
    ];
@endphp

@section('content')
    {{-- Accueil + étiquette « Valeurs Nutritiono » --}}
    <header>
        <div
            class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 sm:py-24 lg:grid-cols-[1.15fr_0.85fr] lg:gap-20 lg:px-8">
            <div>
                <p class="font-display text-lg font-semibold text-primary">Salut, moi c’est Thomas.</p>
                <h1 class="mt-4 text-4xl font-bold tracking-tight text-balance sm:text-5xl">
                    Je lis l’étiquette avant de croire la pub.
                </h1>
                <p class="mt-6 max-w-2xl text-lg/8 text-black/70">
                    Nutritiono est né d’une frustration simple : dans le monde des compléments alimentaires, on trouve
                    beaucoup de promesses et peu d’explications. Ici, je décortique ce qu’il y a vraiment dans les
                    produits, ce que disent les études, et ce que ça peut (ou ne peut pas) faire pour toi, que tu sois
                    <mark class="{{ $todoDark }}">sportif du dimanche ou compétiteur</mark>.
                </p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="#parcours"
                        class="inline-flex min-h-12 items-center rounded-full bg-primary px-6 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-white">
                        Mon parcours
                    </a>
                    <a href="#transparence"
                        class="inline-flex min-h-12 items-center rounded-full border border-primary/30 px-6 text-sm font-semibold text-primary transition-colors hover:border-primary/60 focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-primary">
                        Comment le site se finance
                    </a>
                </div>
            </div>

            <div role="img" aria-label="Étiquette résumant les engagements de Nutritiono"
                class="max-w-md border-[3px] border-black bg-white px-5 pt-4 pb-5 text-sm text-black shadow-[10px_10px_0_var(--color-primary)] motion-safe:animate-label-pop lg:max-w-none lg:rotate-[1.2deg]">
                <p class="border-b-[9px] border-black pb-1.5 font-display text-3xl leading-none font-bold">
                    Valeurs Nutritiono
                </p>
                <div class="flex justify-between border-b-4 border-black py-1.5 font-semibold">
                    <span>Pour 1 article</span>
                    <span>% de nos engagements</span>
                </div>
                @foreach ($values as [$label, $value, $indent])
                    <div @class([
                        'flex justify-between gap-3 border-b border-black py-1.5',
                        'pl-4' => $indent,
                    ])>
                        <span>{{ $label }}</span>
                        <b class="whitespace-nowrap">{{ $value }}</b>
                    </div>
                @endforeach
                <p class="pt-2 text-xs/5">
                    Ce site ne remplace pas l’avis d’un médecin ou d’un diététicien. À consommer avec esprit critique.
                </p>
            </div>
        </div>
    </header>

    {{-- Qui suis-je ? --}}
    <section id="parcours" class="scroll-mt-24 bg-white">
        <div
            class="mx-auto grid max-w-7xl items-start gap-10 px-6 py-20 sm:py-24 md:grid-cols-[220px_1fr] lg:gap-14 lg:px-8">
            @if ($portraitId())
                {!! wp_get_attachment_image($portraitId(), 'medium', false, [
                    'class' => 'aspect-square w-40 rounded-full object-cover md:w-full',
                    'alt' => 'Thomas, fondateur de Nutritiono',
                ]) !!}
            @else
                {{-- Repère visible tant qu'aucune image mise en avant n'est définie sur la page --}}
                <div
                    class="grid aspect-square w-40 place-items-center rounded-full border-2 border-dashed border-black/15 bg-secondary p-5 text-center text-sm text-black/50 md:w-full">
                    Ta photo ici (image mise en avant de la page) : de face, souriant, idéalement en contexte sportif
                </div>
            @endif

            <div class="max-w-3xl text-lg/8 text-black/70">
                <h2 class="text-3xl font-bold tracking-tight text-black sm:text-4xl">Qui suis-je ?</h2>
                <p class="mt-6">
                    Je m’appelle Thomas, j’ai <mark class="{{ $todo }}">XX ans</mark> et le sport fait partie de ma
                    vie
                    depuis <mark class="{{ $todo }}">XX ans</mark>. J’ai commencé par
                    <mark class="{{ $todo }}">discipline(s) : musculation, course, sport collectif…</mark>, et comme
                    beaucoup, je me suis vite retrouvé perdu face aux rayons de compléments : whey, créatine, BCAA,
                    brûleurs de graisse…
                    <mark class="{{ $todo }}">Anecdote personnelle : un achat raté, un produit qui ne tenait pas ses
                        promesses, le déclic qui t’a poussé à te renseigner.</mark>
                </p>
                <p class="mt-4">
                    Alors j’ai fait ce que personne ne fait : j’ai retourné les pots. J’ai appris à lire une liste
                    d’ingrédients, à comparer un dosage aux doses étudiées, à repérer les mélanges « propriétaires » qui
                    cachent les quantités.
                    <mark class="{{ $todo }}">Formation ou bagage : diplôme, certification (ex. STAPS, BPJEPS,
                        coach,
                        formation en nutrition), ou simplement « autodidacte passionné, des centaines d’études lues
                        ».</mark>
                </p>
                <p class="mt-4">Nutritiono, c’est le site que j’aurais aimé trouver quand j’ai commencé.</p>
                <ul role="list" class="mt-6 flex flex-wrap gap-2.5 text-base">
                    @foreach (['XX ans de pratique', 'Discipline principale', 'Formation / certification', 'Un objectif perso : semi-marathon, prise de masse…'] as $fact)
                        <li class="rounded-full border border-black/10 bg-secondary px-4 py-1.5">
                            <mark class="{{ $todo }}">{{ $fact }}</mark>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Méthode --}}
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-6 py-20 sm:py-24 lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-black sm:text-4xl">Ma méthode pour parler d’un complément</h2>
            <p class="mt-4 max-w-2xl text-lg/8 text-black/70">
                Chaque article et chaque vidéo suivent la même grille, pour que tu puisses juger par toi-même.
            </p>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($method as [$tag, $title, $text])
                    <div class="rounded-2xl border border-black/10 bg-white p-6">
                        <span
                            class="inline-block rounded-full bg-primary px-3 py-0.5 font-display text-sm font-bold text-white">{{ $tag }}</span>
                        <h3 class="mt-4 text-lg font-semibold text-black">{{ $title }}</h3>
                        <p class="mt-2 text-base/7 text-black/70">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-8 max-w-3xl text-lg/8 text-black/70">
                <mark class="{{ $todo }}">À valider : précise si tu testes toi-même les produits (« je teste chaque
                    produit au moins X semaines ») ou si tes avis reposent sur l’analyse des compositions.</mark>
            </p>
        </div>
    </section>

    {{-- Transparence / affiliation --}}
    <section id="transparence" class="scroll-mt-24 bg-black text-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 py-20 sm:py-24 lg:grid-cols-2 lg:gap-16 lg:px-8">
            <div>
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Comment Nutritiono se finance</h2>
                <p class="mt-6 text-lg/8 text-white/70">
                    Je préfère être clair dès le départ : le site vit principalement grâce à
                    l’<strong class="text-white">affiliation</strong>.
                </p>
                <ul role="list" class="mt-6 space-y-4 text-base/7 text-white/70">
                    @foreach (['Certains liens vers des boutiques sont des <strong class="text-white">liens affiliés</strong>. Si tu achètes après avoir cliqué, je touche une petite commission, <strong class="text-white">sans aucun surcoût pour toi</strong>.', 'Ces liens sont toujours signalés dans les articles, au plus près du lien.', 'Une commission ne change jamais un avis : si un produit est moyen, je le dis, même s’il est affilié. Et je recommande parfois des produits sur lesquels je ne touche rien.', 'Aucune marque ne relit ni ne valide mes contenus avant publication. Si un contenu est sponsorisé, il est indiqué clairement comme tel.'] as $item)
                        <li class="flex gap-3">
                            <span aria-hidden="true" class="mt-2.5 size-2 shrink-0 rounded-full bg-primary"></span>
                            <span>{!! $item !!}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="self-start rounded-2xl border border-white/20 p-6 text-base/7 text-white/70 sm:p-8">
                <h3 class="text-xl font-semibold text-white">Mentions affiliation</h3>
                <p class="mt-4">
                    Nutritiono participe à des programmes d’affiliation, notamment
                    <mark class="{{ $todoDark }}">liste des programmes : Amazon Partenaires, Awin, marques
                        partenaires…</mark>
                </p>
                <p class="mt-4">
                    <mark class="{{ $todoDark }}">Si tu rejoins Amazon : « En tant que Partenaire Amazon, je réalise un
                        bénéfice sur les achats remplissant les conditions requises. »</mark>
                </p>
                <p class="mt-4">À terme, je proposerai aussi des guides payants : c’est une autre façon de soutenir le
                    site.</p>
            </div>
        </div>
    </section>

    {{-- Avertissement --}}
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-6 py-20 sm:py-24 lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-black sm:text-4xl">Ce que Nutritiono n’est pas</h2>
            <p class="mt-6 max-w-3xl text-lg/8 text-black/70">
                Je partage des informations générales, issues de mon expérience et de la littérature scientifique. Je ne
                suis <mark class="{{ $todo }}">ni médecin, ni diététicien (à adapter selon ton parcours)</mark>, et
                rien
                sur ce site ne constitue un avis médical.
            </p>
            <div
                class="mt-8 max-w-4xl space-y-4 rounded-r-2xl border-l-4 border-primary bg-black/5 px-6 py-5 text-base/7 text-black/70">
                <p>
                    <strong class="text-black">Un complément alimentaire ne remplace pas une alimentation variée et
                        équilibrée</strong> ni un mode de vie sain. Il ne soigne, ne guérit et ne prévient aucune
                    maladie. Respecte toujours les doses indiquées, et parles-en à un professionnel de santé si tu es
                    enceinte, si tu suis un traitement ou si tu as un problème de santé.
                </p>
                <p>
                    Quand je parle des effets d’un ingrédient, je m’en tiens aux allégations autorisées par la
                    réglementation européenne et à ce que montrent les études, avec leurs limites.
                </p>
            </div>
        </div>
    </section>

    {{-- Réseaux + contact --}}
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-6 py-20 sm:py-24 lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-black sm:text-4xl">On se retrouve où ?</h2>
            <p class="mt-4 max-w-3xl text-lg/8 text-black/70">
                Les vidéos longues sont sur YouTube, les formats courts sur Instagram et TikTok, et les fiches pratiques
                sur Pinterest.
            </p>
            {{-- Liens = réglages Nutritiono > Réseaux sociaux (seuls les réseaux renseignés s'affichent) --}}
            @if ($socialLinks())
                <div class="mt-6 flex flex-wrap gap-3">
                    @foreach ($socialLinks() as $link)
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center gap-2 rounded-full border border-black/15 bg-white px-5 text-sm font-semibold text-black transition-colors hover:border-primary hover:text-primary">
                            <x-dynamic-component :component="'fab-' . $link['icon']" class="size-4" aria-hidden="true" />
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif
            <p class="mt-6 max-w-3xl text-lg/8 text-black/70">
                Une question, une erreur repérée dans un article, une proposition de partenariat ? Écris-moi à
                <a href="mailto:{!! antispambot($contactEmail()) !!}"
                    class="font-semibold text-black underline decoration-primary underline-offset-4 hover:text-primary">{!! antispambot($contactEmail()) !!}</a>.
                Je lis tout et je corrige toute erreur signalée, sources à l’appui.
            </p>
            <p class="mt-10 text-sm text-black/50">Page mise à jour le {{ $updatedAt() }}</p>
        </div>
    </section>
@endsection
