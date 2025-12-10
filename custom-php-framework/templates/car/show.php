<?php
/** @var \App\Model\Car $car */
/** @var \App\Service\Router $router */

// Używamy publicznej właściwości $car->model zamiast getSubject()
$title = "Szczegóły: {$car->model} ({$car->id})"; 
$bodyClass = 'show'; // Możesz użyć innej klasy

ob_start(); ?>
    <h1><?= htmlspecialchars($car->typ) ?>: <?= htmlspecialchars($car->model) ?></h1>
    
    <div class="car-details">
        <p><strong>ID:</strong> <?= htmlspecialchars($car->id) ?></p>
        <p><strong>Typ:</strong> <?= htmlspecialchars($car->typ) ?></p>
        <p><strong>Rok:</strong> <?= htmlspecialchars($car->rok) ?></p>
    </div>

    <ul class="action-list">
        <li> <a href="<?= $router->generatePath('car-index') ?>">Powrót do listy</a></li>
        <li><a href="<?= $router->generatePath('car-edit', ['id'=> $car->id]) ?>">Edytuj ten samochód</a></li>
    </ul>
<?php $main = ob_get_clean();

// Dołączamy szablon bazowy
include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';