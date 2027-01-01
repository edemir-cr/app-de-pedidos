<?php // API usada pelo aplicativo React Native
require __DIR__ . '/../includes/lib.php';
foreach (['Repository/PedidoRepository', 'Service/PedidoService'] as $c) require __DIR__ . "/../src/$c.php";
header("Content-Type: application/json; charset=utf-8");
function sair_com(int $codigo, $dados): void { http_response_code($codigo); echo json_encode($dados, JSON_UNESCAPED_UNICODE); exit; }
$rota = $_GET["r"] ?? "";
$post = $_SERVER["REQUEST_METHOD"] === "POST";
// Só aceita JSON: um formulário de outro site não consegue enviar esse tipo.
if ($post && !str_starts_with($_SERVER["CONTENT_TYPE"] ?? "", "application/json")) sair_com(415, ["erro" => "Envie JSON."]);
$dados = $post ? (json_decode(file_get_contents("php://input"), true) ?: []) : [];
if ($rota === "entrar" && $post) {
    $u = q("SELECT id,nome,senha,papel FROM usuarios WHERE email=?", [(string)($dados["email"] ?? "")])->fetch();
    if (!$u || !password_verify((string)($dados["senha"] ?? ""), $u["senha"])) { sleep(1); sair_com(401, ["erro" => "E-mail ou senha incorretos."]); }
    session_regenerate_id(true); unset($u["senha"]); $_SESSION["u"] = $u; sair_com(200, $u);
}
if ($rota === "sair" && $post) { $_SESSION = []; session_destroy(); sair_com(200, ["ok" => true]); }
if (!usuario()) sair_com(401, ["erro" => "Faça login."]);
$servico = new PedidoService(); $u = usuario();
if ($rota === "cardapio") sair_com(200, (new PedidoRepository())->cardapio());
if ($rota === "pedidos" && !$post) sair_com(200, $servico->listar($u["id"]));
if ($rota === "pedidos") {
    $end = trim((string)($dados["endereco"] ?? ""));
    $itens = array_filter(array_map("intval", (array)($dados["itens"] ?? [])), fn($n) => $n > 0 && $n <= 50);
    if (!$itens || $end === "") sair_com(422, ["erro" => "Escolha pelo menos um item e informe o endereço."]);
    try { sair_com(201, ["id" => $servico->criar($u["id"], $itens, $end)]); }
    catch (DomainException $x) { sair_com(409, ["erro" => $x->getMessage()]); }
}
sair_com(404, ["erro" => "Rota não encontrada."]);
