@props([
    /*
        image — путь к картинке относительно Laravel resources.
        Например: resources/images/movies/prazdniki.png
    */
    'image' => '',

    /*
        age — возрастное ограничение.
        Может быть пустым, тогда бейдж не выводится.
    */
    'age' => '',

    /*
        title — название фильма.
    */
    'title' => '',

    /*
        genre — жанры фильма.
    */
    'genre' => '',

    /*
        sessions — массив сеансов.
        Каждый сеанс содержит time, price, hall.
    */
    'sessions' => [],

    /*
        buttonText — дополнительная кнопка, например "Сеансы на Завтра".
    */
    'buttonText' => null,
])

<article class="movie-card">
    <div class="movie-card__poster">
        <img src="{{ Vite::asset($image) }}" alt="{{ $title }}">

        @if($age)
            <span class="movie-card__age">{{ $age }}</span>
        @endif
    </div>

    <h3 class="movie-card__title">
        {{ $title }}
    </h3>

    <p class="movie-card__genre">
        {{ $genre }}
    </p>

    @if(!empty($sessions))
        <div class="movie-card__sessions">
            @foreach($sessions as $session)
                <a href="#" class="session">
                    <span class="session__time">{{ $session['time'] }}</span>
                    <span class="session__price">{{ $session['price'] }}</span>
                    <span class="session__hall">{{ $session['hall'] }}</span>
                </a>
            @endforeach
        </div>
    @endif

    @if($buttonText)
        <a href="#" class="button button--pink button--small movie-card__more">
            {{ $buttonText }}
        </a>
    @endif
</article>