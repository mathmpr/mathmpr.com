<div class="personal-site">
    <section class="container profile-hero" aria-labelledby="profile-title">
        <div class="profile-hero__copy">
            <h1 id="profile-title">{{ trans('profile.hello') }}</h1>
            <p class="profile-hero__intro">{{ trans('profile.intro') }}</p>
            <p>{{ trans('profile.summary') }}</p>
            <div class="profile-actions">
                <a class="profile-button" href="mailto:matheusprador@gmail.com">{{ trans('profile.contact') }}</a>
                <a href="#projects">{{ trans('profile.work_link') }} <span aria-hidden="true">↗</span></a>
            </div>
            <p class="profile-location">{{ trans('profile.location') }}</p>
        </div>
        <figure class="profile-portrait">
            <img src="/images/mathmpr.jpg" alt="{{ trans('profile.photo') }}" width="1024" height="768" fetchpriority="high" decoding="async">
            <figcaption>Matheus Prado Rodrigues <span>↳ mathmpr</span></figcaption>
        </figure>
    </section>

    <section class="container profile-section profile-split" aria-labelledby="about-title">
        <h2 id="about-title">{{ trans('profile.about_title') }}</h2>
        <div><p>{{ trans('profile.about_text') }}</p><p>{{ trans('profile.about_more') }}</p></div>
    </section>

    <section class="container profile-section profile-split" aria-labelledby="journey-title">
        <h2 id="journey-title">{{ trans('profile.journey_title') }}</h2>
        <div class="profile-journey">
            <div><h3>INTI <span>{{ trans('profile.journey_now') }}</span></h3><p>{{ trans('profile.journey_inti') }}</p></div>
            <div><h3>Alfasoft <span>2019 — 2021</span></h3><p>{{ trans('profile.journey_alfasoft') }}</p></div>
            <div><h3>WebForsite → Guerra Propaganda <span>2011 — 2019</span></h3><p>{{ trans('profile.journey_early') }}</p></div>
            <p class="profile-education">{{ trans('profile.education') }}</p>
        </div>
    </section>

    <section id="projects" class="container profile-section" aria-labelledby="projects-title">
        <h2 id="projects-title">{{ trans('profile.projects_title') }}</h2>
        @foreach(['dolomiti' => ['Dolomiti Dev', 'https://dolomiti.dev/'], 'entry' => ['EntryHub', 'https://entryhub.app/'], 'wonder' => ['Wonder', 'https://app.wonderapp.com.br/']] as $key => [$name, $url])
            <div class="profile-project">
                <div><h3>{{ $name }}</h3><p class="profile-project__label">{{ trans('profile.'.$key.'_label') }}</p></div>
                <p>{{ trans('profile.'.$key.'_text') }}</p>
                <a href="{{ $url }}">{{ trans('profile.'.$key.'_link') }} <span aria-hidden="true">↗</span></a>
            </div>
        @endforeach
    </section>

    <section class="profile-outside">
        <div class="container profile-split">
            <h2>{{ trans('profile.outside_title') }}</h2>
            <div><p>{!! str_replace('Adige', '<a href="https://github.com/mathmpr/adige">Adige</a>', e(trans('profile.outside_text'))) !!}</p><p>{{ trans('profile.outside_more') }}</p></div>
        </div>
    </section>

    <section class="container profile-section profile-split">
        <h2>{{ trans('profile.notes_title') }}</h2>
        <div><p>{{ trans('profile.notes_text') }}</p><a class="profile-text-link" href="/{{ $lang }}/deep">{{ trans('profile.notes_link') }} <span aria-hidden="true">↗</span></a></div>
    </section>

    <section class="container profile-contact">
        <h2>{{ trans('profile.closing_title') }}</h2>
        <p>{{ trans('profile.closing_text') }}</p>
        <a class="profile-email" href="mailto:matheusprador@gmail.com">matheusprador@gmail.com</a>
        <div class="profile-social"><a href="https://github.com/mathmpr">GitHub</a><a href="https://www.linkedin.com/in/mathmpr/">LinkedIn</a><a href="https://instagram.com/mathmpr/">Instagram</a></div>
    </section>
</div>
