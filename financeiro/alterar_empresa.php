<?php

include_once "../DAO/EmpresaDAO.php";


if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    $idEmpresa = $_GET['cod'];

    $dao = new EmpresaDAO();

    $empresas = $dao->DetalharEmpresa($idEmpresa);

    if (count($empresas) == 0) {
        header('location:consultar_empresa.php');
        exit;
    }
} else if (isset($_POST['btnSalvar'])) {
    $idEmpresa = $_POST['cod'];
    $empresa = $_POST['empresa'];
    $tel = $_POST['tel'];
    $end = $_POST['end'];

    $dao = new EmpresaDAO();

    $ret = $dao->AlterarEmpresa($empresa, $tel, $end, $id_empresa);

    header('location:consultar_empresa.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btnExcluir'])) {
    $idEmpresa = $_POST['cod'];

    $dao = new EmpresaDAO();

    $ret = $dao->ExcluirEmpresa($idEmpresa);

     header('location:consultar_empresa.php?ret=' . $ret);
     exit;
} else {
     header('location:consultar_empresa.php');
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
                        <h2>Alterar Empresa</h2>
                        <h5>Nessa página, você pode alterar entre suas Empresas. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_empresa.php" method="post">
                    <input type="hidden" name="cod" value="<?= $empresas[0]['id_empresa'] ?>">
                    
                    <div class="form-group">
                        <label>Nome da Empresa</label>
                        <input class="form-control" name="empresa" id="empresa" value="<?= $empresas[0]['nome_empresa'] ?>" placeholder="Digite o nome da Empresa..." />
                    </div>
                    <div class="form-group">
                        <label>Telefone da Empresa</label>
                        <input class="form-control" name="tel" id="tel"  value="<?= $empresas[0]['telefone_empresa'] ?>" placeholder="Digite o Telefone da Empresa..." />
                    </div>
                    <div class="form-group">
                        <label>Endereço da Empresa</label>
                        <input class="form-control" name="end" id="end"  value="<?= $empresas[0]['endereco_empresa'] ?>" placeholder="Digite o Endereço da Empresa..." />
                    </div>
                    <button type="submit" onclick="return validarEmpresa()" class="btn btn-success">Salvar</button>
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
                                        Deseja realmente Excluir sua Empresa ? <b><?= $empresas[0]['nome_empresa'] ?></b>.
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
            </div>
        </form>
        <!-- /. PAGE INNER  -->
    </div>
    <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>