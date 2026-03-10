<?php

require_once '../DAO/Conexao.php';
require_once 'UtilDAO.php';

class CategoriaDAO extends Conexao
{
    public function CarregarCategoria() {}
    public function GravarCategoria($nome)
    {
        if (trim($nome) == "") {
            return 0;
        }
        $conexao = parent::retornaConexao();

        $comando_sql = 'insert into tb_categoria (nome_categoria, id_usuario) value (?, ?)';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $nome);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ConsultarCategoria()
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_categoria,
                               nome_categoria
                        from tb_categoria
                        where id_usuario = ?
                        order by nome_categoria ASC';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function DetalharCategoria($idCategoria)
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_categoria,
                               nome_categoria
                        from tb_categoria
                        where id_categoria = ?
                          and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idCategoria);
        $sql->bindValue(2, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function AlterarCategoria($nome, $id_categoria)
    {
        if(trim($nome) == '' && trim($id_categoria) == '')
        return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'update tb_categoria
                           set nome_categoria = ?
                         where id_categoria = ?
                           and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $id_categoria);
        $sql->bindValue(3, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ExcluirCategoria($idCategoria)
    {
        if(trim($idCategoria) == '')
        return 0;

        $conexao = parent::retornaConexao();
        $comando_sql = 'delete from tb_categoria
                         where id_categoria = ?
                           and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idCategoria);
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
