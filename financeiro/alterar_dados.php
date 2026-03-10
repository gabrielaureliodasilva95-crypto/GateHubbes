<?php

include_once "../DAO/CategoriaDAO.php";


if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    $idCategoria = $_GET['cod'];

    $dao = new CategoriaDAO();

    $categorias = $dao->DetalharCategoria($idCategoria);

    if (count($categorias) == 0) {
        header('location:consultar_dados.php');
        exit;
    }
} else if (isset($_POST['btnSalvar'])) {
    $idCategoria = $_POST['cod'];
    $nome = $_POST['nome'];

    $dao = new CategoriaDAO();

    $ret = $dao->AlterarCategoria($nome, $idCategoria);

    header('location:consultar_dados.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btnExcluir'])) {
    $idCategoria = $_POST['cod'];

    $dao = new CategoriaDAO();

    $ret = $dao->ExcluirCategoria($idCategoria);

     header('location:consultar_dados.php?ret=' . $ret);
     exit;
} else {
     header('location:consultar_dados.php');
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
                        <h2>Alterar Dados</h2>
                        <h5>Nessa página, você pode alterar entre suas dados. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_empresa.php" method="post">
                    <input type="hidden" name="cod" value="<?= $categorias[0]['id_categoria'] ?>">
                    <div class="form-group">
                        <label>Nome</label>
                        <input class="form-control" name="nome" id="nome" value="<?= $categorias[0]['nome_categoria'] ?>" placeholder="Digite seu nome..." />
                    </div>
                    <button type="submit" class="btn btn-success" name="btnSalvar" onclick="return validarCategoria()">Salvar</button>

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
                                        Deseja realmente Excluir sua Categoria ? <b><?= $categorias[0]['nome_categoria'] ?></b>.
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