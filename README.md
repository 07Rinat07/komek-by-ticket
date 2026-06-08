# Komek By Ticket

Тестовое задание на позицию Frontend Developer.

## Описание

Проект представляет собой адаптивную верстку страницы кинотеатра по макету Figma.

В проекте реализованы:

- Laravel-проект;
- Blade layout;
- Blade components;
- HTML5-разметка;
- CSS3-стили;
- JavaScript для небольшой интерактивности;
- локальное подключение изображений и SVG;
- адаптация под мобильные устройства.

## Технологии

- Laravel
- Blade
- HTML5
- CSS3
- JavaScript
- Vite
- Git / GitHub

## Структура Blade-компонентов

- `site-header` — верхний баннер и контактная панель;
- `top-nav` — основное меню;
- `date-tabs` — переключатель дат;
- `movie-card` — карточка фильма;
- `site-footer` — футер сайта.

## Установка

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

## Запуск проекта

В первом терминале:

```bash
php artisan serve
```

Во втором терминале:

```bash
npm run dev
```

После запуска проект будет доступен по адресу:

```text
http://127.0.0.1:8000
```

## Сборка frontend-ассетов

```bash
npm run build
```

## Примечание

Все изображения и SVG-иконки подключены локально из папки `resources/images`.
