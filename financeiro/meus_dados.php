<?php 
$nome = '';
$email = '';

include_once '../DAO/UsuarioDAO.php';
include_once '../DAO/UtilDAO.php';

UtilDAO::VerificarLogado();
$obj = new UsuarioDAO();

if (isset($_POST['btnGravar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];


    $ret = $obj->GravarMeusDados($nome, $email);

}

$dados = $obj->CarregarMeusDados();
// UtilDAO::MostrarArray($dados);
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include_once "_head.php" ;?>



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
                        <?php include_once "_msg.php" ;?>
                        <h2>Meus Dados</h2>
                        <h5>Nessa página, você pode alterar seus dados. </h5>
                    </div>
                </div>
                <hr/>
                <form action="meus_dados.php" method="post">
                <div class="form-group">
                    <label>Nome</label>
                    <input name="nome" class="form-control" maxlength="50" value="<?= $dados[0]['nome_usuario'] ?>" placeholder="Digite seu nome..." />
                </div>
                <div class="form-group">
                    <label>E-Mail</label>
                    <input name="email"class="form-control" maxlengtt="70" value="<?= $dados[0]['email_usuario'] ?>" placeholder="Digite seu e-mail..." />
                </div>
                <button name="btnGravar" type="submit" onclick="return validarMeusDados()" class="btn btn-success">Gravar</button>
                </form>

            </div>
        </div>
    </div>
</body>

</html>