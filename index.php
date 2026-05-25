<?php
require_once 'controller/NieruchomoscController.php';

$kontroler = new NieruchomoscController();

$akcja = isset($_GET['akcja']) ? $_GET['akcja'] : 'lista';

switch ($akcja) {
    case 'dodaj':
        $kontroler->dodaj();
        break;
    case 'edytuj_przygotuj':
        $kontroler->edytuj_przygotuj();
        break;
    case 'edytuj':
        $kontroler->edytuj();
        break;
    case 'usun_przygotuj':
        $kontroler->usun_przygotuj();
        break;
    case 'usun':
        $kontroler->usun();
        break;
    case 'lista':
    default:
        $kontroler->widok_zbiorczy();
        break;
}
?>