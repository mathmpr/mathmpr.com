@extends('web.frontend.dom')

@section('title'){{ request()->segment(2) === 'deep' ? trans('profile.blog_title').' | Matheus Prado Rodrigues'.(isset($pagination) && $pagination->currentPage() > 1 ? ' · '.trans('profile.page').' '.$pagination->currentPage() : '') : trans('profile.title') }}@endsection

@section('head')
    @php
        $siteUrl = \App\Support\Seo::ORIGIN;
        $isDeepPage = request()->segment(2) === 'deep';
        $page = isset($pagination) ? $pagination->currentPage() : 1;
        $pagePath = $isDeepPage ? '/deep'.($page > 1 ? '?page='.$page : '') : '';
        $canonicalUrl = $siteUrl.'/'.$lang.$pagePath;
        $title = $isDeepPage ? trans('profile.blog_title').' | Matheus Prado Rodrigues' : trans('profile.title');
        $title .= $page > 1 ? ' · '.trans('profile.page').' '.$page : '';
        $description = trans($isDeepPage ? 'profile.blog_description' : 'profile.description');
        $defaultImage = $siteUrl.'/images/mathmpr.jpg';
        $alternateUrls = collect(config('app.available_locales'))->mapWithKeys(fn ($locale) => [$locale => $siteUrl.'/'.$locale.$pagePath])->all();
        if ($page > 1) $alternateUrls = [$lang => $canonicalUrl];
        $person = \App\Support\Seo::person();
        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $person,
                ['@type' => 'SoftwareApplication', '@id' => 'https://entryhub.app/#software', 'name' => 'EntryHub', 'url' => 'https://entryhub.app/', 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web'],
                ['@type' => 'Organization', '@id' => 'https://dolomiti.dev/#organization', 'name' => 'Dolomiti Dev', 'url' => 'https://dolomiti.dev/', 'founder' => ['@id' => $siteUrl.'/#person']],
                ['@type' => 'WebSite', '@id' => $siteUrl.'/#website', 'url' => $siteUrl.'/', 'name' => 'Matheus Prado Rodrigues', 'publisher' => ['@id' => $siteUrl.'/#person']],
                ['@type' => $isDeepPage ? 'CollectionPage' : 'ProfilePage', '@id' => $canonicalUrl.'#webpage', 'url' => $canonicalUrl, 'name' => $title, 'description' => $description, 'inLanguage' => $lang, 'isPartOf' => ['@id' => $siteUrl.'/#website'], 'mainEntity' => $isDeepPage ? ['@type' => 'Blog', 'name' => trans('profile.blog_title'), 'url' => $canonicalUrl, 'author' => ['@id' => $siteUrl.'/#person']] : ['@id' => $siteUrl.'/#person']],
            ],
        ];
    @endphp
    @include('web.frontend.common.seo', ['imageUrl' => $defaultImage, 'type' => 'website'])
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <link rel="stylesheet" href="/css/frontend.css">
    <link rel="stylesheet" href="/css/frontend/home.css">
@endsection

@section('main')
    @if(!$isDeepPage)
        @include('web.frontend.profile')
    @else
        <div class="container blog-intro"><h1>{{ trans('profile.blog_title') }}</h1><p>{{ trans('profile.blog_description') }}</p></div>
    @if($posts->isNotEmpty())
        @php
            $post = fn (int $index) => $posts->get($index);
        @endphp

        <div class="container home">
            <div class="row">
                @if($post(0))
                    @include('web.frontend.partials.home-node-card', ['post' => $post(0), 'class' => 'col-lg-6 prefer', 'eager' => true])
                @endif

                @if($posts->slice(1, 4)->isNotEmpty())
                    <div class="col-lg-6">
                        <div class="row">
                            @foreach($posts->slice(1, 4) as $node)
                                @include('web.frontend.partials.home-node-card', ['post' => $node, 'class' => 'col-lg-6'])
                            @endforeach
                        </div>
                    </div>
                @endif

                @foreach($posts->slice(5, 4) as $node)
                    @include('web.frontend.partials.home-node-card', ['post' => $node, 'class' => 'col-lg-3'])
                @endforeach

                @if($posts->slice(9, 4)->isNotEmpty())
                    <div class="col-lg-6 squares">
                        <div class="row">
                            @foreach($posts->slice(9, 4) as $node)
                                @include('web.frontend.partials.home-node-card', ['post' => $node, 'class' => 'col-lg-6'])
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($post(13))
                    @include('web.frontend.partials.home-node-card', ['post' => $post(13), 'class' => 'col-lg-6 prefer'])
                @endif
            </div>
        </div>
        @if(isset($pagination) && $pagination->hasPages())
            <nav class="container blog-pagination" aria-label="{{ trans('profile.pages') }}">
                @if($pagination->previousPageUrl())<a rel="prev" href="{{ $pagination->currentPage() === 2 ? '/'.$lang.'/deep' : $pagination->previousPageUrl() }}">{{ trans('profile.previous') }}</a>@endif
                <span>{{ trans('profile.page') }} {{ $pagination->currentPage() }} / {{ $pagination->lastPage() }}</span>
                @if($pagination->nextPageUrl())<a rel="next" href="{{ $pagination->nextPageUrl() }}">{{ trans('profile.next') }}</a>@endif
            </nav>
        @endif
    @else
        <div class="container blog-empty"><p>{{ trans('profile.blog_empty') }}</p><a href="/{{ $lang }}">{{ trans('frontend.nav.home') }}</a></div>
    @endif
    @endif
@overwrite
