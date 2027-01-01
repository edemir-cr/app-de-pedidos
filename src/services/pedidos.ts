import { Carrinho, Pedido, Status } from '../models/tipos';
import { gravar, ler } from '../repositories/armazem';
import { cardapio } from '../repositories/cardapio';

const CHAVE = 'pedidos';
const PROXIMO: Record<Status, Status> = { recebido: 'preparando', preparando: 'saiu', saiu: 'entregue', entregue: 'entregue' };

export const total = (itens: Carrinho) => cardapio.reduce((soma, p) => soma + p.preco * (itens[p.id] || 0), 0);
export const listar = () => ler<Pedido[]>(CHAVE, []);

export async function criar(itens: Carrinho, endereco: string) {
  const escolhidos = cardapio.filter((p) => itens[p.id] > 0);
  if (!escolhidos.length || !endereco.trim()) throw new Error('Escolha pelo menos um item e informe o endereço.');
  const lista = await listar();
  const novo: Pedido = {
    id: (lista[0]?.id ?? 0) + 1,
    itens: escolhidos.map((p) => `${itens[p.id]}x ${p.nome}`).join(', '),
    total: total(itens),
    endereco: endereco.trim(),
    status: 'recebido',
  };
  await gravar(CHAVE, [novo, ...lista]);
}

export async function avancar(id: number) {
  const lista = (await listar()).map((p) => (p.id === id ? { ...p, status: PROXIMO[p.status] } : p));
  await gravar(CHAVE, lista);
  return lista;
}
