<?php 
// sprawdzenie czy edytujemy nowy wpis
$isEdit = ($dane !== null); 
$akcjaUrl = $isEdit ? 'index.php?akcja=edytuj' : 'index.php?akcja=dodaj';
?>

<h2><?= $isEdit ? 'Edycja danych nieruchomości' : 'Nowa nieruchomość' ?></h2>

<form method="POST" action="<?= $akcjaUrl ?>">
    <?php if($isEdit): ?>
        <!-- Ukryte ID przy edycji -->
        <input type="hidden" name="IdNieruchomosci" value="<?= $dane['IdNieruchomosci'] ?>">
    <?php endif; ?>

    <fieldset>
        <legend>Dane nieruchomości</legend>
        
        <label>Nazwa oferty:</label><br>
        <input type="text" name="NazwaOferty" value="<?= $isEdit ? htmlspecialchars($dane['NazwaOferty']) : '' ?>" required><br><br>

        <label>Cena [PLN]:</label><br>
        <input type="number" step="0.01" name="Cena" value="<?= $isEdit ? floatval($dane['Cena']) : '' ?>" required><br><br>

        <label>Powierzchnia [m2]:</label><br>
        <input type="number" step="0.01" name="Powierzchnia" value="<?= $isEdit ? floatval($dane['Powierzchnia']) : '' ?>" required><br><br>

        <label>Kategoria:</label><br>
        <select name="IdKategorii" required>
            <option value="">-- Wybierz kategorię --</option>
            <?php foreach($kategorie as $kat): ?>
                <option value="<?= $kat['IdKategorii'] ?>" 
                    <?= ($isEdit && $dane['IdKategorii'] == $kat['IdKategorii']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kat['Nazwa']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Opis:</label><br>
        <textarea name="OpisOferty" rows="4" cols="50"><?= $isEdit ? htmlspecialchars($dane['OpisOferty']) : '' ?></textarea><br><br>

        <?php if($isEdit): ?>
            <!-- Opcja na dodatkowe punkty (Zapisz jako nowy) -->
            <label>
                <input type="checkbox" name="zapisz_jako_nowy" value="1"> 
                <b>Zapisz jako nowy wiersz</b>
            </label><br><br>
        <?php endif; ?>
    </fieldset>
    <br>
    <button type="submit" class="btn btn-primary">Zapisz</button>
    <a href="index.php?akcja=lista">Anuluj</a>
</form>