# Тестовое задание: система авторизации

## Описание

Нативный PHP-проект реализующий:

- Регистрацию с проверкой уникальности email и телефона
- Авторизацию по email/телефону + пароль с защитой Yandex SmartCaptcha
- Страницу профиля с возможностью редактирования данных

## Технологии

- PHP 8.0+
- SQLite (база: `db/users.db`)
- Без внешних зависимостей и фреймворков

## Примечания

- Для работы Yandex SmartCaptcha заменить значение `'YOUR_SECRET_KEY'` в файле `login.php` на реальный **Server key** из [консоли Yandex Cloud](https://console.cloud.yandex.ru/).
- Для корректной работы SmartCaptcha может потребоваться настройка `curl.cainfo` в `php.ini` (см. https://curl.se/docs/caextract.html )
