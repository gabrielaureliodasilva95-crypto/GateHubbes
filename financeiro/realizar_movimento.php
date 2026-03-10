<?php 
$tipo = '';
$data = '';
$valor = '';
$categoria = '';
$empresa = '';
$conta = '';
$obs = '';

require '../DAO/MovimentoDAO.php';
require_once '../DAO/CategoriaDAO.php';
require_once '../DAO/ContaDAO.php';
require_once '../DAO/EmpresaDAO.php';

$dao = new CategoriaDAO();
$dao1 = new EmpresaDAO();
$dao2 = new ContaDAO();

if (isset($_POST['btnGravar'])) {
    $tipo = $_POST['tipo'];
    $data = $_POST['data'];
    $valor = $_POST['valor'];
    $categoria = $_POST['categoria'];
    $empresa = $_POST['empresa'];
    $conta = $_POST['conta'];
    $obs = $_POST['obs'];

    $obj = new MovimentoDAO();

    $ret = $obj->RealizarMov($tipo, $data, $valor, $categoria, $empresa, $conta, $obs);
}

$categorias = $dao->ConsultarCategoria();

$empresas = $dao1->ConsultarEmpresa();

$contas = $dao2->ConsultarConta();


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
                        <h2>Realizar Movimentos</h2>
                        <h5>Nessa página, você poderá realizar todos os movimentos da empresa. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="realizar_movimento.php" method="post">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tipos de Empresa*</label>
                            <select class="form-control" name="tipo" id="tipo">
                                <option value="">Selecione</option>
                                <option value="1">Entrada</option>
                                <option value="2">Saida</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Data*</label>
                            <input type="date" name="data" id="data" class="form-control" placeholder="Coloque a data do movimento" />
                        </div>
                        <div class="form-group">
                            <label>Valor do Movimento*</label>
                            <input class="form-control" name="valor" id="valor" placeholder="Digite o valor do movimento" />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Categorias*</label>
                            <select name="categoria" id="categoria" class="form-control"> 
                                <option value="">Selecione</option>
                                <?php foreach($categorias as $item) { ?>
                                <option value="<?= $item['id_categoria'] ?>"><?= $item['nome_categoria'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Empresa*</label>
                            <select name="empresa" id="empresa" class="form-control">
                                <option value="">Selecione</option>
                                <?php foreach($empresas as $item) { ?>
                                <option value="<?= $item['id_empresa'] ?>"><?= $item['nome_empresa'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Conta*</label>
                            <select name="conta" id="conta" class="form-control">
                                <option value="">Selecione</option>
                                <?php foreach($contas as $item) { ?>
                                <option value="<?= $item['id_conta'] ?>"><?= $item['banco_conta'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                    </div>
                    <div class="col-md-12">

                        <div class="form-group">
                            <label>Observação</label>
                            <textarea name="obs" id="obs" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <button type="submit" name="btnGravar" onclick="return validarMovimento()" class="btn btn-success">Finalizar Movimento</button>
                </form>

            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>