<footer class="site-footer">
    <section class="site-footer__top">
        <div class="container site-footer__top-inner">
            <a href="{{ route('home') }}" class="site-footer__logo" aria-label="Komek By Ticket">
                <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Komek By Ticket">
            </a>

            <div class="site-footer__contacts">
                <strong>admin@example.com</strong>
                <span>ticket@example.com</span>
                <span>улица Тестовая 1</span>
            </div>

            <div class="site-footer__contacts">
                <strong>+7 (705) 126 04 10</strong>
                <span>Касса</span>
            </div>

            <div class="site-footer__contacts">
                <strong>08:00 - 22:00 с пн.-пт.</strong>
                <span>График работы</span>
            </div>
        </div>
    </section>

    <section class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <div class="site-footer__menu">
                <h4>Меню</h4>

                <a href="#">Афиша</a>
                <a href="#">Сеансы</a>
                <a href="#">Пушкинская карта</a>
                <a href="#">Кинотеатр</a>
                <a href="#">Контакты</a>
            </div>

            <div class="site-footer__payments">
                <h4>Способы оплаты:</h4>

                <div class="payment-icons">
                    <img
                        src="{{ Vite::asset('resources/images/icons/mastercard.svg') }}"
                        alt="Mastercard"
                        class="payment-icons__item"
                    >

                    <img
                        src="{{ Vite::asset('resources/images/icons/visa.svg') }}"
                        alt="Visa"
                        class="payment-icons__item"
                    >
                </div>
            </div>

            <div class="site-footer__note">
                <p>Все сеансы начинаются с рекламно-информационного блока.</p>
                <p>Точную продолжительность сеансов можно уточнить в кинотеатре.</p>
            </div>
        </div>

        <div class="container site-footer__meta">
            <div class="socials site-footer__socials">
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

            <p class="site-footer__copyright">
                © 2026 Все права защищены
            </p>
        </div>
    </section>
</footer>