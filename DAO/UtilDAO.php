<?php

class UtilDAO
{

    private static function IniciarSessao()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
    }

    public static function CriarSessao($cod, $nome)
    {
        self::IniciarSessao();
        $_SESSION['cod'] = $cod;
        $_SESSION['nome'] = $nome;
    }

    public static function CodigoLogado()
    {
        self::IniciarSessao();
        return $_SESSION['cod'];
    }

    public static function CodigoDeslogar()
    {
        self::IniciarSessao();
        unset($_SESSION['cod']);
        unset($_SESSION['nome']);

        header('location:login.php');
        exit;
    }

    public static function VerificarLogado()
    {
        self::IniciarSessao();

        if (!isset($_SESSION['cod']) || $_SESSION['cod'] == '') {
            header('location:login.php');
            exit;
        }
    }

    public static function NomeLogado()
    {
        self::IniciarSessao();
        return $_SESSION['nome'];
    }

    public static function NewName($new_name)
    {
        self::IniciarSessao();
        $_SESSION['nome'] = $new_name;
    }


    public static function MostrarArray($array)
    {
        echo '<pre>';
        print_r($array);
        echo '</pre>';
    }

    public static function FormatarMoeda($moeda)
    {
        $moeda = number_format($moeda, 2, ',', '.');

        return $moeda;
    }

    const ENTRADA = 1;
    const SAIDA = 2;
}
