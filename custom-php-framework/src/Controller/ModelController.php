<?php

namespace App\Controller;

use App\Exception\NotFoundException;
use App\Model\ModelItem;
use App\Service\Router;
use App\Service\Templating;

/**
 * Kontroler obsługujący operacje CRUD dla zasobu ModelItem.
 */
class ModelController
{
    /**
     * Akcja wyświetlająca listę wszystkich modeli (Read - List).
     */
    public function indexAction(Templating $templating, Router $router): ?string
    {
        $items = ModelItem::findAll();

        return $templating->render('model/index.html.php', [
            'items'  => $items,
            'router' => $router,
        ]);
    }

    /**
     * Akcja tworzenia nowego modelu (Create).
     *
     * @param array|null $requestData Dane przesłane w zapytaniu (np. POST).
     */
    public function createAction(?array $requestData, Templating $templating, Router $router): ?string
    {
        if ($requestData) {
            // Obsługa przesłania formularza
            $item = ModelItem::fromArray($requestData);
            $item->save();

            // Przekierowanie po zapisie
            $router->redirect($router->generatePath('model-index'));
            return null;
        }

        // Wyświetlenie formularza
        return $templating->render('model/create.html.php', [
            'item'   => new ModelItem(),
            'router' => $router,
        ]);
    }

    /**
     * Akcja edycji istniejącego modelu (Update).
     *
     * @param int $id ID modelu do edycji.
     * @param array|null $requestData Dane przesłane w zapytaniu.
     */
    public function editAction(int $id, ?array $requestData, Templating $templating, Router $router): ?string
    {
        $item = ModelItem::find($id);

        if (! $item) {
            throw new NotFoundException("Missing model with id $id");
        }

        if ($requestData) {
            // Obsługa przesłania formularza
            $item->fill($requestData);
            $item->save();

            // Przekierowanie po zapisie
            $router->redirect($router->generatePath('model-index'));
            return null;
        }

        // Wyświetlenie formularza edycji
        return $templating->render('model/edit.html.php', [
            'item'   => $item,
            'router' => $router,
        ]);
    }

    /**
     * Akcja wyświetlająca szczegóły pojedynczego modelu (Read - Single).
     *
     * @param int $id ID modelu do wyświetlenia.
     */
    public function showAction(int $id, Templating $templating, Router $router): ?string
    {
        $item = ModelItem::find($id);

        if (! $item) {
            throw new NotFoundException("Missing model with id $id");
        }

        return $templating->render('model/show.html.php', [
            'item'   => $item,
            'router' => $router,
        ]);
    }

    /**
     * Akcja usuwania modelu (Delete).
     *
     * @param int $id ID modelu do usunięcia.
     */
    public function deleteAction(int $id, Router $router): ?string
    {
        $item = ModelItem::find($id);

        if ($item) {
            $item->delete();
        }

        // Przekierowanie do listy, niezależnie od tego, czy model istniał
        $router->redirect($router->generatePath('model-index'));
        return null;
    }
}