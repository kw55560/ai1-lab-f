<?php
/**
 * Strona tworzenia nowego modelu.
 *
 * @var ?\App\Model\ModelItem $item   Obiekt modelu, który ma być użyty do wypełnienia formularza (może być null/pusty przy tworzeniu).
 * @var \App\Service\Router $router   Usługa routingu do generowania adresów URL.
 */

// Ustawienia dla głównego szablonu
$title     = 'MODEL – utwórz';
$bodyClass = 'model-create';

// Rozpoczęcie buforowania wyjścia (Output Buffering)
ob_start();
?>

<main class="content-wrapper">
    <h1>Utwórz MODEL</h1>

    <form
        action="<?= $router->generatePath('model-create') ?>"
        method="post"
        class="edit-form"
    >
        <input type="hidden" name="action" value="model-create">

        <?php include __DIR__ . '/_form.html.php'; ?>

        </form>

    <div class="action-bar">
        <a href="<?= $router->generatePath('model-index') ?>" class="button button-secondary">
            Powrót do listy
        </a>
    </div>
</main>

<?php
// Zakończenie buforowania i zapisanie zawartości do zmiennej $main
$main = ob_get_clean();

// Dołączenie głównego szablonu
include __DIR__ . '/../base.html.php';