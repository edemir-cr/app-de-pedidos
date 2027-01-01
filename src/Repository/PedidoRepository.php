<?php // Camada de dados: somente SQL
class PedidoRepository {
    public function produto(int $id): ?array { return q('SELECT id,nome,preco,estoque FROM produtos WHERE id=? FOR UPDATE', [$id])->fetch() ?: null; }
    public function cardapio(): array { return q('SELECT * FROM produtos ORDER BY categoria,nome')->fetchAll(); }
    public function inserir(int $usuario, string $endereco, float $total): int {
        q('INSERT INTO pedidos (usuario_id,origem,endereco,total) VALUES (?,"delivery",?,?)', [$usuario, $endereco, $total]);
        return (int)db()->lastInsertId();
    }
    public function inserirItem(int $pedido, int $produto, int $qtd, $preco): void {
        q('INSERT INTO pedido_itens VALUES (?,?,?,?)', [$pedido, $produto, $qtd, $preco]);
        q('UPDATE produtos SET estoque=estoque-? WHERE id=?', [$qtd, $produto]);
    }
    public function status(int $id): ?string { return q('SELECT status FROM pedidos WHERE id=? FOR UPDATE', [$id])->fetchColumn() ?: null; }
    public function gravarStatus(int $id, string $s): void { q('UPDATE pedidos SET status=? WHERE id=?', [$s, $id]); }
    public function devolverEstoque(int $id): void { q('UPDATE produtos p JOIN pedido_itens i ON i.produto_id=p.id SET p.estoque=p.estoque+i.qtd WHERE i.pedido_id=?', [$id]); }
    public function listar(?int $usuario): array {
        $sql = 'SELECT p.*, u.nome cliente, (SELECT GROUP_CONCAT(CONCAT(i.qtd,"x ",pr.nome) SEPARATOR ", ") FROM pedido_itens i JOIN produtos pr ON pr.id=i.produto_id WHERE i.pedido_id=p.id) itens FROM pedidos p LEFT JOIN usuarios u ON u.id=p.usuario_id';
        return ($usuario === null ? q("$sql ORDER BY p.id DESC LIMIT 100") : q("$sql WHERE p.usuario_id=? ORDER BY p.id DESC LIMIT 50", [$usuario]))->fetchAll();
    }
}
