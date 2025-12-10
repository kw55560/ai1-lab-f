<h2>Usuń Samochód: <?= htmlspecialchars($car->model) ?></h2>

<p>Czy na pewno chcesz usunąć ten samochód?</p>
<ul>
    <li>Model: <?= htmlspecialchars($car->model) ?></li>
    <li>Typ: <?= htmlspecialchars($car->typ) ?></li>
</ul>

<form method="POST">
    <button type="submit" style="background-color: red; color: white;">Tak, usuń</button>
    <a href="/car/show/<?= $car->id ?>">Anuluj</a>
</form>