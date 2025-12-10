<?php
/**
 * Szablon strony wyświetlającej szczegóły pojedynczego modelu.
 *
 * @var \App\Model\ModelItem $item   Obiekt modelu do wyświetlenia.
 * @var \App\Service\Router $router   Usługa routingu do generowania adresów URL.
 */

// Ustawienia dla głównego szablonu
$title     = 'MODEL – szczegóły: ' . htmlspecialchars($item->getModel());
$bodyClass = 'model-show'; // Zmiana 'show' na bardziej szczegółową 'model-show'

// Rozpoczęcie buforowania wyjścia (Output Buffering)
ob_start();
?>

<main class="content-wrapper">
    <h1><?= htmlspecialchars($item->getModel()) ?> <span class="text-muted">(ID: <?= (int)$item->getId() ?>)</span></h1>

    <dl class="data-details-list">
        <dt>TYP</dt>
        <dd><?= htmlspecialchars($item->getTyp()) ?></dd>

        <dt>ROK</dt>
        <dd><?= (int)$item->getRok() ?></dd>

        <dt>MODEL</dt>
        <dd><?= htmlspecialchars($item->getModel()) ?></dd>
    </dl>

    <div class="action-bar">
        <a
            href="<?= $router->generatePath('model-edit', ['id' => $item->getId()]) ?>"
            class="button button-primary"
        >
            Edytuj
        </a>
        <a
            href="<?= $router->generatePath('model-index') ?>"
            class="button button-secondary"
        >
            Powrót do listy
        </a>
    </div>
</main>

<?php
// Zakończenie buforowania i zapisanie zawartości do zmiennej $main
$main = ob_get_clean();

// Dołączenie głównego szablonu
include __DIR__ . '/../base.html.php';