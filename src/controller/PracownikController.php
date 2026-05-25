<?php
require_once 'Controller.php';

class PracownikController extends Controller {
    private $model;
    private $view;

    public function __construct() {
        $this->model = $this->loadModel('PracownikModel');
        $this->view = $this->loadView('PracownikView');
    }

    public function widok_zbiorczy() {
        $szukaj = isset($_GET['szukaj']) ? $_GET['szukaj'] : "";
        $sortuj = isset($_GET['sort']) ? $_GET['sort'] : "IdPracownika";

        $pracownicy = $this->model->select_all($szukaj, $sortuj);
        
        $this->view->set('pracownicy', $pracownicy);
        $this->view->set('szukaj', $szukaj);
        
        if (isset($_GET['msg'])) {
            $this->view->setKomunikat($_GET['msg']);
        }

        $this->view->widok_zbiorczy();
    }

    public function dodaj() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $imie = $_POST['imie'];
            $nazwisko = $_POST['nazwisko'];
            $telefon = $_POST['telefon'];
            $pesel = $_POST['pesel'];
            $sciezka_zdjecia = "";

            require_once 'Validator.php';
            if (!Validator::walidujPesel($pesel) || !Validator::walidujTelefon($telefon)) {
                header("Location: index.php?msg=Błąd! Niepoprawny PESEL lub telefon.");
                exit();
            }

            
            if (isset($_FILES['zdjecie']) && $_FILES['zdjecie']['error'] == 0) {
                $nazwa_pliku = time() . "_" . basename($_FILES['zdjecie']['name']);
                $cel = 'uploads/' . $nazwa_pliku;
                
                if (move_uploaded_file($_FILES['zdjecie']['tmp_name'], $cel)) {
                    $sciezka_zdjecia = $cel;
                }
            }

            $this->model->insert($imie, $nazwisko, $telefon, $pesel, $sciezka_zdjecia);
            header("Location: index.php?msg=Dodano pracownika");
        }
    }

    public function edytuj_przygotuj() {
        $id = $_GET['id'];
        $pracownik = $this->model->select_id($id);
        $this->view->set('pracownik', $pracownik);
        $this->view->edytuj_przygotuj();
    }

    public function edytuj() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $imie = $_POST['imie'];
            $nazwisko = $_POST['nazwisko'];
            $telefon = $_POST['telefon'];
            $pesel = $_POST['pesel'];

            $this->model->update($id, $imie, $nazwisko, $telefon, $pesel);
            header("Location: index.php?msg=Zaktualizowano pracownika");
        }
    }

    public function usun_przygotuj() {
        $id = $_GET['id'];
        $this->view->set('id', $id);
        $this->view->usun_przygotuj();
    }

    public function usun() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $this->model->delete($id);
            header("Location: index.php?msg=Usunięto pracownika");
        }
    }
}
?>