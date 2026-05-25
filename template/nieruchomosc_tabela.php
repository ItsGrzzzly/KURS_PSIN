<h2>Oferty Nieruchomości</h2>
<a href="index.php?akcja=dodaj" class="btn btn-primary">+ Nowa nieruchomość</a>
<br><br>

<table class="table" border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kategoria</th>
            <th>Nazwa Oferty</th>
            <th>Cena [PLN]</th>
            <th>Powierzchnia [m2]</th>
            <th>Akcje</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($nieruchomosci as $n): ?>
        <tr>
            <td><?= $n['IdNieruchomosci'] ?></td>
            <td><b><?= $n['KategoriaNazwa'] ?></b></td>
            <td><?= htmlspecialchars($n['NazwaOferty']) ?></td>
            <td><?= $n['Cena'] ?></td>
            <td><?= $n['Powierzchnia'] ?></td>
            <td>
                <a href="index.php?akcja=edytuj_przygotuj&id=<?= $n['IdNieruchomosci'] ?>" class="btn">Edytuj</a>
                <a href="index.php?akcja=usun_przygotuj&id=<?= $n['IdNieruchomosci'] ?>" class="btn">Usuń</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>