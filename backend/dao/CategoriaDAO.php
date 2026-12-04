<?php
require_once __DIR__ . "/../conexao.php";

class CategoriaDAO
{
    private $conexao;

    public function __construct()
    {
        global $pdo;
        $this->conexao = $pdo;
    }

    public function inserir($nome, $descricao, $ativo = 1)
    {
        $sql = "INSERT INTO categorias (nome, descricao, ativo) VALUES (?, ?, ?)";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$nome, $descricao, $ativo]);
        return $this->conexao->lastInsertId();
    }

    public function listar()
    {
        $sql = "SELECT * FROM categorias ORDER BY nome";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM categorias WHERE id_categoria = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function atualizar($id, $nome, $descricao, $ativo)
    {
        $sql = "UPDATE categorias SET nome = ?, descricao = ?, ativo = ? WHERE id_categoria = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$nome, $descricao, $ativo, $id]);
        return $stmt->rowCount();
    }

    // A chave estrangeira impede excluir categorias que possuem pratos.
    public function excluir($id)
    {
        $sql = "DELETE FROM categorias WHERE id_categoria = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}
?>
