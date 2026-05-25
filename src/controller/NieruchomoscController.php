<?php
namespace App\Controller;

use App\Model\NieruchomoscModel;
use App\View\NieruchomoscView;

class NieruchomoscController extends Controller {
    private $model;
    private $view;

    public function __construct() {
        $this->model = new NieruchomoscModel();
        $this->view = new NieruchomoscView();
    }

    public function obsluzZadanie() {
        $akcja = 'lista';
        if (isset($_GET['akcja'])) {
            $akcja = $_GET['akcja'];
        }

        if ($akcja === 'lista') {
            $dane = $this->model->pobierzWszystkie();
            $this->view->renderLista($dane);
        } 
        elseif ($akcja === 'dodaj') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->model->dodaj($_POST['IdKategorii'], $_POST['IdAdresu'], $_POST['IdPracownika'], $_POST['NazwaOferty'], $_POST['Cena'], $_POST['OpisOferty'], $_POST['Powierzchnia'], $_POST['StatusOferty']);
                header("Location: index.php");
                exit;
            }
            $kategorie = $this->model->pobierzKategorie();
            $adresy = $this->model->pobierzAdresy();
            $pracownicy = $this->model->pobierzPracownikow();
            $pusteDane = array();
            $this->view->renderEdytuj($kategorie, $adresy, $pracownicy, $pusteDane);
        } 
        elseif ($akcja === 'edytuj') {
            $id = $_GET['id'];
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->model->edytuj($id, $_POST['IdKategorii'], $_POST['IdAdresu'], $_POST['IdPracownika'], $_POST['NazwaOferty'], $_POST['Cena'], $_POST['OpisOferty'], $_POST['Powierzchnia'], $_POST['StatusOferty']);
                header("Location: index.php");
                exit;
            }
            $kategorie = $this->model->pobierzKategorie();
            $adresy = $this->model->pobierzAdresy();
            $pracownicy = $this->model->pobierzPracownikow();
            $daneNieruchomosci = $this->model->pobierzPojedyncza($id);
            $this->view->renderEdytuj($kategorie, $adresy, $pracownicy, $daneNieruchomosci);
        } 
        elseif ($akcja === 'usun') {
            $id = $_GET['id'];
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (isset($_POST['tak'])) {
                    $this->model->usun($id);
                }
                header("Location: index.php");
                exit;
            }
            $this->view->renderUsun($id);
        }
    }
}
?>