<?php
class Validator {
    public static function walidujPesel($pesel) {
        if (preg_match('/^[0-9]{11}$/', $pesel)) {
            return true;
        }
        return false;
    }

    public static function walidujTelefon($telefon) {
        if (preg_match('/^[0-9]{9}$/', $telefon)) {
            return true;
        }
        return false;
    }
}
?>