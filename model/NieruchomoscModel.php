<?php
require_once 'Model.php';

class NieruchomoscModel extends Model {

    public function pobierzWszystkie() {
        // wywolanie procedury
        $stmt = $this->pdo->query("EXEC sp_Nieruchomosci_GetAll");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pobierzKategorie() {
        // pobranie kategorii do selecta
        $stmt = $this->pdo->query("EXEC sp_Kategoria_GetAll");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pobierzPoId($id) {
        $stmt = $this->pdo->prepare("EXEC sp_Nieruchomosci_GetById @Id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function dodaj($dane) {
        $stmt = $this->pdo->prepare("EXEC sp_Nieruchomosci_Insert 
            @IdKategorii = :kategoria, 
            @NazwaOferty = :nazwa, 
            @Cena = :cena, 
            @OpisOferty = :opis, 
            @Powierzchnia = :powierzchnia");
            
        $stmt->bindParam(':kategoria', $dane['IdKategorii'], PDO::PARAM_INT);
        $stmt->bindParam(':nazwa', $dane['NazwaOferty'], PDO::PARAM_STR);
        $stmt->bindParam(':cena', $dane['Cena'], PDO::PARAM_STR);
        $stmt->bindParam(':opis', $dane['OpisOferty'], PDO::PARAM_STR);
        $stmt->bindParam(':powierzchnia', $dane['Powierzchnia'], PDO::PARAM_STR);
        
        return $stmt->execute();
    }

    public function edytuj($dane) {
        $stmt = $this->pdo->prepare("EXEC sp_Nieruchomosci_Update 
            @IdNieruchomosci = :id,
            @IdKategorii = :kategoria, 
            @NazwaOferty = :nazwa, 
            @Cena = :cena, 
            @OpisOferty = :opis, 
            @Powierzchnia = :powierzchnia");
            
        $stmt->bindParam(':id', $dane['IdNieruchomosci'], PDO::PARAM_INT);
        $stmt->bindParam(':kategoria', $dane['IdKategorii'], PDO::PARAM_INT);
        $stmt->bindParam(':nazwa', $dane['NazwaOferty'], PDO::PARAM_STR);
        $stmt->bindParam(':cena', $dane['Cena'], PDO::PARAM_STR);
        $stmt->bindParam(':opis', $dane['OpisOferty'], PDO::PARAM_STR);
        $stmt->bindParam(':powierzchnia', $dane['Powierzchnia'], PDO::PARAM_STR);
        
        return $stmt->execute();
    }

    public function usun($id) {
        $stmt = $this->pdo->prepare("EXEC sp_Nieruchomosci_Delete @Id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>