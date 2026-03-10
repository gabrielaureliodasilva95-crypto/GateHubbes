<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class EmpresaDAO extends Conexao
{

    public function CadastrarEmp($empresa, $tel, $end)
    {
        if (trim($empresa) == "" || trim($tel) == "" || trim($end) == "") {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'insert into tb_empresa (nome_empresa, telefone_empresa, endereco_empresa, id_usuario) values (?,?,?,?)';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $i = 1;

        $sql->bindValue($i++, $empresa);
        $sql->bindValue($i++, $tel);
        $sql->bindValue($i++, $end);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    
    }

    public function ConsultarEmpresa()
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_empresa,
                               nome_empresa,
                               telefone_empresa,
                               endereco_empresa
                        from tb_empresa
                        where id_usuario = ?
                        order by nome_empresa ASC';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function DetalharEmpresa($idEmpresa)
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_empresa,
                               nome_empresa
                               telefone_empresa,
                               endereco_empresa
                        from tb_empresa
                        where id_empresa = ?
                          and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idEmpresa);
        $sql->bindValue(2, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function AlterarEmpresa($empresa, $tel, $end, $id_empresa)
    {
        if (trim($empresa) == '' || trim($tel) == '' || trim($end) == '' || trim($id_empresa) == '')
            return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'update tb_empresa
                           set nome_empresa = ?,
                               telefone_empresa = ?,
                               endereco_empresa = ?
                         where id_empresa = ?
                           and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $empresa);
        $sql->bindValue(2, $tel);
        $sql->bindValue(3, $end);
        $sql->bindValue(4, $id_empresa);
        $sql->bindValue(5, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ExcluirEmpresa($idEmpresa)
    {
        if (trim($idEmpresa) == '')
            return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'delete from tb_empresa
                         where id_empresa = ?
                           and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idEmpresa);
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
