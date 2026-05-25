<?php
namespace App\View;

abstract class View {
    protected function renderHeader() {
        require __DIR__ . '/../../templates/header_html.php';
    }

    protected function renderFooter() {
        require __DIR__ . '/../../templates/footer_html.php';
    }
}
?>