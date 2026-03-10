<?php

require_once '../DAO/Conexao.php';
require_once 'UtilDAO.php';

class MovimentoDAO extends Conexao
{

    public function RealizarMov($tipo, $data, $valor, $categoria, $empresa, $conta, $obs)
    {
        if (trim($tipo) == "" || trim($data) == "" || trim($valor) == "" || trim($categoria) == "" || trim($empresa) == "" || trim($conta) == "" || trim($obs) == "") {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'insert into tb_movimento (tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_categoria, id_empresa, id_conta, id_usuario) values ( ?, ?, ?, ?, ?, ?, ?, ?)';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $i = 1;

        $sql->bindValue($i++, $tipo);
        $sql->bindValue($i++, $data);
        $sql->bindValue($i++, $valor);
        $sql->bindValue($i++, $obs);
        $sql->bindValue($i++, $categoria);
        $sql->bindValue($i++, $empresa);
        $sql->bindValue($i++, $conta);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        $conexao->beginTransaction();

        try {
            $sql->execute();

            $conexao = parent::retornaConexao();

            if ($tipo == 1) {
                $comando_sql = 'update tb_conta
                                   set saldo_conta = saldo_conta + ?
                                 where id_conta = ?';
            } else {
                $comando_sql = 'update tb_conta
                                   set saldo_conta = saldo_conta - ?
                                 where id_conta = ?';
            }

            $sql = new PDOException();
            $sql = $conexao->prepare($comando_sql);

            $i = 1;
            $sql->bindValue($i++, $valor);
            $sql->bindValue($i++, $conta);

            $sql->execute();

            $conexao->commit();

            return 1;
        } catch (Exception $ex) {

            echo $ex->getMessage();
            $conexao->rollBack();
            return -1;
        }
    }

    public function ConsultarMov($tipo, $dtInicial, $dtFinal)
    {
        if (trim($dtInicial) == "" || trim($dtFinal) == "") {
            return 0;
        }

        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_movimento,
                               tb_movimento.id_conta
                               tipo_movimento,
                               date_format(data_movimento, "%d/%m/%y") as data_movimento,
                               valor_movimento,
                               obs_movimento,
                               nome_categoria,
                               nome_empresa,
                               banco_conta,
                               agencia_conta,
                               numero_conta,
                               saldo_conta,
                               valor_movimento
                        from tb_movimento
                  inner join tb_categoria
                          on tb_categoria.id_categoria = tb_movimento.id_categoria
                  inner join tb_empresa
                          on tb_empresa.id_empresa = tb_movimento.id_empresa
                  inner join tb_conta
                          on tb_conta.id_conta = tb_movimento.id_conta
                       where tb_movimento.id_usuario = ?
                         and data_movimento between ? and ? ';

        if ($tipo != 0) {
            $comando_sql += ' and tipo_movimento = ?';
        }

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $i = 1;

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue($i++, UtilDAO::CodigoLogado());
        $sql->bindValue($i++, $dtInicial);
        $sql->bindValue($i++, $dtFinal);

        if ($tipo != 0)
            $sql->bindValue($i++, $tipo);

        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function ExcluirMov($idMovimento, $idConta, $valor, $tipo)
    {
        if (trim($tipo) == "" || trim($idMovimento) == "" || trim($valor) == "" || trim($idConta) == "") {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'delete from tb_movimento
                              where id_movimento';
        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $i = 1;
        $sql->bindValue($i++, $idMovimento);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        $conexao->beginTransaction();

        try {
            $sql->execute();

            if ($tipo == 1) {
                $comando_sql = 'update tb_conta
                                   set saldo_conta = saldo_conta - ?
                                   where id_conta = ?';
            } else if ($tipo == 2) {
                $comando_sql = 'update tb_conta
                                   set saldo_conta = saldo_conta + ?
                                   where id_conta = ?';
            }

            $sql = $conexao->prepare($comando_sql);
            $i = 1;
            $sql->bindValue($i++, $valor);
            $sql->bindValue($i++, $idConta);
            $sql->execute();
            $conexao->commit();
            return 1;
        } catch (Exception $ex) {

            $conexao->rollBack();
            echo $ex->getMessage();

            return -1;
        }
    }

    public function TotalMove()
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select sum(valor_movimento) as total
                        from tb_movimento
                        where tipo_movimento = ?
                        and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::ENTRADA);
        $sql->bindValue(2, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function TotalMoveExit()
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select sum(valor_movimento) as total
                        from tb_movimento
                        where tipo_movimento = ?
                        and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::SAIDA);
        $sql->bindValue(2, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function UltimoMov()
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select tipo_movimento
                               date_format(data_movimento, "%d/%m/%y") as data_movimento,
                               valor_movimento,
                               obs_movimento,
                               nome_categoria,
                               nome_empresa,
                               banco_conta,
                               agencia_conta,
                               numero_conta,
                               saldo_conta,
                               valor_movimento
                       from tb_movimento
                 inner join tb_categoria
                         on tb_categoria.id_categoria = tb_movimento.id_categoria
                         inner join tb_empresa
                         on tb_empresa.id_empresa = tb_movimento.id_empresa
                 inner join tb_conta
                         on tb_conta.id_conta = tb_movimento.id_conta
                       where tb_movimento.id_usuario = ?
                    order by tb_movimento.id_movimento DESC limit 10';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }
}
