import { useState } from 'react';
import { SafeAreaView, StatusBar, View } from 'react-native';
import Login from './src/screens/Login';
import Cardapio from './src/screens/Cardapio';
import Pedidos from './src/screens/Pedidos';
import { api, Usuario } from './src/services/api';
import { Botao, s } from './src/components/ui';

export default function App() {
  const [usuario, setUsuario] = useState<Usuario | null>(null);
  const [tela, setTela] = useState('cardapio');
  const sair = () => api('sair', {}).finally(() => setUsuario(null));

  return (
    <SafeAreaView style={s.tela}>
      <StatusBar barStyle="dark-content" />
      {!usuario ? <Login aoEntrar={setUsuario} /> : (
        <View style={{ flex: 1 }}>
          {tela === 'cardapio' ? <Cardapio aoPedir={() => setTela('pedidos')} /> : <Pedidos />}
          <View style={[s.linha, { padding: 12, justifyContent: 'center' }]}>
            <Botao titulo="Cardápio" claro={tela !== 'cardapio'} onPress={() => setTela('cardapio')} />
            <Botao titulo="Meus pedidos" claro={tela !== 'pedidos'} onPress={() => setTela('pedidos')} />
            <Botao titulo="Sair" claro onPress={sair} />
          </View>
        </View>
      )}
    </SafeAreaView>
  );
}
