<?php
    /** @var $car ?\App\Model\Car */
    /** @var $errors array */
?>

<div class="form-group">
    <label for="typ">Typ</label>
    <input type="text" id="typ" name="typ" 
           value="<?= htmlspecialchars($car->typ ?? '') ?>" 
           required>
    <?php if (isset($errors['typ'])): ?>
        <span class="error" style="color: red;"><?= htmlspecialchars($errors['typ']) ?></span>
    <?php endif; ?>
</div>

<div class="form-group">
    <label for="rok">Rok</label>
    <input type="number" id="rok" name="rok" 
           value="<?= htmlspecialchars($car->rok ?? '') ?>" 
           required>
    <?php if (isset($errors['rok'])): ?>
        <span class="error" style="color: red;"><?= htmlspecialchars($errors['rok']) ?></span>
    <?php endif; ?>
</div>

<div class="form-group">
    <label for="model">Model</label>
    <input type="text" id="model" name="model" 
           value="<?= htmlspecialchars($car->model ?? '') ?>" 
           required>
</div>

<div class="form-group">
    <label></label>
    <input type="submit" value="<?= isset($car->id) ? 'Zapisz zmiany' : 'Utwórz' ?>">
</div>

<a href="<?= $router->generatePath('car-index') ?>">Powrót do listy</a>