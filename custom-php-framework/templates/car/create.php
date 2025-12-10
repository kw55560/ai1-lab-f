<?php
/** @var \App\Model\Car $car */ // Klasa jest pusta, używana tylko do inicjalizacji pól
/** @var \App\Service\Router $router */

$title = 'Dodaj Nowy Samochód';
$bodyClass = "edit";

ob_start(); ?>
    <h1>Dodaj Nowy Samochód</h1>
    
    <form action="<?= $router->generatePath('car-create') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . 'form.php'; ?>
        <input type="hidden" name="action" value="car-create">
    </form>

    <a href="<?= $router->generatePath('car-index') ?>">Powrót do listy</a>

<?php $main = ob_get_clean();

// Dołączamy szablon bazowy
include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';