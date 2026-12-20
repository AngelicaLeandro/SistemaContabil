# Guia de Contribuição

Este é um projeto privado. Somente integrantes autorizados da equipe podem contribuir; contribuições externas não serão aceitas.

## Fluxo de trabalho

### 1. Clone o repositório localmente
```bash
git clone https://github.com/AngelicaLeandro/SistemaContabil.git
cd SistemaContabil
```

### 2. Crie uma nova **branch**

| Branch | Uso | Sai de | Volta para |
|---|---|---|---|
| `main` | Versões estáveis e entregas | — | — |
| `develop` | Integração do trabalho em andamento | `main` | — |
| `feature/nome` | Nova funcionalidade ou tarefa | `develop` | `develop` |
| `release/versao` | Preparação de uma entrega | `develop` | `main` e `develop` |
| `hotfix/nome` | Correção urgente em uma entrega | `main` | `main` e `develop` |

```bash
git checkout develop
git pull
git checkout -b feature/nome-da-tarefa
```

### 3. Faça o commit 

```bash
git add caminho/do/arquivo
git commit -m "feat: descrição da mudança"
git push -u origin feature/nome-da-tarefa
```

### 4. Crie um **Pull Request**
Abra o Pull Request da sua `feature` para a `develop`, explicando a mudança. Após a aprovação da equipe, deverá ser feito o merge.

## Convenção de Commits

| Tipo de Commit | Descrição | Exemplo |
|---|---|---|
| `feat` | Adiciona uma nova funcionalidade ao projeto. | `feat: adiciona formulário de manifestação` |
| `fix` | Corrige um bug ou problema no projeto. | `fix: corrige validação de e-mail` |
| `docs` | Altera a documentação do projeto. | `docs: atualiza README` |
| `style` | Formata o código, sem alterar o comportamento. | `style: ajusta indentação` |
| `refactor` | Reorganiza o código, sem alterar o comportamento. | `refactor: simplifica serviço de usuários` |
| `test` | Adiciona ou modifica testes no projeto. | `test: adiciona teste do formulário` |
