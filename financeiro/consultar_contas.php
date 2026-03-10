<?php

include_once "../DAO/ContaDAO.php";

$dao = new ContaDAO();

$contas = $dao->ConsultarConta();

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php
include_once "_head.php";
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
                        <h2>Consultar Contas</h2>
                        <h5>Consultar todas as suas contas. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <div class="row">
                    <div class="col-md-12">
                        <!-- Advanced Tables -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Caso queira consultar todas as suas contas, clique no botão para alteral.
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>Nome da contas</th>
                                                <th>Agência da contas</th>
                                                <th>Número da contas</th>
                                                <th>Saldo da contas</th>
                                                <th>Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($contas as $item) { ?>
                                            <tr class="odd gradeX">
                                                <td><?= $item['banco_conta'] ?></td>
                                                <td><?= $item['agencia_conta'] ?></td>
                                                <td><?= $item['numero_conta'] ?></td>
                                                <td>R$ <?= UtilDAO::FormatarMoeda($item['saldo_conta']) ?></td>
                                                <td>
                                                    <a href="alterar_contas.php?cod=<?= $item['id_conta'] ?>" class="btn btn-info">alterar</a>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <!--End Advanced Tables -->
                    </div>
                </div>

            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>