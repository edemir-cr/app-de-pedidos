import { useEffect, useState } from 'react';
import { FlatList, Text, View } from 'react-native';
import { Pedido, Status } from '../models/tipos';
import { avancar, listar } from '../services/pedidos';
import { Botao, s } from '../components/ui';
import { reais } from '../utils/formato';

const STATUS: Record<Status, string> = { recebido: 'Recebido', preparando: 'Preparando', saiu: 'Saiu para entrega', entregue: 'Entregue' };

export default function Pedidos() {
  const [lista, setLista] = useState<Pedido[]>([]);
  useEffect(() => { listar().then(setLista); }, []);

  return (
    <FlatList
      data={lista}
      keyExtractor={(p) => String(p.id)}
      contentContainerStyle={s.conteudo}
      ListHeaderComponent={<Text style={s.titulo}>Meus pedidos</Text>}
      ListEmptyComponent={<Text style={s.suave}>Nenhum pedido ainda.</Text>}
      renderItem={({ item }) => (
        <View style={s.cartao}>
          <View style={s.linha}>
            <Text style={s.forte}>Pedido {item.id}</Text>
            <Text style={s.ok}>{STATUS[item.status]}</Text>
          </View>
          <Text style={s.suave}>{item.itens}</Text>
          <Text style={s.suave}>{item.endereco}</Text>
          <Text style={s.forte}>{reais(item.total)}</Text>
          {item.status !== 'entregue' && <Botao titulo="Avançar status" claro onPress={() => avancar(item.id).then(setLista)} />}
        </View>
      )}
    />
  );
}
