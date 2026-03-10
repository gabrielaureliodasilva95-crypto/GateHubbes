<?php
$tipo = '';
$dtInicial = '';
$dtFinal = '';

include_once '../DAO/MovimentoDAO.php';

if (isset($_POST['btnGravar'])) {
    $tipo = $_POST['tipo'];
    $dtInicial = $_POST['dtInicial'];
    $dtFinal = $_POST['dtFinal'];

    $obj = new MovimentoDAO();

    $movs = $obj->ConsultarMov($tipo, $dtInicial, $dtFinal);

    $counts = count($movs);
    if ($counts == 0) {
        $ret = -5;
    }
} else if (isset($_POST['btnExcluir'])) {
    $idMov = $_POST['idMov'];
    $idConta = $_POST['idConta'];
    $tipo = $_POST['tipo'];
    $valor = $_POST['valor'];

    $obj = new MovimentoDAO();

    $ret = $obj->ExcluirMov($idMovimento, $idConta, $valor, $tipo);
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
                        <h2>Consultar Movimentos</h2>
                        <h5>Consultar todos os movimentos realizados.</h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="consultar_movimento.php" method="post">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Tipos de Empresa*</label>
                            <select name="tipo" id="tipo" class="form-control">
                                <option value="0" <?= (isset($tipo) && $tipo == '0') ? 'selected' : '' ?>>Todos</option>
                                <option value="1" <?= (isset($tipo) && $tipo == '1') ? 'selected' : '' ?>>Entrada</option>
                                <option value="2" <?= (isset($tipo) && $tipo == '2') ? 'selected' : '' ?>>Saida</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Data Inicial*</label>
                            <input type="date" name="dtInicial" id="dtInicial" class="form-control" placeholder="Coloque a data do movimento" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Data Final*</label>
                            <input type="date" name="dtFinal" id="dtFinal" class="form-control" placeholder="Coloque a data do movimento" />
                        </div>
                    </div>

                    <div style="text-align: center;">
                        <button type="submit" name="btnGravar" onclick="return ConsultarMov()" class="btn btn-info">Pesquisa</button>
                    </div>
                </form>

                <hr>
                <?php if (isset($movs) && $counts != 0) {  ?>
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Advanced Tables -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Resultados dos encontros
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>Data</th>
                                                    <th>Tipo</th>
                                                    <th>Categoria</th>
                                                    <th>Empresa</th>
                                                    <th>Conta</th>
                                                    <th>Valor</th>
                                                    <th>Observação</th>
                                                    <th>Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $total = 0;
                                                for ($i = 0; $i < count($movs); $i++) {
                                                    $tipo_mov = $movs[$i]['tipo_movimento'];
                                                    $saldo_formt = UtilDAO::FormatarMoeda($movs[$i]['saldo_conta']);

                                                    if ($tipo_mov == 1) {
                                                        $total += $movs[$i]['valor_movimento'];
                                                    } else {
                                                        $total -= $movs[$i]['valor_movimento'];
                                                    }
                                                ?>
                                                    <tr class="odd gradeX">
                                                        <td><?= $movs[$i]['data_movimento'] ?></td>
                                                        <td><?= $tipo_mov = '1' ? 'Entrada' : 'Saida' ?></td>
                                                        <td><?= $movs[$i]['nome_categoria'] ?></td>
                                                        <td><?= $movs[$i]['nome_empresa'] ?></td>
                                                        <td><?= $movs[$i]['banco_conta'] ?> | Ag/Conta <?= $movs[$i]['agencia_conta'] ?> / <?= $movs[$i]['numero_conta'] ?> | <?= $saldo_formt ?></td>
                                                        <td><?= UtilDAO::FormatarMoeda($movs[$i]['valor_movimento']) ?></td>
                                                        <td><?= $movs[$i]['obs_movimento'] ?></td>
                                                        <td>
                                                            <!-- Inicio -->
                                                            <form method="post">
                                                                <input type="hidden" name="idMov" value="<?= $movs[$i]['id_movimento'] ?>">
                                                                <input type="hidden" name="idConta" value="<?= $movs[$i]['id_conta'] ?>">
                                                                <input type="hidden" name="tipo" value="<?= $movs[$i]['tipo_movimento'] ?>">
                                                                <input type="hidden" name="valor" value="<?= $movs[$i]['valor_movimento'] ?>">
                                                                <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#ModalExcluir<?= $i ?>">Excluir</button>
                                                                <div class="modal fade" id="ModalExcluir<?= $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                                                <h4 class="modal-title" id="myModalLabel">Confirmar a Exclusão</h4>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                Deseja realmente Excluir esse Movimento?
                                                                                <p><?= $movs[$i]['data_movimento'] ?></p>
                                                                                <p>Data: <?= $movs[$i]['data_movimento'] ?></p>
                                                                                <p>Tipo: <?= $tipo_mov = '1' ? 'Entrada' : 'Saida' ?></p>
                                                                                <p>Categoria: <?= $movs[$i]['nome_categoria'] ?></p>
                                                                                <p>Empresa: <?= $movs[$i]['nome_empresa'] ?></p>
                                                                                <p>Banco: <?= $movs[$i]['banco_conta'] ?> | Ag/Conta <?= $movs[$i]['agencia_conta'] ?> / <?= $movs[$i]['numero_conta'] ?> | <?= $saldo_formt ?></p>
                                                                                <p>Saldo: <?= UtilDAO::FormatarMoeda($movs[$i]['valor_movimento']) ?></p>.
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                                                                <button class="btn btn-danger" name="btnExcluir">Confirmar</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                            <!-- Fim -->
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <span> TOTAL CONSOLIDADO: R$<?= UtilDAO::FormatarMoeda($total) ?></span>
                                </div>
                            </div>
                            <!--End Advanced Tables -->
                        </div>
                    </div>
                <?php } ?>

            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>