<style>
.lab4 {
    grid-column: 1 / -1;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
    margin: 35px auto;
    color: #1e293b;
    font-family: -apple-system, BlinkMacSystemFont, sans-serif;
}
.lab4-hero {
    background: linear-gradient(135deg, #0f172a, #2563eb);
    color: white;
    padding: 35px;
    border-radius: 22px;
    margin-bottom: 24px;
}
.lab4-hero h2 {
    color: white;
    font-size: 30px;
    margin: 12px 0;
}
.lab4-badge {
    display: inline-block;
    padding: 7px 14px;
    background: rgba(255,255,255,.15);
    border-radius: 20px;
    font-size: 12px;
}
.lab4-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}
.lab4-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(15,23,42,.05);
}
.lab4-card h3 {
    color: #1d4ed8;
    margin-top: 0;
}
.lab4-success {
    background: #ecfdf5;
    color: #047857;
    padding: 14px;
    border-radius: 10px;
    margin-top: 12px;
}
.lab4 pre {
    background: #0f172a;
    color: #93c5fd;
    padding: 18px;
    border-radius: 12px;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    font-size: 13px;
    line-height: 1.7;
}
.lab4 table {
    width: 100%;
    border-collapse: collapse;
}
.lab4 th, .lab4 td {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}
.lab4 th {
    background: #eff6ff;
    color: #1d4ed8;
}
.lab4-number {
    font-size: 36px;
    font-weight: 700;
    color: #2563eb;
}
.lab4-role {
    padding: 15px;
    background: #f1f5f9;
    border-left: 4px solid #2563eb;
    border-radius: 8px;
    margin: 10px 0;
}
</style>

<div class="lab4">
    <div class="lab4-hero">
        <span class="lab4-badge">PHP 8 · OOP · SOLID</span>
        <h2>NovaShop — ООП архітектура</h2>
        <p>Лабораторна робота №4 · Варіант 6</p>
        <p>Наслідування, інтерфейси, трейти та патерни проєктування</p>
    </div>

    <div class="lab4-grid">
        <div class="lab4-card">
            <h3>01 · Singleton</h3>
            <p><?= htmlspecialchars($singletonResult) ?></p>
            <div class="lab4-success">
                Єдиний екземпляр:
                <?= $singletonCheck ? 'Так (true)' : 'Ні (false)' ?>
            </div>
        </div>

        <div class="lab4-card">
            <h3>02 · Entity Factory</h3>
            <p><?= htmlspecialchars($oopProduct->getDetails()) ?></p>
            <p><?= htmlspecialchars($oopUser->getDetails()) ?></p>
            <div class="lab4-success">
                Об’єкти створено через фабрику
            </div>
        </div>
    </div>

    <div class="lab4-grid">
        <div class="lab4-card">
            <h3>03 · JSON Export Trait</h3>
            <pre><?= htmlspecialchars($productJson) ?></pre>
        </div>

        <div class="lab4-card">
            <h3>04 · Dependency Injection</h3>
            <pre><?= htmlspecialchars($loggerResult) ?></pre>
        </div>
    </div>

    <div class="lab4-card">
        <h3>05 · Композиція класів Product та Store</h3>
        <p>Склад: <?= htmlspecialchars($store->name) ?></p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Назва товару</th>
                    <th>Ціна, грн</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($storeBefore as $item) { ?>
                    <tr>
                        <td><?= $item->id ?></td>
                        <td><?= htmlspecialchars($item->name) ?></td>
                        <td><?= number_format($item->price, 2, '.', ' ') ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="lab4-success">
            <p>Додано товарів: <?= count($storeBefore) ?></p>
            <p>Результат пошуку iPhone:</p>
            <?php foreach ($searchResult as $found) { ?>
                <p><?= htmlspecialchars($found->name) ?></p>
            <?php } ?>
            <p>Видалено товар з ID 3.</p>
            <p>Залишилося товарів: <?= count($storeAfter) ?></p>
        </div>
    </div>

    <div class="lab4-card">
        <h3>06 · Ієрархія класів</h3>
        <p>Person → Student → Teacher → DepartmentHead</p>

        <div class="lab4-role">
            <?= htmlspecialchars($student->getRoleDetails()) ?>
        </div>

        <div class="lab4-role">
            <?= htmlspecialchars($teacher->getRoleDetails()) ?>
        </div>

        <div class="lab4-role">
            <?= htmlspecialchars($departmentHead->getRoleDetails()) ?>
        </div>
    </div>

    <div class="lab4-card">
        <h3>07 · Triangle — формула Герона</h3>
        <p>Сторони трикутника: 3, 4, 5</p>

        <div class="lab4-grid">
            <div>
                <p>Периметр</p>
                <div class="lab4-number">
                    <?= $trianglePerimeter ?>
                </div>
            </div>

            <div>
                <p>Площа</p>
                <div class="lab4-number">
                    <?= $triangleArea ?>
                </div>
            </div>
        </div>

        <div class="lab4-success">
            Обчислення виконано успішно
        </div>
    </div>
</div>