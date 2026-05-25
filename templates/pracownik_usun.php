<h2>Potwierdzenie usunięcia</h2>
        
<p style="background-color: #f8d7da; padding: 15px; color: #721c24;">
    Czy na pewno chcesz usunąć pracownika o ID: <?php echo $id; ?>?
</p>

<form method="POST" action="index.php?akcja=usun">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <button type="submit" class="przycisk-usun">Tak, usuń</button>
    <a href="index.php" class="przycisk-anuluj">Anuluj</a>
</form>