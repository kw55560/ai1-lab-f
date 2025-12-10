<?php
/** @var \App\Model\Car[] $cars */
/** @var \App\Service\Router $router */

$title = 'Lista Samochodów';
$bodyClass = 'index'; // Użycie tej samej klasy body co w Post

ob_start(); ?>
    <h1>Lista Samochodów</h1>

    <a href="<?= $router->generatePath('car-create') ?>">Dodaj nowy samochód</a>

    <ul class="index-list">
        <?php foreach ($cars as $car): ?>
            <li><h3><?= htmlspecialchars($car['model']) ?> (<?= htmlspecialchars($car['typ']) ?>)</h3>
                <ul class="action-list">
                    <li><a href="<?= $router->generatePath('car-show', ['id' => $car['id']]) ?>">Podgląd</a></li>
                    <li><a href="<?= $router->generatePath('car-edit', ['id' => $car['id']]) ?>">Edytuj</a></li>
                    <li><a href="<?= $router->generatePath('car-delete', ['id' => $car['id']]) ?>">Usuń</a></li>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

<?php $main = ob_get_clean();

// Dołączamy szablon bazowy
include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';