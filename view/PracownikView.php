<?php
require_once 'View.php';

class PracownikView extends View {
    
    public function widok_zbiorczy() {
        $this->render('pracownik_tabela');
    }

    public function edytuj_przygotuj() {
        $this->render('pracownik_edytuj');
    }

    public function usun_przygotuj() {
        $this->render('pracownik_usun');
    }
}
?>