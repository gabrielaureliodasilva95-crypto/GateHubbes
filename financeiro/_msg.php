<?php

if (isset($_GET['ret'])) {
    $ret = $_GET['ret'];
}

if (isset($ret)) {
    switch ($ret) {
        case 0:
            echo '<div class="alert alert-warning">Preencher todo(s) o(s) campo(s)!</div>';
            break;
        case 1:
            echo '<div class="alert alert-success">A ação realizada com o sucesso!</div>';
            break;
        case -1:
            echo '<div class="alert alert-danger">Ocorreu um erro na operação. Tente mais tarde!</div>';
            break;
        case -2:
            echo '<div class="alert alert-danger">A sua Senha está incorreta</div>';
            break;
        case -3:
            echo '<div class="alert alert-info">A sua Senha está incorreta</div>';
            break;
        case -4:
            echo '<div class="alert alert-danger">Esse regristo está em uso e não poderá ser excluido</div>';
            break;
        case -5:
            echo '<div class="alert alert-info">Não existe essa busca</div>';
            break;
        case -6:
            echo '<div class="alert alert-danger">Cuidado, essas informões ja existe no nosso sistema</div>';
            break;
        case -7:
            echo '<div class="alert alert-danger">Login não existe, ou ja se encontra em uso</div>';
            break;
        default:
            echo '<div class="alert alert-info">Parece que houve algum problema, por favor espere!</div>';
            break;

    }
}
