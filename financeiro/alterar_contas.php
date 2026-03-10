<?php

include_once "../DAO/ContaDAO.php";


if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    $idConta = $_GET['cod'];

    $dao = new ContaDAO();

    $contas = $dao->DetalharConta($idConta);

    if (count($contas) == 0) {
        header('location:consultar_contas.php');
        exit;
    }
} else if (isset($_POST['btnSalvar'])) {
    $idConta = $_POST['cod'];
    $banco = $_POST['banco_conta'];
    $agencia = $_POST['agencia_conta'];
    $numero = $_POST['numero_conta'];
    $saldo = $_POST['saldo_conta'];

    $dao = new ContaDAO();

    $ret = $dao->AlterarConta($banco, $agencia, $numero, $saldo, $idConta);

    header('location:consultar_contas.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btnExcluir'])) {
    $idConta = $_POST['cod'];

    $dao = new ContaDAO();

    $ret = $dao->ExcluirConta($idConta);

     header('location:consultar_contas.php?ret=' . $ret);
     exit;
} else {
     header('location:consultar_contas.php');
     exit;
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php
include_once "_head.php";
?>

<body>
    <div id="wrapper">
        <?php
        include_once "_topo.php";
        include_once "_menu.php";
        ?>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <?php include_once "_msg.php"; ?>
                        <h2>Alterar Conta</h2>
                        <h5>Nessa página, você pode alterar entre suas conta. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_contas.php" method="post">
                    <input type="hidden" name="cod" value="<?= $contas[0]['id_conta'] ?>">
                <div class="form-group">
                    <label>Nome da Conta</label>
                    <input class="form-control" name="banco_conta" id="banco_conta" value="<?= $contas[0]['banco_conta'] ?>" placeholder="Digite o nome da conta..." />
                </div>
                <div class="form-group">
                    <label>Agência da conta</label>
                    <input class="form-control" name="agencia_conta" id="agencia_conta" value="<?= $contas[0]['agencia_conta'] ?>" placeholder="Digite o Agência da conta..." />
                </div>
                <div class="form-group">
                    <label>Número da conta</label>
                    <input class="form-control" name="numero_conta" id="numero_conta" value="<?= $contas[0]['numero_conta'] ?>" placeholder="Digite o número da conta..." />
                </div>
                
                <div class="form-group">
                    <label>saldo da conta</label>
                    <input class="form-control" name="saldo_conta" id="saldo_conta" value="<?= $contas[0]['saldo_conta'] ?>" placeholder="Digite o número da saldo..." />
                </div>
                <button type="submit" onclick="return validarConta()" name="btnSalvar" class="btn btn-success">Salvar</button>
                <!-- Inicio -->
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#ModalExcluir">Excluir</button>
                        <div class="modal fade" id="ModalExcluir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        <h4 class="modal-title" id="myModalLabel">Confirmar a Exclusão</h4>
                                    </div>
                                    <div class="modal-body">
                                        Deseja realmente Excluir sua Conta ? <b>Banco: <?= $contas[0]['banco_conta'] ?> - Agencia: <?= $contas[0]['agencia_conta'] ?> - Número: <?= $contas[0]['numero_conta'] ?> - Saldo: <?= UtilDAO::FormatarMoeda($contas[0]['saldo_conta']) ?></b>.
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                        <button class="btn btn-danger" name="btnExcluir">Confirmar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <!-- Fim -->
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>