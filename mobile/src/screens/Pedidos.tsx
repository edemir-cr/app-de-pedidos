import { useEffect, useState } from 'react';
import { FlatList, Text, View } from 'react-native';
import { api, Pedido, reais } from '../services/api';
import { s } from '../components/ui';

const STATUS: Record<string, string> = { recebido: 'Recebido', preparando: 'Preparando', saiu: 'Saiu para entrega', entregue: 'Entregue', cancelado: 'Cancelado' };

export default function Pedidos() {
  const [lista, setLista] = useState<Pedido[]>([]);
  const [erro, setErro] = useState('');
  const [carregando, setCarregando] = useState(true);

  const carregar = () => api<Pedido[]>('pedidos').then((d) => { setLista(d); setErro(''); }).catch((e: Error) => setErro(e.message)).finally(() => setCarregando(false));
  useEffect(() => { carregar(); }, []);

  return (
    <FlatList
      data={lista}
      keyExtractor={(p) => String(p.id)}
      refreshing={carregando}
      onRefresh={carregar}
      contentContainerStyle={s.conteudo}
      ListHeaderComponent={<Text style={s.titulo}>Meus pedidos</Text>}
      ListEmptyComponent={<Text style={erro ? s.erro : s.suave}>{erro || 'Nenhum pedido ainda.'}</Text>}
      renderItem={({ item }) => (
        <View style={s.cartao}>
          <View style={s.linha}>
            <Text style={s.forte}>Pedido {item.id}</Text>
            <Text style={s.ok}>{STATUS[item.status]}</Text>
          </View>
          <Text style={s.suave}>{item.itens}</Text>
          <Text style={s.forte}>{reais(item.total)}</Text>
        </View>
      )}
    />
  );
}
