# PHP CI/CD Lab

[![PHP CI](https://github.com/GoncharAnastasia/PHP-CICD-Lab1/actions/workflows/ci.yml/badge.svg)](https://github.com/GoncharAnastasia/PHP-CICD-Lab1/actions/workflows/ci.yml)

## Опис проєкту

Навчальний PHP-проєкт для автоматизації тестування та перевірки якості програмного коду за допомогою GitHub Actions, PHPUnit і Laravel Pint.

Проєкт розроблено в межах виконання лабораторної роботи №1.

## Використані технології

- PHP 8.3
- Composer
- PHPUnit
- Laravel Pint
- Git та GitHub
- GitHub Actions
- GitHub Secrets

## Структура проєкту

| Файл | Призначення |
|---|---|
| app/Services/Calculator.php | Реалізація арифметичних операцій |
| tests/Unit/CalculatorTest.php | Модульні тести |
| composer.json | Конфігурація залежностей |
| .github/workflows/ci.yml | Конфігурація CI pipeline |

## Встановлення залежностей

```bash
composer install
```

## Запуск тестування

```bash
vendor/bin/phpunit --bootstrap vendor/autoload.php tests
```

## Перевірка стилю коду

```bash
vendor/bin/pint --test
```

## Етапи CI pipeline

1. Завантаження репозиторію.
2. Налаштування середовища PHP.
3. Встановлення залежностей Composer.
4. Перевірка GitHub Secrets.
5. Виконання модульних тестів PHPUnit.
6. Перевірка стилю коду Laravel Pint.

## Результати виконання

- PHPUnit: 2 успішні тести, 2 assertions.
- Laravel Pint: 2 файли успішно перевірено.
- GitHub Secrets: успішно налаштовано.
- Продемонстровано невдалий запуск CI та виправлення помилки форматування.
- Отримано два підтвердження Code Review.
- Виконано успішне злиття Pull Request у гілку main.
- CI pipeline після злиття завершився успішно.

## Автор

Гончар Анастасія Романівна

Спеціальність: Комп'ютерні науки

Лабораторна робота №1 — PHP CI/CD
## Перевірка CI pipeline

Для перегляду результатів автоматизованих перевірок необхідно відкрити вкладку Actions у репозиторії GitHub та вибрати останній запуск PHP CI. Успішне виконання позначається зеленим статусом Success.
