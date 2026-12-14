# Arquitetura e escopo técnico

## Organização do código

frontend/src/app/services: clientes HTTP; backend/config/database.php: PDO; backend/vendas: transações; demais diretórios backend: cadastros e consultas.

## Fluxo de execução

```text
React --> serviços HTTP --> PHP PDO --> MySQL
```

## Estado da implementação

A integração integral e autenticação não foram homologadas; relatórios PHP incompletos. PR #1 propõe controles HTTP e estoque transacional.

A descrição considera a branch principal e identifica separadamente propostas em revisão. Um pull request não comprova que uma alteração foi integrada ou testada.

## Validação para entrega

npm ci e npm run build no frontend; php -l nos endpoints; testar schema real, transações InnoDB, estoque concorrente, estorno e autenticação em banco isolado.

## Decisões de manutenção

Preservar compatibilidade e arquivos de usuários, revisar alterações por pull request quando houver impacto funcional e registrar somente resultados de testes efetivamente executados. Não incluir credenciais, dados de clientes ou artefatos de produção no repositório.
