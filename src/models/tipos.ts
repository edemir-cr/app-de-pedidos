export type Produto = { id: number; nome: string; descricao: string; preco: number };
export type Status = 'recebido' | 'preparando' | 'saiu' | 'entregue';
export type Pedido = { id: number; itens: string; total: number; endereco: string; status: Status };
export type Carrinho = Record<number, number>;
