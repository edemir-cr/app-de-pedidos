<div align="center">

# 📱 Pedidos

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white) ![JavaScript](https://img.shields.io/badge/JavaScript-b8860b?style=for-the-badge&logo=javascript&logoColor=white) ![HTML e CSS](https://img.shields.io/badge/HTML%20%26%20CSS-E34F26?style=for-the-badge&logo=html5&logoColor=white)

</div>

## Para que serve
Aplicativo web, instalável no celular, para registrar e acompanhar pedidos.

## Aplicativo
O aplicativo em React Native (Expo) fica em `mobile/` e usa a API `public/api.php`.

```
cd public && php -S 0.0.0.0:8000      # servidor, na sua rede
cd mobile && cp env.exemplo .env      # coloque o IP do computador
npm install && npx expo start         # abra com o Expo Go
```

## Padrão do projeto
**Arquitetura em camadas**

```
public/           telas (apresentação)
src/Service/      regras de negócio
src/Repository/   acesso aos dados
includes/         conexão e funções comuns
database/         script do banco
```

## Tecnologias
- React Native (Expo)
PHP, MySQL, JavaScript, HTML e CSS.

---

<div align="center">

**Edemir de Carvalho Rodrigues**

</div>
