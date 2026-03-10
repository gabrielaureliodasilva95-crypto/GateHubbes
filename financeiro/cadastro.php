<?php
$nome = '';
$email = '';
$senha = '';
$repsenha = '';

include_once '../DAO/UsuarioDAO.php';

if (isset($_POST['btnGravar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $repsenha = $_POST['repsenha'];

    $obj = new UsuarioDAO();

    $ret = $obj->CriarCadastro($nome, $email, $senha, $repsenha);

    if($ret == 1) {
    header('location:login.php?ret=' . $ret);
    exit;
    }
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php
include_once "_head.php";
?>

<body>
    <div class="container">
        <div class="row text-center  ">
            <div class="col-md-12">
                <?php include_once "_msg.php"; ?>
                <br /><br />
                <h2> Controle Financeiro : Cadastro</h2>

                <h5>( Registre-se para acessar )</h5>
                <br />
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong> Caso seja novo na plataforma, por favor Registre-se aqui </strong>
                    </div>
                    <div class="panel-body">
                        <form action="cadastro.php" method="post">
                            <br />
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input type="nome" name="nome" id="nome" class="form-control" placeholder="Seu Nome" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon">@</span>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Seu email" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="senha" name="senha" id="senha" class="form-control" placeholder="Crie sua senha" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="repsenha" name="repsenha" id="repsenha" class="form-control" placeholder="Repita sua senha" />
                            </div>
                        <a href="login.php?cod=<?= $ret ?>" name="btnGravar" onclick="return validarCadastro()" class="btn btn-success">Registrar</a>
                        <hr />
                        Já está Registrado? <a href="login.php">Clique em Login</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>