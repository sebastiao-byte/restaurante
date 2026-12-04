<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../config_token.php";
require_once __DIR__ . "/../dao/PratoDAO.php";

function responder($codigo, $dados)
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Recupera os cabeçalhos da requisição.
$cabecalhos = function_exists("getallheaders") ? getallheaders() : [];
$autorizacao = "";
foreach ($cabecalhos as $nome => $valor) {
    if (strtolower($nome) === "authorization") {
        $autorizacao = $valor;
        break;
    }
}

// Verifica o token Bearer antes de permitir qualquer operação.
if (!preg_match('/^Bearer\\s+(.+)$/i', $autorizacao, $partes) || !hash_equals(API_TOKEN, trim($partes[1]))) {
    responder(401, ["erro" => "Acesso não autorizado. Informe um token Bearer válido."]);
}

$metodo = $_SERVER["REQUEST_METHOD"];
$dao = new PratoDAO();

// GET: lista todos os pratos ou busca um prato pelo ID.
if ($metodo === "GET") {
    if (isset($_GET["id"])) {
        if (!ctype_digit((string) $_GET["id"]) || (int) $_GET["id"] <= 0) {
            responder(400, ["erro" => "O ID informado é inválido."]);
        }

        $prato = $dao->buscarPorId((int) $_GET["id"]);
        if (!$prato) {
            responder(404, ["erro" => "Prato não encontrado."]);
        }
        responder(200, $prato);
    }

    responder(200, $dao->listar());
}

// POST e PUT recebem os dados no formato JSON.
if ($metodo === "POST" || $metodo === "PUT") {
    $entrada = json_decode(file_get_contents("php://input"), true);

    if (!is_array($entrada)) {
        responder(400, ["erro" => "Envie os dados no formato JSON."]);
    }

    // Campos obrigatórios para cadastrar ou atualizar um prato.
    $obrigatorios = ["nome", "preco", "id_categoria"];
    foreach ($obrigatorios as $campo) {
        if (!isset($entrada[$campo]) || trim((string) $entrada[$campo]) === "") {
            responder(400, ["erro" => "O campo '$campo' é obrigatório."]);
        }
    }

    if (!is_numeric($entrada["preco"]) || (float) $entrada["preco"] <= 0) {
        responder(400, ["erro" => "O preço deve ser um número maior que zero."]);
    }

    if (!filter_var($entrada["id_categoria"], FILTER_VALIDATE_INT) || (int) $entrada["id_categoria"] <= 0) {
        responder(400, ["erro" => "O ID da categoria é inválido."]);
    }

    // Campos opcionais recebem valores padrão quando não forem enviados.
    $nome = trim($entrada["nome"]);
    $descricao = isset($entrada["descricao"]) ? trim($entrada["descricao"]) : null;
    $preco = (float) $entrada["preco"];
    $imagem = isset($entrada["imagem"]) ? trim($entrada["imagem"]) : null;
    $tempo_preparo = isset($entrada["tempo_preparo"]) && $entrada["tempo_preparo"] !== "" ? (int) $entrada["tempo_preparo"] : null;
    $destaque = isset($entrada["destaque"]) ? (int) (bool) $entrada["destaque"] : 0;
    $disponivel = isset($entrada["disponivel"]) ? (int) (bool) $entrada["disponivel"] : 1;
    $id_categoria = (int) $entrada["id_categoria"];

    if ($nome === "") {
        responder(400, ["erro" => "O nome do prato não pode ficar vazio."]);
    }
    if ($tempo_preparo !== null && $tempo_preparo < 0) {
        responder(400, ["erro" => "O tempo de preparo não pode ser negativo."]);
    }

    try {
        if ($metodo === "POST") {
            $id = $dao->inserir($nome, $descricao, $preco, $imagem, $tempo_preparo, $destaque, $disponivel, $id_categoria);
            responder(201, ["mensagem" => "Prato cadastrado com sucesso.", "id_prato" => (int) $id]);
        }

        // PUT: o ID é informado na URL, por exemplo: pratos.php?id=3
        if (!isset($_GET["id"]) || !ctype_digit((string) $_GET["id"]) || (int) $_GET["id"] <= 0) {
            responder(400, ["erro" => "Informe um ID válido na URL para atualizar o prato."]);
        }

        $id = (int) $_GET["id"];
        if (!$dao->buscarPorId($id)) {
            responder(404, ["erro" => "Prato não encontrado."]);
        }

        $dao->atualizar($id, $nome, $descricao, $preco, $imagem, $tempo_preparo, $destaque, $disponivel, $id_categoria);
        responder(200, ["mensagem" => "Prato atualizado com sucesso.", "id_prato" => $id]);
    } catch (PDOException $e) {
        responder(400, ["erro" => "Não foi possível salvar o prato. Verifique os dados enviados e se a categoria existe."]);
    }
}

// DELETE: o ID é informado na URL, por exemplo: pratos.php?id=3
if ($metodo === "DELETE") {
    if (!isset($_GET["id"]) || !ctype_digit((string) $_GET["id"]) || (int) $_GET["id"] <= 0) {
        responder(400, ["erro" => "Informe um ID válido para excluir o prato."]);
    }

    $id = (int) $_GET["id"];
    if (!$dao->buscarPorId($id)) {
        responder(404, ["erro" => "Prato não encontrado."]);
    }

    $dao->excluir($id);
    responder(200, ["mensagem" => "Prato excluído com sucesso."]);
}

header("Allow: GET, POST, PUT, DELETE");
responder(405, ["erro" => "Método não permitido. Utilize GET, POST, PUT ou DELETE."]);
?>
