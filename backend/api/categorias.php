<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../config_token.php";
require_once __DIR__ . "/../dao/CategoriaDAO.php";

function responderCategorias($codigo, $dados)
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$cabecalhos = function_exists("getallheaders") ? getallheaders() : [];
$autorizacao = "";
foreach ($cabecalhos as $nome => $valor) {
    if (strtolower($nome) === "authorization") {
        $autorizacao = $valor;
        break;
    }
}

if (!preg_match('/^Bearer\\s+(.+)$/i', $autorizacao, $partes) || !hash_equals(API_TOKEN, trim($partes[1]))) {
    responderCategorias(401, ["erro" => "Acesso não autorizado. Informe um token Bearer válido."]);
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    responderCategorias(405, ["erro" => "Método não permitido. Utilize GET."]);
}

try {
    $dao = new CategoriaDAO();
    responderCategorias(200, $dao->listar());
} catch (PDOException $e) {
    responderCategorias(500, ["erro" => "Não foi possível consultar as categorias."]);
}
?>
