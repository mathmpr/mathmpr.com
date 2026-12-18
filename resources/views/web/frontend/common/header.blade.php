@php
    $availableLocales = config('app.available_locales');
    $languageUrls = [];
    foreach ($availableLocales as $locale) {
        $path = request()->segment(2) === 'deep' ? '/deep' : '';
        if (isset($currentNode)) {
            $articleUrls = \App\Support\Seo::articleUrls($currentNode);
            if (!isset($articleUrls[$locale])) continue;
            $path = '/'.$currentNode->getLangValue('slug', $locale);
        }
        $languageUrls[$locale] = '/'.$locale.$path;
    }
@endphp
<a class="skip-link" href="#content">{{ trans('profile.skip') }}</a>
<div id="header">
    <header class="container site-header">
        <a class="logo" href="/{{ $lang }}"><span aria-hidden="true">π</span><span>MATH<br>MPR</span></a>
        <nav aria-label="{{ trans('profile.menu') }}">
            <a href="/{{ $lang }}" @if(!request()->segment(2)) aria-current="page" @endif>{{ trans('frontend.nav.home') }}</a>
            <a href="/{{ $lang }}/deep" @if(request()->segment(2) === 'deep') aria-current="page" @endif>Blog</a>
            <a href="https://dolomiti.dev/">Dolomiti <span aria-hidden="true">↗</span></a>
        </nav>
        <div class="site-header__controls">
            <button id="readable" type="button" aria-label="{{ trans('profile.theme') }}" aria-pressed="{{ request()->cookie('skin') === 'dark' ? 'true' : 'false' }}"><i aria-hidden="true" class="fa-solid {{ request()->cookie('skin') === 'dark' ? 'fa-sun' : 'fa-moon' }}"></i></button>
            <select class="frontend-language-switcher" aria-label="{{ trans('frontend.nav.language') }}">
                @foreach($languageUrls as $locale => $url)<option value="{{ $url }}" @selected($locale === $lang)>{{ strtoupper($locale) }}</option>@endforeach
            </select>
        </div>
    </header>
</div>
