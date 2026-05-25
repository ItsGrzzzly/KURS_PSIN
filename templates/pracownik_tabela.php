<h1>Lista Pracowników</h1>

<?php if ($komunikat != "") { ?>
    <div class="komunikat"><?php echo htmlspecialchars($komunikat); ?></div>
<?php } ?>

<div style="margin-bottom: 20px;">
    <form method="GET" action="index.php" style="display:inline;">
        Szukaj nazwiska: 
        <input type="text" name="szukaj" value="<?php echo htmlspecialchars($szukaj); ?>">
        <button type="submit" class="przycisk">Szukaj</button>
        <a href="index.php" class="przycisk-anuluj">Resetuj</a>
    </form>
    <button onclick="document.getElementById('formularz_dodawania').style.display='block'" class="przycisk" style="float:right;">Nowy pracownik</button>
</div>

<table>
    <tr>
        <th>Zdjęcie</th>
        <th><a href="index.php?sort=IdPracownika&szukaj=<?php echo $szukaj; ?>">ID</a></th>
        <th><a href="index.php?sort=Imie&szukaj=<?php echo $szukaj; ?>">Imię</a></th>
        <th><a href="index.php?sort=Nazwisko&szukaj=<?php echo $szukaj; ?>">Nazwisko</a></th>
        <th><a href="index.php?sort=NumerTelefonu&szukaj=<?php echo $szukaj; ?>">Telefon</a></th>
        <th>PESEL</th>
        <th>Akcje</th>
    </tr>
    <?php foreach ($pracownicy as $osoba) { ?>
    <tr>
        <td>
            <?php if ($osoba['Zdjecie'] != "") { ?>
                <img src="<?php echo $osoba['Zdjecie']; ?>" width="50" class="miniatura">
            <?php } else { ?>
                Brak
            <?php } ?>
        </td>
        <td><?php echo $osoba['IdPracownika']; ?></td>
        <td><?php echo htmlspecialchars($osoba['Imie']); ?></td>
        <td><?php echo htmlspecialchars($osoba['Nazwisko']); ?></td>
        <td><?php echo htmlspecialchars($osoba['NumerTelefonu']); ?></td>
        <td><?php echo htmlspecialchars($osoba['Pesel']); ?></td>
        <td>
            <a href="index.php?akcja=edytuj_przygotuj&id=<?php echo $osoba['IdPracownika']; ?>" class="przycisk-edycja">Edytuj</a>
            <a href="index.php?akcja=usun_przygotuj&id=<?php echo $osoba['IdPracownika']; ?>" class="przycisk-usun">Usuń</a>
        </td>
    </tr>
    <?php } ?>
</table>

<div id="formularz_dodawania" style="display:none; margin-top: 30px; border-top: 1px solid #ccc; padding-top: 20px;">
    <h2>Dodaj pracownika</h2>
    <form method="POST" action="index.php?akcja=dodaj" enctype="multipart/form-data">
        Imię: <br><input type="text" name="imie" required><br><br>
        Nazwisko: <br><input type="text" name="nazwisko" required><br><br>
        Telefon (9 cyfr): <br><input type="text" name="telefon" maxlength="9" required><br><br>
        PESEL (11 cyfr): <br><input type="text" name="pesel" maxlength="11" required><br><br>
        Zdjęcie (JPG/PNG): <br><input type="file" name="zdjecie"><br><br>
        <button type="submit" class="przycisk">Zapisz</button>
        <button type="button" onclick="document.getElementById('formularz_dodawania').style.display='none'" class="przycisk-anuluj">Anuluj</button>
    </form>
</div>