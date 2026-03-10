<?php

require_once '../DAO/Conexao.php';
require_once 'UtilDAO.php';


class UsuarioDAO extends Conexao
{
    public function CarregarMeusDados()
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'select nome_usuario,
                               email_usuario
                             from tb_usuario
                            where id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();
        $user = $sql->fetchAll();
        $new_name = $user[0]['nome_usuario'];

        UtilDAO::NewName($new_name);
        
        return $user;
    }

    public function GravarMeusDados($nome, $email)
    {
        if (trim($nome) == "" || trim($email) == "")
            return 0;

        if ($this->VerificarAlterDup($email) != 0)
            return -6;


        $conexao = parent::retornaConexao();
        $comando_sql = 'update tb_usuario
                               set nome_usuario = ?,
                                   email_usuario = ?
                                where id_usuario = ?';
        $sql = new PDOException();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $email);
        $sql->bindValue(3, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }
    }

    public function ValidarLogin($email, $senha)
    {
        if (trim($email) == "" || trim($senha) == "")
            return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_usuario,
                               nome_usuario
                          from tb_usuario
                         where email_usuario = ?
                           and senha_usuario = ?';

        $i = 1;
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue($i++, $email);
        $sql->bindValue($i++, $senha);

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        $user = $sql->fetchAll();

        if (count($user) == 0)
            return -7;

        $cod = $user[0]['id_usuario'];
        $nome = $user[0]['nome_usuario'];

        UtilDAO::CriarSessao($cod, $nome);

        header('location:meus_dados.php');
        exit;
    }

    public function CriarCadastro($nome, $email, $senha, $repsenha)
    {
        if (trim($nome) == "" || trim($email) == ""  || trim($senha) == ""  || trim($repsenha) == "") {
            return 0;
        }
        if (strlen($senha) < 6) {
            return -2;
        }
        if ($senha != $repsenha) {
            return -3;
        }
        if ($this->VerificarCadrasDup($email) != 0)
            return -6;



        $conexao = parent::retornaConexao();
        $comando_sql = 'insert into tb_usuario (nome_usuario, email_usuario, senha_usuario, data_cadastro) 
                                        values (?, ?, ?, ?)';
        $i = 1;
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue($i++, $nome);
        $sql->bindValue($i++, $email);
        $sql->bindValue($i++, $senha);
        $sql->bindValue($i++, date('Y-m-d'));

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function VerificarEmailDup($email)
    {
        if (trim($email) == '')
            return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'select count(email_usuario) as contar
                  from tb_usuario
                 where email_usuario = ?';
        $i = 1;
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue($i++, $email);
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $contar = $sql->fetchAll();
        return $contar[0]['contar'];
    }

    private function VerificarCadrasDup($email)
    {
        if (trim($email) == '')
            return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'select count(email_usuario) as contar
                  from tb_usuario
                 where email_usuario = ?';
        $i = 1;
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue($i++, $email);
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        $contar = $sql->fetchAll();
        return $contar[0]['contar'];
    }

    public function VerificarAlterDup($email)
    {
        if (trim($email) == '')
            return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'select count(email_usuario) as contar
                  from tb_usuario
                 where email_usuario = ?
                  and id_usuario != ?';
        $i = 1;
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue($i++, $email);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        $contar = $sql->fetchAll();
        return $contar[0]['contar'];
    }
}
