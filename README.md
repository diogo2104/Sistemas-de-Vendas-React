# Sistema de Vendas — React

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

O frontend da branch principal utiliza `http://localhost/backend` em `frontend/src/app/services/api.ts`. Sirva o diretório PHP nesse caminho ou ajuste a configuração local de desenvolvimento. O backend da branch principal utiliza PDO MySQL; revise a configuração em `backend/config/database.php` apenas com uma conta e base descartáveis. A configuração atual não é adequada para exposição pública.

O [PR #1](https://github.com/diogo2104/Sistemas-de-Vendas-React/pull/1) propõe variáveis `DB_*`, origens permitidas e URL pública configurável no frontend. Essas opções pertencem à revisão e não devem ser confundidas com a versão principal. Os arquivos de relatórios PHP ainda não implementam consultas completas.

[Arquitetura e critérios de validação](docs/architecture-overview.md)

## Estado e próximos passos
Projeto de portfólio em desenvolvimento. O backend contém endpoints e operações com MySQL, mas a integração completa com o frontend e os controles de acesso ainda precisam ser validados. Configure uma base de testes e uma conta de banco com privilégios mínimos; não publique credenciais reais. O workflow de CI verifica a build do frontend e a sintaxe PHP; não substitui testes de integração nem homologação comercial.

**Autor:** Diogo Alessandro de Paula.

## Configuração do backend PHP

Nesta proposta de atualização, o processo PHP deve receber `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` e, opcionalmente, `DB_PORT` (padrão 3306). Configure essas variáveis no serviço de hospedagem ou no ambiente do processo local. O PHP não carrega arquivos `.env` automaticamente. Use uma conta MySQL específica da aplicação com privilégios mínimos e senha própria. Não utilize uma conta administrativa nem publique valores reais. A alteração exige preparar o ambiente antes de atualizar uma instalação existente. Valide a conexão com uma base de testes isolada antes de integrar a mudança.

## Segurança da API e testes

As alterações desta branch exigem configurar também `API_ALLOWED_ORIGINS` com as origens exatas permitidas, separadas por vírgulas (por exemplo, `http://localhost:5173`). Informe o endereço exibido pelo Vite se a porta mudar. As requisições de escrita devem enviar `Content-Type: application/json` e um objeto JSON. As consultas utilizam GET. As operações de atualização aceitam PUT ou POST, e as de exclusão aceitam DELETE ou POST, preservando os serviços existentes do frontend. A resposta a OPTIONS não depende do banco.

Para executar verificações locais, a partir da raiz, com PHP CLI 8.3+ e Python 3:

```sh
php backend/tests/sale_validation_test.php
php backend/vendas/money_test.php
python3 backend/tests/http_helper_test.py
python3 backend/tests/database_config_test.py
```

A revisão limita JSON a 1 MiB e 64 níveis, calcula valores em centavos e impede a exclusão de vendas com recebíveis não pendentes. A validação de vendas agrega as quantidades de itens repetidos por produto, bloqueia os registros em ordem de identificador na transação e verifica o saldo antes da baixa. O estorno bloqueia a venda e os produtos antes de devolver as quantidades. Esses controles pressupõem tabelas transacionais InnoDB e precisam ser testados com a estrutura MySQL real.

**Limites e homologação:** CORS não substitui autenticação nem autorização. Não exponha o backend publicamente com dados reais até implementar e testar esses controles. Os endpoints em `backend/relatorios/` estão vazios; não representam relatórios persistentes prontos. A integração com MySQL, concorrência, estorno de contas pagas, precisão monetária, migrações, validação integral de cadastros, integração frontend/backend e execução remota da CI continuam pendentes de homologação. Os testes locais de validação e do helper HTTP não provam o funcionamento de todos os endpoints com banco.

O endereço atual do backend no frontend continua disponível como padrão de desenvolvimento. Para mudar o destino, configure `VITE_API_BASE_URL` no ambiente de build (apenas URL pública, nunca credenciais). O servidor deve permitir explicitamente a origem correspondente.
