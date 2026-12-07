<?php

declare(strict_types=1);

$categories = [
    'Smartphones',
    'Laptops',
    'Accessories',
    'Tablets',
    'Headphones',
];

sort($categories);

$product = [
    'id' => 1,
    'categoryId' => 2,
    'name' => 'Apple MacBook Air M3',
    'description' => 'Ноутбук з процесором Apple M3',
    'price' => 45999.00,
    'stock' => 15,
];
?>

<section class="card">
    <span class="task-label">Завдання 1</span>
    <h2>Масиви та структури даних</h2>

    <h3>Індексний масив категорій</h3>
    <p>Категорії, відсортовані за алфавітом:</p>

    <ul>
        <?php foreach ($categories as $category) { ?>
            <li><?= htmlspecialchars($category) ?></li>
        <?php } ?>
    </ul>

    <h3>Асоціативний масив товару</h3>
    <ul>
        <?php foreach ($product as $key => $value) { ?>
            <li>
                <strong><?= htmlspecialchars($key) ?>:</strong>
                <?= htmlspecialchars((string) $value) ?>
            </li>
        <?php } ?>
    </ul>
</section>
