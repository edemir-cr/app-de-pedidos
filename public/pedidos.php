<?php require __DIR__ . '/../includes/lib.php';
foreach (['Repository/PedidoRepository', 'Service/PedidoService'] as $c) require __DIR__ . "/../src/$c.php";
$servico = new PedidoService();
$u = exigir_login(); $passos = PedidoService::STATUS;
if (conferir_post() && admin()) { $servico->mudarStatus((int)$_POST['id'], $_POST['status'] ?? ''); ir('pedidos.php'); }
$lista = $servico->listar(admin() ? null : $u['id']);
$n = 0; topo(admin() ? 'Painel de pedidos' : 'Meus pedidos'); if (isset($_GET['novo'])) echo '<p class="ok">Pedido enviado.</p>'; $n = 0; ?>
<div class="grade"><?php foreach ($lista as $p): $n++ ?><article class="cartao"><h3>Pedido <?= $p['id'] ?> <span class="etiqueta <?= e($p['status']) ?>"><?= e($passos[$p['status']]) ?></span></h3>
<p><?= e($p['itens']) ?></p><p><?= e($p['origem'] === 'balcao' ? 'Balcão' : $p['endereco']) ?><?= admin() && $p['cliente'] ? ' (' . e($p['cliente']) . ')' : '' ?></p><strong><?= rs($p['total']) ?></strong>
<?php if (admin() && $p['status'] !== 'cancelado'): ?><form method="post" class="linha"><?= campo_token() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><select name="status" aria-label="Novo status"><?php foreach ($passos as $k => $v) echo '<option value="' . $k . '"' . ($k === $p['status'] ? ' selected' : '') . '>' . $v . '</option>'; ?></select><button>Atualizar</button></form><?php endif ?></article><?php endforeach ?></div>
<?php if (!$n) echo '<p>Nenhum pedido ainda. <a href="delivery.php">Abrir o cardápio</a></p>';
fim();
