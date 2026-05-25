<?php
namespace App\Model;

use PDO;

class NieruchomoscModel extends Model {
    
    public function pobierzWszystkie() {
        $sql = "SELECT n.IdNieruchomosci, k.Nazwa AS Kategoria, n.NazwaOferty, n.Cena, n.Powierzchnia, n.StatusOferty 
                FROM Nieruchomosci n 
                JOIN Kategoria k ON n.IdKategorii = k.IdKategorii";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pobierzKategorie() {
        $stmt = $this->pdo->query("SELECT IdKategorii, Nazwa FROM Kategoria");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pobierzAdresy() {
        $stmt = $this->pdo->query("SELECT IdAdresu, Ulica, NumerDomu FROM Adresy");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pobierzPracownikow() {
        $stmt = $this->pdo->query("SELECT IdPracownika, Imie, Nazwisko FROM Pracownicy");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pobierzPojedyncza($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Nieruchomosci WHERE IdNieruchomosci = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function dodaj($idKategorii, $idAdresu, $idPracownika, $nazwa, $cena, $opis, $powierzchnia, $status) {
        $stmt = $this->pdo->prepare("EXEC dbo.Nieruchomosci_Wstaw @IdKategorii = :kat, @IdAdresu = :adr, @IdPracownika = :pra, @NazwaOferty = :naz, @Cena = :cen, @OpisOferty = :opi, @Powierzchnia = :pow, @StatusOferty = :sta");
        $stmt->execute([
            'kat' => $idKategorii, 
            'adr' => $idAdresu, 
            'pra' => $idPracownika, 
            'naz' => $nazwa, 
            'cen' => $cena, 
            'opi' => $opis, 
            'pow' => $powierzchnia, 
            'sta' => $status
        ]);
    }

    public function edytuj($id, $idKategorii, $idAdresu, $idPracownika, $nazwa, $cena, $opis, $powierzchnia, $status) {
        $stmt = $this->pdo->prepare("EXEC dbo.Nieruchomosci_Modyfikuj @IdNieruchomosci = :id, @IdKategorii = :kat, @IdAdresu = :adr, @IdPracownika = :pra, @NazwaOferty = :naz, @Cena = :cen, @OpisOferty = :opi, @Powierzchnia = :pow, @StatusOferty = :sta");
        $stmt->execute([
            'id' => $id, 
            'kat' => $idKategorii, 
            'adr' => $idAdresu, 
            'pra' => $idPracownika, 
            'naz' => $nazwa, 
            'cen' => $cena, 
            'opi' => $opis, 
            'pow' => $powierzchnia, 
            'sta' => $status
        ]);
    }

    public function usun($id) {
        $stmt = $this->pdo->prepare("EXEC dbo.Nieruchomosci_Usun @IdNieruchomosci = :id");
        $stmt->execute(['id' => $id]);
    }
}
?>