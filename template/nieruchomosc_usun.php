<h2>Usuwanie nieruchomości</h2>
<p>Czy na pewno chcesz usunąć ofertę: <b><?= htmlspecialchars($dane['NazwaOferty']) ?></b>?</p>

<form method="POST" action="index.php?akcja=usun">
    <input type="hidden" name="IdNieruchomosci" value="<?= $dane['IdNieruchomosci'] ?>">
    <button type="submit" style="color: red;">Tak, usuń trwale</button>
    <a href="index.php?akcja=lista">Anuluj</a>
</form>