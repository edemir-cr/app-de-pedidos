<?php // Camada de regras de negócio
class PedidoService {
    const STATUS = ['recebido' => 'Recebido', 'preparando' => 'Preparando', 'saiu' => 'Saiu para entrega', 'entregue' => 'Entregue', 'cancelado' => 'Cancelado'];
    public function __construct(private PedidoRepository $repo = new PedidoRepository()) {}

    public function criar(int $usuario, array $itens, string $endereco): int {
        db()->beginTransaction();
        try {
            $total = 0; $linhas = [];
            foreach ($itens as $id => $n) {
                $p = $this->repo->produto((int)$id);
                if (!$p || $p['estoque'] < $n) throw new DomainException('Sem estoque suficiente de ' . ($p['nome'] ?? 'um item') . '.');
                $total += $p['preco'] * $n; $linhas[] = [$p['id'], $n, $p['preco']];
            }
            $pedido = $this->repo->inserir($usuario, mb_substr($endereco, 0, 200), $total);
            foreach ($linhas as $l) $this->repo->inserirItem($pedido, ...$l);
            db()->commit();
            return $pedido;
        } catch (Throwable $x) { db()->rollBack(); throw $x; }
    }
    public function mudarStatus(int $id, string $novo): void {
        db()->beginTransaction();
        $antes = $this->repo->status($id);
        if (isset(self::STATUS[$novo]) && $antes && $antes !== 'cancelado') {
            $this->repo->gravarStatus($id, $novo);
            if ($novo === 'cancelado') $this->repo->devolverEstoque($id);
        }
        db()->commit();
    }
    public function listar(?int $usuario): array { return $this->repo->listar($usuario); }
}
