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

## Configuração do backend PHP

Nesta proposta de atualização, o processo PHP deve receber `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` e, opcionalmente, `DB_PORT` (padrão 3306). Configure essas variáveis no serviço de hospedagem ou no ambiente do processo local. O PHP não carrega arquivos `.env` automaticamente. Use uma conta MySQL específica da aplicação com privilégios mínimos e senha própria. Não utilize uma conta administrativa nem publique valores reais. A alteração exige preparar o ambiente antes de atualizar uma instalação existente. Valide a conexão com uma base de testes isolada antes de integrar a mudança.
