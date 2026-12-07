<?php

declare(strict_types=1);
use Faker\Factory;

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/app/Services/EntityService.php';
require_once __DIR__.'/app/Services/DataProcessor.php';
require_once __DIR__.'/lab4.php';

$faker = Factory::create();
$prices = [];

for ($i = 0; $i < 10; $i++) {
    $prices[] = $faker->numberBetween(100, 2000);
}

$minThreshold = 500;

$filteredPrices = array_filter(
    $prices,
    function (int $price) use ($minThreshold): bool {
        return $price > $minThreshold;
    }
);

$stockAvailable = checkStock(15, 3);
$errorMessage = '';
$finalMessage = '';

try {
    applyDiscount(1000.0, 150.0);
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
} finally {
    $finalMessage = 'Спробу розрахунку завершено.';
}

$numbers = [12, 5, 38, 7, 24, -3, 16];
$sortedNumbers = sortDescending($numbers);

$sentence = 'NovaShop пропонує сучасні товари';
$swappedSentence = swapFirstLastWords($sentence);

$words = 'Ноутбук миша екран кабель';
$evenWords = countEvenLengthWords($words);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NovaShop | PHP Laboratory 3–4</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #172033;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        header {
            background: linear-gradient(120deg, #10234c, #2563eb);
            color: white;
            padding: 35px 7%;
        }

        header h1 {
            margin: 0;
            font-size: 42px;
        }

        header p {
            margin: 5px 0;
            color: #dbeafe;
        }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 6px 20px #0f172a08;
        }

        .wide { grid-column: 1 / -1; }

        .task-label {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 8px;
            padding: 5px 12px;
            font-size: 13px;
            font-weight: bold;
        }

        h2 { font-size: 23px; }
        h3 { font-size: 16px; color: #475569; }

        .result {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 14px;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        .success {
            background: #ecfdf5;
            color: #047857;
            padding: 14px;
            border-radius: 10px;
        }

        .error {
            background: #fef2f2;
            color: #b91c1c;
            padding: 14px;
            border-radius: 10px;
        }

        .algorithm {
            border-top: 1px solid #e2e8f0;
            margin-top: 20px;
            padding-top: 12px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            font-size: 14px;
        }

        @media (max-width: 760px) {
            main { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header>
    <h1>NovaShop</h1>
    <p>Лабораторні роботи №3–4</p>
    <p>Основи PHP, ООП та патерни проєктування</p>
</header>

<main>
    <?php require __DIR__.'/app/Models/EntityArray.php'; ?>

    <section class="card">
        <span class="task-label">Завдання 2</span>
        <h2>Користувацькі функції</h2>
        <p>Функція checkStock()</p>
        <p>Кількість товару на складі: <strong>15</strong></p>
        <p>Кількість для замовлення: <strong>3</strong></p>
        <div class="success">
            <?= $stockAvailable ? 'Товар доступний для замовлення.' : 'Недостатньо товару.' ?>
        </div>
        <p>Тип результату: boolean</p>
        <p>Результат: <?= $stockAvailable ? 'true' : 'false' ?></p>
    </section>

    <section class="card">
        <span class="task-label">Завдання 3</span>
        <h2>Анонімні функції та Faker</h2>
        <h3>Згенеровані ціни товарів</h3>
        <div class="result">
            <?= implode(', ', $prices) ?> грн
        </div>
        <h3>Критерій фільтрації</h3>
        <p>Ціна понад <?= $minThreshold ?> грн</p>
        <h3>Результат фільтрації</h3>
        <div class="result">
            <?= implode(', ', $filteredPrices) ?> грн
        </div>
    </section>

    <section class="card">
        <span class="task-label">Завдання 4</span>
        <h2>Обробка винятків</h2>
        <p>Початкова ціна: 1000 грн</p>
        <p>Введена знижка: 150%</p>
        <div class="error">
            Помилка: <?= htmlspecialchars($errorMessage) ?>
        </div>
        <p><?= htmlspecialchars($finalMessage) ?></p>
    </section>

    <section class="card wide">
        <span class="task-label">Завдання 5 · Варіант 6</span>
        <h2>Індивідуальні алгоритмічні задачі</h2>

        <div class="algorithm">
            <h3>5.1. Сортування масиву за спаданням</h3>
            <p>Вхідні дані: <?= implode(', ', $numbers) ?></p>
            <div class="result">
                Результат: <?= implode(', ', $sortedNumbers) ?>
            </div>
        </div>

        <div class="algorithm">
            <h3>5.2. Обмін першого й останнього слова</h3>
            <p>Вхідний рядок: <?= htmlspecialchars($sentence) ?></p>
            <div class="result">
                Результат: <?= htmlspecialchars($swappedSentence) ?>
            </div>
        </div>

        <div class="algorithm">
            <h3>5.3. Підрахунок слів парної довжини</h3>
            <p>Вхідний рядок: <?= htmlspecialchars($words) ?></p>
            <div class="result">
                Кількість слів: <?= $evenWords ?>
            </div>
        </div>
    </section>
<?php require __DIR__.'/lab4-view.php'; ?>
</main>

<footer>
    NovaShop · PHP Laboratory №3–4 · Гончар Анастасія · 2026
</footer>

</body>
</html>