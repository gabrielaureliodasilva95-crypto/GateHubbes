<?php

require_once '../DAO/Conexao.php';
require_once 'UtilDAO.php';

class ContaDAO extends Conexao
{

    public function CadastrarCnt($banco, $agencia, $num_cnt, $saldo){
        if(trim($banco) == "" ||trim($agencia) == "" ||trim($num_cnt) == "" ||trim($saldo) == ""){
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'insert into tb_conta (banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario) values (?,?,?,?,?)';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $i = 1;

        $sql->bindValue($i++, $banco);
        $sql->bindValue($i++, $agencia);
        $sql->bindValue($i++, $num_cnt);
        $sql->bindValue($i++, $saldo);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ConsultarConta(){
        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_conta,
                               banco_conta,
                               agencia_conta,
                               numero_conta,
                               saldo_conta
                        from tb_conta
                        where id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function DetalharConta($idConta){
        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_conta,
                               banco_conta,
                               agencia_conta,
                               numero_conta,
                               saldo_conta
                        from tb_conta
                        where id_conta = ?
                          and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idConta);
        $sql->bindValue(2, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function AlterarConta($banco, $agencia, $numero, $saldo, $idConta){
        if(trim($banco) == '' || trim($agencia) == '' || trim($numero) == '' || trim($saldo) == '' || trim($idConta) == '')
        return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'update tb_conta
                           set banco_conta = ?,
                               agencia_conta = ?,
                               numero_conta = ?,
                               saldo_conta = ?
                         where id_conta = ?
                           and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $i= 1;
        $sql->bindValue($i++, $banco);
        $sql->bindValue($i++, $agencia);
        $sql->bindValue($i++, $numero);
        $sql->bindValue($i++, $saldo);
        $sql->bindValue($i++, $idConta);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ExcluirConta($idConta){
        if(trim($idConta) == '')
        return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'delete from tb_conta
                         where id_conta = ?
                           and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idConta);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -4;
        }
    }
}