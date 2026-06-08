/*
|--------------------------------------------------------------------------
| Date tabs
|--------------------------------------------------------------------------
|
| Небольшая интерактивность для кнопок выбора даты.
| 
|
*/

document.addEventListener('DOMContentLoaded', () => {
    const dateButtons = document.querySelectorAll('.date-tabs__item');

    dateButtons.forEach((button) => {
        button.addEventListener('click', () => {
            dateButtons.forEach((item) => {
                item.classList.remove('date-tabs__item--active');
            });

            button.classList.add('date-tabs__item--active');
        });
    });
});