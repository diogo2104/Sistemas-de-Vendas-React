# Sistema de Vendas — React

Projeto de interface web para gestão comercial e acompanhamento das operações de venda.

## Interface
A estrutura de componentes inclui catálogo de produtos, carrinho, telas de vendas, clientes, estoque e relatórios, além de painéis e gráficos. A presença de uma tela não garante que a operação esteja integrada a um backend persistente.

## Tecnologias
React, TypeScript e Vite; componentes Radix UI, gráficos Recharts, PHP com PDO e MySQL.

## Executar o frontend
```sh
cd frontend
npm install
npm run dev
```

Abra o endereço exibido no terminal. Para gerar a build: `npm run build`.

## Estrutura
- `frontend/`: interface web e componentes React.
- `backend/`: endpoints PHP para categorias, clientes, fornecedores, produtos, vendas, dashboard e relatórios; conexão PDO/MySQL em `backend/config/database.php`.

## Estado e próximos passos
Projeto de portfólio em desenvolvimento. O backend contém endpoints e operações com MySQL, mas a integração completa com o frontend e os controles de acesso ainda precisam ser validados. Configure uma base de testes e uma conta de banco com privilégios mínimos; não publique credenciais reais. O workflow de CI verifica a build do frontend e a sintaxe PHP; não substitui testes de integração nem homologação comercial.

**Autor:** Diogo Alessandro de Paula.
