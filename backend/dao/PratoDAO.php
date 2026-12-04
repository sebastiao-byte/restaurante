<?php
require_once __DIR__ . "/../conexao.php";

class PratoDAO
{
    private $conexao;

    public function __construct()
    {
        global $pdo;
        $this->conexao = $pdo;
    }

    public function inserir($nome, $descricao, $preco, $imagem, $tempo_preparo, $destaque, $disponivel, $id_categoria)
    {
        $sql = "INSERT INTO pratos
                (nome, descricao, preco, imagem, tempo_preparo, destaque, disponivel, id_categoria)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$nome, $descricao, $preco, $imagem, $tempo_preparo, $destaque, $disponivel, $id_categoria]);
        return $this->conexao->lastInsertId();
    }

    public function listar()
    {
        $sql = "SELECT pratos.*, categorias.nome AS nome_categoria
                FROM pratos
                INNER JOIN categorias ON pratos.id_categoria = categorias.id_categoria
                ORDER BY pratos.nome";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT pratos.*, categorias.nome AS nome_categoria
                FROM pratos
                INNER JOIN categorias ON pratos.id_categoria = categorias.id_categoria
                WHERE pratos.id_prato = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function atualizar($id, $nome, $descricao, $preco, $imagem, $tempo_preparo, $destaque, $disponivel, $id_categoria)
    {
        $sql = "UPDATE pratos
                SET nome = ?, descricao = ?, preco = ?, imagem = ?,
                    tempo_preparo = ?, destaque = ?, disponivel = ?, id_categoria = ?
                WHERE id_prato = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$nome, $descricao, $preco, $imagem, $tempo_preparo, $destaque, $disponivel, $id_categoria, $id]);
        return $stmt->rowCount();
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM pratos WHERE id_prato = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}
?>
