<?php
/** @var \App\Model\Car $car */
/** @var \App\Service\Router $router */

// Używamy publicznej właściwości $car->model zamiast getSubject()
$title = "Edytuj Samochód: {$car->model} ({$car->id})"; 
$bodyClass = "edit";

ob_start(); ?>
    <h1><?= htmlspecialchars($title) ?></h1>
    
    <form action="<?= $router->generatePath('car-edit', ['id' => $car->id]) ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . 'form.php'; ?> 
        <input type="hidden" name="action" value="car-edit">
        <input type="hidden" name="id" value="<?= $car->id ?>">
    </form>

    <ul class="action-list">
        <li>
            <a href="<?= $router->generatePath('car-index') ?>">Powrót do listy</a>
        </li>
        <li>
            <form action="<?= $router->generatePath('car-delete') ?>" method="post">
                <input type="submit" value="Usuń" onclick="return confirm('Czy na pewno chcesz usunąć ten samochód?')">
                <input type="hidden" name="action" value="car-delete">
                <input type="hidden" name="id" value="<?= $car->id ?>">
            </form>
        </li>
    </ul>

<?php $main = ob_get_clean();

// Dołączamy szablon bazowy
include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';