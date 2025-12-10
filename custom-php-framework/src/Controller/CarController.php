<?php

namespace App\Controller; 

use App\Model\Car; 
use App\Service\Templating; 
use App\Service\Router; // Importujemy Router dla przekierowań

class CarController
{
    private Templating $templating; 
    private Router $router;

    // Konstruktor musi przyjąć Templating i Router
    public function __construct(Templating $templating, Router $router)
    {
        $this->templating = $templating;
        $this->router = $router;
    }

    public function indexAction(): string
    {
        // Wymagane dla zrzutu ekranu kodu listy
        $cars = Car::findAll(); // Zwraca tablicę obiektów Car

        return $this->templating->render('car/index.php', [
            'cars' => $cars,
            'title' => 'Lista Samochodów',
        ]);
    }

    public function showAction(int $id): string
    {
        // Wymagane dla zrzutu ekranu kodu podglądu
        $car = Car::find($id); // Używamy poprawnej metody: Car::find()

        if (!$car) {
            return $this->templating->render('404.php', ['title' => 'Nie znaleziono']);
        }

        return $this->templating->render('car/show.php', [
            'car' => $car,
            'title' => 'Szczegóły Samochodu: ' . $car->getModel(), // Używamy getModel()
        ]);
    }

    public function createAction(): string
    {
        // Wymagane dla zrzutu ekranu kodu tworzenia
        $car = new Car();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Wypełniamy obiekt danymi z POST, używając metody fill
            $car->fill($_POST); 

            // Walidacja (używamy getterów)
            if (empty($car->getTyp())) {
                $errors['typ'] = 'Typ jest wymagany.';
            }
            if ($car->getRok() < 1900 || $car->getRok() > date('Y') + 1) {
                $errors['rok'] = 'Niepoprawny rok.';
            }

            if (empty($errors)) {
                $car->save(); // Używamy metody instancyjnej save()
                header('Location: ' . $this->router->generatePath('car-index')); // Używamy Routera
                exit();
            }
        }

        return $this->templating->render('car/create.php', [
            'car' => $car,
            'errors' => $errors,
            'title' => 'Dodaj Nowy Samochód',
        ]);
    }

    public function editAction(int $id): string
    {
        // Wymagane dla zrzutu ekranu kodu edycji
        $car = Car::find($id); // Używamy poprawnej metody: Car::find()

        if (!$car) {
            return $this->templating->render('404.php', ['title' => 'Nie znaleziono']);
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Wypełniamy obiekt danymi z POST
            $car->fill($_POST);

            // Walidacja (używamy getterów)
            if (empty($car->getTyp())) {
                $errors['typ'] = 'Typ jest wymagany.';
            }
            if ($car->getRok() < 1900 || $car->getRok() > date('Y') + 1) {
                $errors['rok'] = 'Niepoprawny rok.';
            }

            if (empty($errors)) {
                $car->save(); // Używamy metody instancyjnej save()
                header('Location: ' . $this->router->generatePath('car-show', ['id' => $car->getId()]));
                exit();
            }
        }

        return $this->templating->render('car/edit.php', [
            'car' => $car,
            'errors' => $errors,
            'title' => 'Edytuj Samochód: ' . $car->getModel(),
        ]);
    }

    public function deleteAction(int $id): string
    {
        // Wymagane dla zrzutu ekranu kodu kasowania
        $car = Car::find($id); // Używamy poprawnej metody: Car::find()

        if (!$car) {
            return $this->templating->render('404.php', ['title' => 'Nie znaleziono']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $car->delete(); // Używamy metody instancyjnej delete()
            header('Location: ' . $this->router->generatePath('car-index'));
            exit();
        }

        return $this->templating->render('car/delete.php', [
            'car' => $car,
            'title' => 'Usuń Samochód: ' . $car->getModel(),
        ]);
    }
}