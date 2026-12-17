# Sistema de Vendas — React

**Resumo técnico:** Projeto de gestão comercial com React, PHP/PDO e MySQL.

**Para revisão de código:** [Arquitetura](docs/architecture-overview.md) · [Segurança](SECURITY.md) · [Revisão em andamento](https://github.com/diogo2104/Sistemas-de-Vendas-React/pull/1) · [CI](https://github.com/diogo2104/Sistemas-de-Vendas-React/actions)

**Validação (17/12/2026):** A revisão inclui validação de valores e configuração de banco; autenticação, integração MySQL e build completas pendentes. As alterações do PR não equivalem a uma versão homologada.

Projeto de interface web para gestão comercial e acompanhamento das operações de venda.

## Interface
A estrutura de componentes inclui catálogo de produtos, carrinho, telas de vendas, clientes, estoque e relatórios, além de painéis e gráficos. A presença de uma tela não garante que a operação esteja integrada a um backend persistente.

## Tecnologias
React, TypeScript e Vite; componentes Radix UI, gráficos Recharts, PHP com PDO e MySQL.

## Executar o frontend
```sh
cd frontend
npm ci
npm run dev
```

Abra o endereço exibido no terminal. Para gerar a build: `npm run build`.

## Estrutura
- `frontend/`: interface web e componentes React.
- `backend/`: endpoints PHP para categorias, clientes, fornecedores, produtos, vendas, dashboard e relatórios; conexão PDO/MySQL em `backend/config/database.php`.

## Configuração de desenvolvimento

O frontend da branch principal utiliza `http://localhost/backend` em `frontend/src/app/services/api.ts`. Sirva o diretório PHP nesse caminho ou ajuste a configuração local de desenvolvimento. O backend atual utiliza PDO MySQL; revise a configuração em `backend/config/database.php` apenas com uma conta e base descartáveis. A configuração atual não é adequada para exposição pública.

O [PR #1](https://github.com/diogo2104/Sistemas-de-Vendas-React/pull/1) propõe variáveis `DB_*`, origens permitidas e URL pública configurável no frontend. Essas opções pertencem à revisão e não devem ser confundidas com a versão principal. Os arquivos de relatórios PHP ainda não implementam consultas completas.

[Arquitetura e critérios de validação](docs/architecture-overview.md)

## Estado e próximos passos
Projeto de portfólio em desenvolvimento. O backend contém endpoints e operações com MySQL, mas a integração completa com o frontend e os controles de acesso ainda precisam ser validados. Configure uma base de testes e uma conta de banco com privilégios mínimos; não publique credenciais reais. O workflow de CI verifica a build do frontend e a sintaxe PHP; não substitui testes de integração nem homologação comercial.

**Autor:** Diogo Alessandro de Paula.
