<?php
abstract class View {
    protected $dane = [];
    protected $komunikat = "";

    public function set($klucz, $wartosc) {
        $this->dane[$klucz] = $wartosc;
    }

    public function setKomunikat($msg) {
        $this->komunikat = $msg;
    }

    public function render($szablon) {
        extract($this->dane); 
        $komunikat = $this->komunikat;

        require 'template/header_html.php';
        require 'template/' . $szablon . '.php';
        require 'template/footer_html.php';
    }
}
?>