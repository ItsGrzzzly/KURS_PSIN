<?php
require_once 'Model.php';

class PracownikModel extends Model {
    
    public function select_all($szukaj = "", $sortuj = "IdPracownika") {
        $dozwolone_kolumny = ['IdPracownika', 'Imie', 'Nazwisko', 'NumerTelefonu'];
        if (!in_array($sortuj, $dozwolone_kolumny)) {
            $sortuj = 'IdPracownika';
        }

        $sql = "SELECT * FROM Pracownicy WHERE Nazwisko LIKE ? ORDER BY " . $sortuj . " ASC";
        $zapytanie = $this->pdo->prepare($sql);
        $zapytanie->execute(['%' . $szukaj . '%']);
        return $zapytanie->fetchAll(PDO::FETCH_ASSOC);
    }

    public function select_id($id) {
        $sql = "SELECT * FROM Pracownicy WHERE IdPracownika = ?";
        $zapytanie = $this->pdo->prepare($sql);
        $zapytanie->execute([$id]);
        return $zapytanie->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($imie, $nazwisko, $telefon, $pesel, $zdjecie) {
        $sql = "INSERT INTO Pracownicy (Imie, Nazwisko, NumerTelefonu, Pesel, Zdjecie) VALUES (?, ?, ?, ?, ?)";
        $zapytanie = $this->pdo->prepare($sql);
        return $zapytanie->execute([$imie, $nazwisko, $telefon, $pesel, $zdjecie]);
    }

    public function update($id, $imie, $nazwisko, $telefon, $pesel) {
        $sql = "UPDATE Pracownicy SET Imie=?, Nazwisko=?, NumerTelefonu=?, Pesel=? WHERE IdPracownika=?";
        $zapytanie = $this->pdo->prepare($sql);
        return $zapytanie->execute([$imie, $nazwisko, $telefon, $pesel, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM Pracownicy WHERE IdPracownika=?";
        $zapytanie = $this->pdo->prepare($sql);
        return $zapytanie->execute([$id]);
    }
}
?>