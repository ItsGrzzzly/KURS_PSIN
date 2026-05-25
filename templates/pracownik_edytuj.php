<h2>Edycja danych</h2>
        
<form method="POST" action="index.php?akcja=edytuj">
    <input type="hidden" name="id" value="<?php echo $pracownik['IdPracownika']; ?>">

    ID Pracownika (Tylko do odczytu):<br>
    <input type="text" value="<?php echo $pracownik['IdPracownika']; ?>" readonly style="background-color: #eee;"><br><br>

    Imię:<br>
    <input type="text" name="imie" value="<?php echo htmlspecialchars($pracownik['Imie']); ?>" required><br><br>

    Nazwisko:<br>
    <input type="text" name="nazwisko" value="<?php echo htmlspecialchars($pracownik['Nazwisko']); ?>" required><br><br>

    Telefon:<br>
    <input type="text" name="telefon" value="<?php echo htmlspecialchars($pracownik['NumerTelefonu']); ?>"><br><br>

    PESEL:<br>
    <input type="text" name="pesel" value="<?php echo htmlspecialchars($pracownik['Pesel']); ?>"><br><br>

    <button type="submit" class="przycisk-edycja">Zapisz zmiany</button>
    <a href="index.php" class="przycisk-anuluj">Powrót</a>
</form>