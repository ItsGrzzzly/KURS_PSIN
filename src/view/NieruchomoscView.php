<?php
namespace App\View;

class NieruchomoscView extends View {
    
    public function renderLista($dane) {
        $this->renderHeader();
        require __DIR__ . '/../../templates/nieruchomosc_tabela.php';
        $this->renderFooter();
    }

    public function renderEdytuj($kategorie, $adresy, $pracownicy, $daneNieruchomosci) {
        $this->renderHeader();
        require __DIR__ . '/../../templates/nieruchomosc_edytuj.php';
        $this->renderFooter();
    }

    public function renderUsun($id) {
        $this->renderHeader();
        require __DIR__ . '/../../templates/nieruchomosc_usun.php';
        $this->renderFooter();
    }
}
?>