import { useEffect, useState } from 'react';
import { ScrollView, Text, View } from 'react-native';
import { api, Produto, reais } from '../services/api';
import { Botao, Campo, s } from '../components/ui';

export default function Cardapio({ aoPedir }: { aoPedir: () => void }) {
  const [produtos, setProdutos] = useState<Produto[]>([]);
  const [itens, setItens] = useState<Record<number, number>>({});
  const [endereco, setEndereco] = useState('');
  const [erro, setErro] = useState('');

  useEffect(() => { api<Produto[]>('cardapio').then(setProdutos).catch((e: Error) => setErro(e.message)); }, []);

  const mudar = (id: number, passo: number) => setItens((atual) => ({ ...atual, [id]: Math.max(0, Math.min(50, (atual[id] || 0) + passo)) }));
  const total = produtos.reduce((soma, p) => soma + Number(p.preco) * (itens[p.id] || 0), 0);
  const pedir = () => api('pedidos', { itens, endereco }).then(aoPedir).catch((e: Error) => setErro(e.message));

  return (
    <ScrollView contentContainerStyle={s.conteudo}>
      <Text style={s.titulo}>Cardápio</Text>
      {produtos.map((p) => (
        <View key={p.id} style={s.cartao}>
          <Text style={s.forte}>{p.nome}</Text>
          <Text style={s.suave}>{p.descricao}</Text>
          <View style={s.linha}>
            <Text style={s.forte}>{reais(p.preco)}</Text>
            <View style={s.linha}>
              <Botao titulo="−" claro onPress={() => mudar(p.id, -1)} />
              <Text style={s.forte}>{itens[p.id] || 0}</Text>
              <Botao titulo="+" onPress={() => mudar(p.id, 1)} />
            </View>
          </View>
        </View>
      ))}
      <Campo placeholder="Endereço de entrega" value={endereco} onChangeText={setEndereco} autoCapitalize="sentences" />
      {!!erro && <Text style={s.erro}>{erro}</Text>}
      <Botao titulo={`Fazer pedido · ${reais(total)}`} onPress={pedir} />
    </ScrollView>
  );
}
