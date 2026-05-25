<?php
$idKategorii = '';
$idAdresu = '';
$idPracownika = '';
$nazwa = '';
$cena = '';
$opis = '';
$powierzchnia = '';
$status = 'Aktywne';

if (isset($daneNieruchomosci['IdKategorii'])) {
    $idKategorii = $daneNieruchomosci['IdKategorii'];
}
if (isset($daneNieruchomosci['IdAdresu'])) {
    $idAdresu = $daneNieruchomosci['IdAdresu'];
}
if (isset($daneNieruchomosci['IdPracownika'])) {
    $idPracownika = $daneNieruchomosci['IdPracownika'];
}
if (isset($daneNieruchomosci['NazwaOferty'])) {
    $nazwa = $daneNieruchomosci['NazwaOferty'];
}
if (isset($daneNieruchomosci['Cena'])) {
    $cena = $daneNieruchomosci['Cena'];
}
if (isset($daneNieruchomosci['OpisOferty'])) {
    $opis = $daneNieruchomosci['OpisOferty'];
}
if (isset($daneNieruchomosci['Powierzchnia'])) {
    $powierzchnia = $daneNieruchomosci['Powierzchnia'];
}
if (isset($daneNieruchomosci['StatusOferty'])) {
    $status = $daneNieruchomosci['StatusOferty'];
}
?>
<h2>Formularz</h2>
<form method="POST" action="">
    <label>Kategoria:</label><br>
    <select name="IdKategorii">
        <?php foreach ($kategorie as $kat): ?>
            <option value="<?php echo $kat['IdKategorii']; ?>" <?php if ($kat['IdKategorii'] == $idKategorii) echo 'selected'; ?>>
                <?php echo $kat['Nazwa']; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Adres:</label><br>
    <select name="IdAdresu">
        <?php foreach ($adresy as $adr): ?>
            <option value="<?php echo $adr['IdAdresu']; ?>" <?php if ($adr['IdAdresu'] == $idAdresu) echo 'selected'; ?>>
                <?php echo $adr['Ulica'] . ' ' . $adr['NumerDomu']; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Pracownik:</label><br>
    <select name="IdPracownika">
        <?php foreach ($pracownicy as $pra): ?>
            <option value="<?php echo $pra['IdPracownika']; ?>" <?php if ($pra['IdPracownika'] == $idPracownika) echo 'selected'; ?>>
                <?php echo $pra['Imie'] . ' ' . $pra['Nazwisko']; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Nazwa oferty:</label><br>
    <input type="text" name="NazwaOferty" value="<?php echo $nazwa; ?>"><br><br>

    <label>Cena:</label><br>
    <input type="text" name="Cena" value="<?php echo $cena; ?>"><br><br>

    <label>Opis oferty:</label><br>
    <textarea name="OpisOferty" rows="3"><?php echo $opis; ?></textarea><br><br>

    <label>Powierzchnia:</label><br>
    <input type="text" name="Powierzchnia" value="<?php echo $powierzchnia; ?>"><br><br>

    <label>Status:</label><br>
    <input type="text" name="StatusOferty" value="<?php echo $status; ?>"><br><br>

    <input type="submit" value="Zapisz">
</form>
<br>
<a href="index.php">Wroc</a>