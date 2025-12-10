<?php
/**
 * Szablon strony wyświetlającej listę wszystkich modeli.
 *
 * @var \App\Model\ModelItem[] $items   Tablica obiektów modeli do wyświetlenia.
 * @var \App\Service\Router $router   Usługa routingu do generowania adresów URL.
 */

// Ustawienia dla głównego szablonu
$title     = 'MODEL – lista';
$bodyClass = 'model-index'; // Zmiana 'index' na bardziej szczegółową 'model-index'

// Rozpoczęcie buforowania wyjścia (Output Buffering)
ob_start();
?>

<main class="content-wrapper">
    <h1>MODEL – lista</h1>

    <div class="action-bar top-actions">
        <a href="<?= $router->generatePath('model-create') ?>" class="button button-primary">
            + Dodaj nowy
        </a>
    </div>

    <?php if (empty($items)): ?>
        <p class="empty-list-message">Brak dostępnych modeli do wyświetlenia.</p>
    <?php else: ?>
        <ul class="item-list model-list">
            <?php foreach ($items as $item): ?>
                <li class="item-card">
                    <div class="item-header">
                        <h3 class="item-title"><?= htmlspecialchars($item->getModel()) ?></h3>
                        <div class="item-subtitle">
                            (Typ: <?= htmlspecialchars($item->getTyp()) ?>, Rok: <?= (int)$item->getRok() ?>)
                        </div>
                    </div>

                    <div class="item-actions">
                        <a
                            href="<?= $router->generatePath('model-show', ['id' => $item->getId()]) ?>"
                            class="button button-info button-small"
                        >
                            Szczegóły
                        </a>
                        <a
                            href="<?= $router->generatePath('model-edit', ['id' => $item->getId()]) ?>"
                            class="button button-secondary button-small"
                        >
                            Edytuj
                        </a>
                        <a
                            href="<?= $router->generatePath('model-delete', ['id' => $item->getId()]) ?>"
                            class="button button-danger button-small"
                            onclick="return confirm('Czy na pewno chcesz usunąć model <?= addslashes($item->getModel()) ?>?')"
                        >
                            Usuń
                        </a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</main>

<?php
// Zakończenie buforowania i zapisanie zawartości do zmiennej $main
$main = ob_get_clean();

// Dołączenie głównego szablonu
include __DIR__ . '/../base.html.php';