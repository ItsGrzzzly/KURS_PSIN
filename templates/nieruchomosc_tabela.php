<h2>Lista Nieruchomosci</h2>
<a href="index.php?akcja=dodaj">Dodaj nowa oferte</a>
<br><br>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Kategoria</th>
        <th>Nazwa Oferty</th>
        <th>Cena</th>
        <th>Powierzchnia</th>
        <th>Status</th>
        <th>Akcje</th>
    </tr>
    <?php foreach ($dane as $wiersz): ?>
    <tr>
        <td><?php echo $wiersz['IdNieruchomosci']; ?></td>
        <td><?php echo $wiersz['Kategoria']; ?></td>
        <td><?php echo $wiersz['NazwaOferty']; ?></td>
        <td><?php echo $wiersz['Cena']; ?></td>
        <td><?php echo $wiersz['Powierzchnia']; ?></td>
        <td><?php echo $wiersz['StatusOferty']; ?></td>
        <td>
            <a href="index.php?akcja=edytuj&id=<?php echo $wiersz['IdNieruchomosci']; ?>">Edytuj</a>
            <a href="index.php?akcja=usun&id=<?php echo $wiersz['IdNieruchomosci']; ?>">Usun</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>