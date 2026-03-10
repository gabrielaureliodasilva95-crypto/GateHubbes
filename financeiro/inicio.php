<?php

require_once '../DAO/MovimentoDAO.php';
require_once '../DAO/UtilDAO.php';

$dao = new MovimentoDAO();

$total_entrada = $dao->TotalMove();
$total_saida = $dao->TotalMoveExit();
$movs = $dao->UltimoMov();

$entrada = isset($total_entrada) ? UtilDAO::FormatarMoeda($total_entrada[0]['total']) : 0;
$saida = isset($total_saida) ? UtilDAO::FormatarMoeda($total_saida[0]['total']) : 0;
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include_once "_head.php"; ?>

<body>
    <div id="wrapper">
        <?php
        include_once "_topo.php";
        include_once "_menu.php";
        ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <?php include_once "_msg.php"; ?>
                        <h2>Paginá Inicial</h2>
                        <h5>Nessa página, você ver seu progresso. </h5>
                    </div>
                    <?php if (count($movs) > 0) ?>
                    <div class="panel panel-primary text-center no-boder bg-color-green">
                        <div class="panel-body">
                            <i class="fa fa-bar-chart-o fa-5x"></i>
                            <h3>120 GB </h3>
                        </div>
                        <div class="panel-footer back-footer-green">
                            Disk Space Available

                        </div>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>
        </div>
    </div>
</body>

</html>