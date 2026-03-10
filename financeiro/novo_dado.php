<?php 
$nome = '';

include_once '../DAO/CategoriaDAO.php';

if (isset($_POST['btnGravar'])) {
    $nome = $_POST['nome'];

    $obj = new CategoriaDAO();

    $ret = $obj->GravarCategoria($nome);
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
                        <?php include_once "_msg.php" ;?>
                        <h2>Novos Dados</h2>
                        <h5>Nessa página, você pode ver seus novos dados. </h5>

                    </div>
                </div>
                <hr />
                <form action="novo_dado.php" method="post">
                <div class="form-group">
                    <label>Nome:</label>
                    <input name="nome" class="form-control" placeholder="Digite seu nome..." />
                </div>
                <button name="btnGravar" type="submit" onclick="return validarConta()" class="btn btn-success">Gravar</button>
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>