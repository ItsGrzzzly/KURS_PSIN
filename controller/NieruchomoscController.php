<?php
require_once 'Controller.php';
require_once 'model/NieruchomoscModel.php';
require_once 'view/NieruchomoscView.php';

class NieruchomoscController extends Controller {

    private $model;
    private $view;

    public function __construct() {
        $this->model = new NieruchomoscModel();
        $this->view = new NieruchomoscView();
    }

    public function widok_zbiorczy() {
        $nieruchomosci = $this->model->pobierzWszystkie();
        $this->view->set('nieruchomosci', $nieruchomosci);
        $this->view->render('nieruchomosc_tabela');
    }

    public function dodaj() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->dodaj($_POST);
            header("Location: index.php?akcja=lista");
            exit();
        } else {
            // pobieranie kategorii do wypelnienia listy select
            $kategorie = $this->model->pobierzKategorie();
            $this->view->set('kategorie', $kategorie);
            $this->view->set('dane', null);
            $this->view->render('nieruchomosc_edytuj');
        }
    }

    public function edytuj_przygotuj() {
        $id = $_GET['id'];
        $nieruchomosc = $this->model->pobierzPoId($id);
        $kategorie = $this->model->pobierzKategorie();
        
        $this->view->set('dane', $nieruchomosc);
        $this->view->set('kategorie', $kategorie);
        $this->view->render('nieruchomosc_edytuj');
    }

    public function edytuj() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // sprawdzenie czy zaznaczone pole "Zapisz jako nowy"
            if (isset($_POST['zapisz_jako_nowy']) && $_POST['zapisz_jako_nowy'] == '1') {
                $this->model->dodaj($_POST);
            } else {
                $this->model->edytuj($_POST);
            }
            header("Location: index.php?akcja=lista");
            exit();
        }
    }

    public function usun_przygotuj() {
        $id = $_GET['id'];
        $nieruchomosc = $this->model->pobierzPoId($id);
        $this->view->set('dane', $nieruchomosc);
        $this->view->render('nieruchomosc_usun');
    }

    public function usun() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->usun($_POST['IdNieruchomosci']);
            header("Location: index.php?akcja=lista");
            exit();
        }
    }
}
?>