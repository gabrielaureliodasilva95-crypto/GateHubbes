<?php

include_once "../DAO/EmpresaDAO.php";

$dao = new EmpresaDAO();

$empresas = $dao->ConsultarEmpresa();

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
                        <h2>Consultar Empresas</h2>
                        <h5>Consultar todas as empresas. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <div class="row">
                <div class="col-md-12">
                 <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                             Caso queira consultar todas as empresas registradas, clique no botão para alteral.
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th>Nome da Empresa</th>
                                            <th>Telefone da Empresa</th>
                                            <th>Endereço da Empresa</th>
                                            <th>Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($empresas as $item) { ?>
                                        <tr class="odd gradeX">
                                            <td><?= $item['nome_empresa'] ?></td>
                                            <td><?= $item['telefone_empresa'] ?></td>
                                            <td><?= $item['endereco_empresa'] ?></td>
                                            <td>
                                                <a href="alterar_empresa.php?cod=<?= $item['id_empresa'] ?>" class="btn btn-info">alterar</a>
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