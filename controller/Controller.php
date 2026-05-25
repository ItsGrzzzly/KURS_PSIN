<?php
abstract class Controller {
    protected function loadModel($nazwa_modelu) {
        require_once "model/" . $nazwa_modelu . ".php";
        return new $nazwa_modelu();
    }

    protected function loadView($nazwa_widoku) {
        require_once "view/" . $nazwa_widoku . ".php";
        return new $nazwa_widoku();
    }
}
?>