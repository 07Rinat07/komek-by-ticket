@extends('layouts.app', ['title' => 'Komek By Ticket'])

@section('content')
    <div class="site-shell">
        {{-- Верхний баннер + контактная панель --}}
        <x-site-header />

        {{-- Белое меню --}}
        <x-top-nav />

        {{-- Перекл. дат --}}
        <x-date-tabs />

        {{-- Основной контент страницы --}}
        <main class="content">
            <div class="container">
                <section class="movies-grid" aria-label="Афиша фильмов">
                    <x-movie-card
                        image="resources/images/movies/prazdniki.png"
                        age="12+"
                        title="Праздники"
                        genre="комедия"
                        :sessions="[
                            ['time' => '15:35', 'price' => '2D 1230 ₸', 'hall' => 'Зал 3'],
                            ['time' => '17:40', 'price' => '2D 3080 ₸', 'hall' => 'Зал 6 VIP'],
                            ['time' => '19:15', 'price' => '2D 1700 ₸', 'hall' => 'Зал 4'],
                            ['time' => '21:05', 'price' => '2D 1700 ₸', 'hall' => 'Зал 3'],
                            ['time' => '21:40', 'price' => '2D 4030 ₸', 'hall' => 'Зал 6 VIP'],
                            ['time' => '22:45', 'price' => '2D 1700 ₸', 'hall' => 'Зал 3'],
                        ]"
                    />

                    <x-movie-card
                        image="resources/images/movies/meg2.png"
                        age="16+"
                        title="Мег 2: Бездна"
                        genre="экшн триллер"
                        :sessions="[
                            ['time' => '15:35', 'price' => '2D 4030 ₸', 'hall' => 'Зал 6 VIP'],
                            ['time' => '17:40', 'price' => '2D 3080 ₸', 'hall' => 'Зал 2 Euro'],
                            ['time' => '19:15', 'price' => '2D 1700 ₸', 'hall' => 'Зал 4'],
                        ]"
                    />

                    <x-movie-card
                        image="resources/images/movies/zalozhniki.png"
                        age="16+"
                        title="Заложники"
                        genre="экшн триллер"
                        :sessions="[
                            ['time' => '16:10', 'price' => '2D 4030 ₸', 'hall' => 'Зал 1'],
                            ['time' => '21:30', 'price' => '2D 3080 ₸', 'hall' => 'Зал 1'],
                        ]"
                    />

                    <x-movie-card
                        image="resources/images/movies/ladybug.png"
                        age="6+"
                        title="Леди Баг и Супер-Кот: Пробуждение силы"
                        genre="фэнтези боевик мелодрама мультфильм комедия"
                        :sessions="[
                            ['time' => '16:10', 'price' => '2D 4030 ₸', 'hall' => 'Зал 1'],
                            ['time' => '21:30', 'price' => '2D 3080 ₸', 'hall' => 'Зал 1'],
                        ]"
                    />

                    <x-movie-card
                        image="resources/images/movies/empty-poster.svg"
                        title="Когда не загрузилась афиша"
                        genre="комедия"
                        :sessions="[
                            ['time' => '15:35', 'price' => '2D 1233 ₸', 'hall' => 'Зал 3'],
                            ['time' => '17:40', 'price' => '2D 3080 ₸', 'hall' => 'Зал 6 VIP'],
                        ]"
                    />

                    <x-movie-card
                        image="resources/images/movies/ruslan.png"
                        age="6+"
                        title="Руслан и Людмила. Больше, чем сказка"
                        genre="анимационное приключение"
                        :sessions="[]"
                        button-text="Сеансы на Завтра"
                    />
                </section>
            </div>
        </main>

        {{-- FOOTER --}}
        <x-site-footer />
    </div>
@endsection