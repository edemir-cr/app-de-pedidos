import { useState } from 'react';
import { SafeAreaView, StatusBar, View } from 'react-native';
import Cardapio from './src/screens/Cardapio';
import Pedidos from './src/screens/Pedidos';
import { Botao, s } from './src/components/ui';

export default function App() {
  const [tela, setTela] = useState<'cardapio' | 'pedidos'>('cardapio');

  return (
    <SafeAreaView style={s.tela}>
      <StatusBar barStyle="dark-content" />
      <View style={{ flex: 1 }}>
        {tela === 'cardapio' ? <Cardapio aoPedir={() => setTela('pedidos')} /> : <Pedidos />}
        <View style={[s.linha, { padding: 12, justifyContent: 'center' }]}>
          <Botao titulo="Cardápio" claro={tela !== 'cardapio'} onPress={() => setTela('cardapio')} />
          <Botao titulo="Meus pedidos" claro={tela !== 'pedidos'} onPress={() => setTela('pedidos')} />
        </View>
      </View>
    </SafeAreaView>
  );
}
