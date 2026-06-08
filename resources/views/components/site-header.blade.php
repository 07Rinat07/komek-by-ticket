<header class="site-header">

    <section class="hero-banner" aria-label="Промо-баннер фильма Аквамен"></section>

    <section class="header-info">
        <div class="container header-info__inner">
            <a href="{{ route('home') }}" class="header-info__logo" aria-label="Komek By Ticket">
                <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Komek By Ticket">
            </a>

            <div class="header-info__item">
                <strong>Казахстан</strong>
                <span>улица Тестовая 1</span>
            </div>

            <div class="header-info__item">
                <strong>+7 (705) 126 04 10</strong>
                <span>Касса</span>
            </div>

            <div class="socials header-info__socials" aria-label="Социальные сети">
                <a href="#" aria-label="Facebook">
                    <img src="{{ Vite::asset('resources/images/icons/facebook.svg') }}" alt="">
                </a>

                <a href="#" aria-label="Instagram">
                    <img src="{{ Vite::asset('resources/images/icons/instagram.svg') }}" alt="">
                </a>

                <a href="#" aria-label="YouTube">
                    <img src="{{ Vite::asset('resources/images/icons/youtube.svg') }}" alt="">
                </a>

                <a href="#" aria-label="VK">
                    <img src="{{ Vite::asset('resources/images/icons/vk.svg') }}" alt="">
                </a>
            </div>

            <a href="#" class="button button--pink button--ticket">
                Мне пришёл билет
            </a>
        </div>
    </section>
</header>