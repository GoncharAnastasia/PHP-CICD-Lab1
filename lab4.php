<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\EntityFactory;
use App\Services\ConsoleLogger;
use App\Services\EntityService;
use App\Services\FileLogger;
use App\Tasks\DepartmentHead;
use App\Tasks\Product as StoreProduct;
use App\Tasks\Store;
use App\Tasks\Student;
use App\Tasks\Teacher;
use App\Tasks\Triangle;

require_once __DIR__.'/vendor/autoload.php';

ob_start();

$db1 = Database::getInstance();
$db2 = Database::getInstance();

$singletonResult = ob_get_clean();
$singletonCheck = $db1 === $db2;

$oopProduct = EntityFactory::createEntity('product', [
    'id' => 'P001',
    'createdAt' => date('Y-m-d'),
    'name' => 'MacBook Air M3',
    'price' => 45999.00,
]);

$oopUser = EntityFactory::createEntity('user', [
    'id' => 'U001',
    'createdAt' => date('Y-m-d'),
    'name' => 'Anastasiia',
    'email' => 'customer@novashop.ua',
]);

$productJson = $oopProduct->exportToJson();

ob_start();

$consoleService = new EntityService(new ConsoleLogger);
$consoleService->processEntity($oopProduct);

$fileService = new EntityService(new FileLogger);
$fileService->processEntity($oopUser);

$loggerResult = ob_get_clean();

$store = new Store(1, 'NovaShop Store');

$store->addProduct(new StoreProduct(1, 'MacBook Air M3', 45999));
$store->addProduct(new StoreProduct(2, 'iPhone 17 Pro', 59999));
$store->addProduct(new StoreProduct(3, 'AirPods Pro', 10999));

$storeBefore = $store->getProducts();
$searchResult = $store->searchProduct('iPhone');

$store->removeProduct(3);
$storeAfter = $store->getProducts();

$student = new Student('Анна', 20, 'КН-41');

$teacher = new Teacher(
    'Олександр',
    35,
    'КН-41',
    'Веб-програмування'
);

$departmentHead = new DepartmentHead(
    'Ірина',
    45,
    'КН-41',
    'Веб-програмування',
    'Комп’ютерних наук'
);

$triangle = new Triangle(3, 4, 5);

$trianglePerimeter = $triangle->getPerimeter();
$triangleArea = $triangle->getArea();
