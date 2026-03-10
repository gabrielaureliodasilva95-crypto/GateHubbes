<?php 
$banco = '';
$num_cnt = '';
$agencia = '';
$saldo = '';

include_once '../DAO/ContaDAO.php';

if (isset($_POST['btnGravar'])) {
    $banco = $_POST['banco'];
    $num_cnt = $_POST['num_cnt'];
    $agencia = $_POST['agencia'];
    $saldo = $_POST['saldo'];

    $obj = new ContaDAO();

    $ret = $obj->CadastrarCnt($banco, $agencia, $num_cnt, $saldo);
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
                        <h2>Nova Conta</h2>
                        <h5>Nessa página, você pode cadastrar todas as suas contas. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="nova_conta.php" method="post">
                    <div class="form-group">
                        <label>Nome do Banco:</label>
                        <input class="form-control" name="banco" id="banco" placeholder="Digite o nome do Banco..." />
                    </div>
                    <div class="form-group">
                        <label>Agência:</label>
                        <input class="form-control" name="agencia" id="agencia" placeholder="Digite o agência da conta..." />
                    </div>
                    <div class="form-group">
                        <label>Número da Conta:</label>
                        <input class="form-control" name="num_cnt" id="num_cnt" placeholder="Digite o número da conta..." />
                    </div>
                    <div class="form-group">
                        <label>Saldo:</label>
                        <input class="form-control" name="saldo" id="saldo" placeholder="Digite o Saldo da conta..." />
                    </div>
                    <button type="submit" name="btnGravar" class="btn btn-success" onclick="return validarConta()">Gravar</button>
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>