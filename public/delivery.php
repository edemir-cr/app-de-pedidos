<?php require __DIR__ . '/../includes/lib.php';
foreach (['Repository/PedidoRepository', 'Service/PedidoService'] as $c) require __DIR__ . "/../src/$c.php";
$servico = new PedidoService();
$erro = '';
if (conferir_post()) {
    $u = exigir_login(); $end = trim($_POST['endereco'] ?? '');
    $itens = array_filter(array_map('intval', (array)($_POST['qtd'] ?? [])), fn($n) => $n > 0 && $n <= 50);
    if (!$itens || $end === '') $erro = 'Escolha pelo menos um item e informe o endereço.';
    else try { ir('pedidos.php?novo=' . $servico->criar($u['id'], $itens, $end)); }
    catch (DomainException $x) { $erro = $x->getMessage(); }
}
$menu = [];
foreach ((new PedidoRepository())->cardapio() as $p) $menu[$p['categoria']][] = $p;
topo('Cardápio', 'uva'); if ($erro) echo '<p class="aviso">' . e($erro) . '</p>'; ?>
<form method="post" id="pedido" class="loja"><?= campo_token() ?><div>
<?php foreach ($menu as $cat => $ps): ?><h2><?= e($cat) ?></h2><div class="grade"><?php foreach ($ps as $p): ?>
<div class="cartao"><h3><?= e($p['nome']) ?></h3><p><?= e($p['descricao']) ?></p><strong><?= rs($p['preco']) ?></strong>
<?php if ($p['estoque'] > 0): ?><div class="qtd"><button type="button" data-passo="-1" aria-label="Tirar um">−</button><input name="qtd[<?= $p['id'] ?>]" value="0" type="number" min="0" max="<?= min(50, $p['estoque']) ?>" data-preco="<?= $p['preco'] ?>" aria-label="Quantidade de <?= e($p['nome']) ?>"><button type="button" data-passo="1" aria-label="Somar um">+</button></div>
<?php else: ?><p class="aviso">Esgotado</p><?php endif ?></div><?php endforeach ?></div><?php endforeach ?></div>
<aside class="cartao"><h2>Seu pedido</h2><p class="total" id="total">R$ 0,00</p><label>Endereço de entrega<input name="endereco" maxlength="200" required></label>
<?= usuario() ? '<button>Fazer pedido</button>' : '<a class="botao" href="entrar.php">Entre para pedir</a>' ?></aside></form><?php
fim();
