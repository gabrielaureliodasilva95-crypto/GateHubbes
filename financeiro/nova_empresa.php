<?php
$empresa = '';
$tel = '';
$end = '';

include_once '../DAO/EmpresaDAO.php';

if (isset($_POST['btnGravar'])) {
    $empresa = $_POST['empresa'];
    $tel = $_POST['tel'];
    $end = $_POST['end'];

    $obj = new EmpresaDAO();

    $ret = $obj->CadastrarEmp($empresa, $tel, $end);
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
                        <h2>Novos Empresas</h2>
                        <h5>Nessa página, você pode cadastrar todas as Empresas. </h5>


                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="nova_empresa.php" method="post">
                    <div class="form-group">
                        <label>Nome da Empresa*</label>
                        <input class="form-control" name="empresa" id="empresa" placeholder="Digite o nome da empresa..." />
                    </div>
                    <div class="form-group">
                        <label>Telefone da Empresa</label>
                        <input class="form-control" name="tel" placeholder="Digite o Telefone da empresa(opcional)..." />
                    </div>
                    <div class="form-group">
                        <label>Endereço da Empresa</label>
                        <input class="form-control" name="end" placeholder="Digite o endereço da empresa(opcional)..." />
                    </div>
                    <button type="submit" name="btnGravar" onclick="return validarEmpresa()" class="btn btn-success">Gravar</button>
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>