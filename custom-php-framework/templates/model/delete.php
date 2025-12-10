<?php
/**
 * Szablon potwierdzenia usunięcia samochodu.
 *
 * @var \App\Model\Car $car       Obiekt samochodu do usunięcia.
 * @var \App\Service\Router $router   Usługa routingu do generowania adresów URL.
 */

// Ustawienia dla głównego szablonu (jeśli są potrzebne)
$title = 'Usuń Samochód: ' . htmlspecialchars($car->model);
$bodyClass = 'car-delete';

// Rozpoczęcie buforowania wyjścia
ob_start();
?>

<div class="delete-confirmation-container">
    <h2 class="title-danger">Usuń Samochód: <?= htmlspecialchars($car->model) ?></h2>

    <p class="confirmation-message">
        Czy na pewno chcesz usunąć ten samochód?
        <span class="text-danger">Ta operacja jest nieodwracalna.</span>
    </p>

    <ul class="item-details-list">
        <li><strong>Model:</strong> <?= htmlspecialchars($car->model) ?></li>
        <li><strong>Typ:</strong> <?= htmlspecialchars($car->typ) ?></li>
    </ul>

    <form method="POST" class="delete-form">
        <button type="submit" class="button button-danger">
            Tak, usuń
        </button>

        <a
            href="<?= $router->generatePath('car-show', ['id' => $car->id]) ?>"
            class="button button-secondary"
        >
            Anuluj
        </a>
    </form>
</div>

<?php
// Zakończenie buforowania i zapisanie zawartości do zmiennej $main
$main = ob_get_clean();

// Dołączenie głównego szablonu (zakładając strukturę projektu)
// include __DIR__ . '/../base.html.php';