# SERCON — versão integrada ao MySQL (XAMPP)

Esta versão substitui a conexão SQLite por PDO/MySQL e mantém as telas e funcionalidades existentes:
- cadastro de empresas com validação de CNPJ;
- consulta e pesquisa por razão social, CNPJ ou UF;
- edição;
- exclusão definitiva com tela de confirmação;
- seleção e registro do último acesso.

A apuração automatizada de DAE 058-2 ainda não está implementada neste incremento.

## 1. Pré-requisitos
- XAMPP instalado;
- Apache e MySQL iniciados no painel do XAMPP;
- PHP com `pdo_mysql` habilitado.

Para conferir a extensão, abra `http://localhost/dashboard/phpinfo.php` (ou crie temporariamente um arquivo PHP com `<?php phpinfo();`) e procure por `pdo_mysql`. No XAMPP, normalmente ela já vem habilitada. Se necessário, confira `extension=pdo_mysql` no `php.ini` e reinicie o Apache.

## 2. Usar o banco de dados que você já tem
1. Inicie MySQL no XAMPP.
2. Abra `http://localhost/phpmyadmin/`.
3. Identifique o nome exato do banco de dados que você quer usar. Esta versão não cria, renomeia nem substitui seu banco.
4. O projeto já está configurado para usar o banco `sercon` que você criou.
5. Se o usuário/senha do MySQL forem diferentes do padrão do XAMPP, ajuste `DB_USER` e `DB_PASS`. Padrão comum do XAMPP: usuário `root` e senha vazia.

## 3. Criar a tabela do SERCON
1. No phpMyAdmin, clique no banco existente que será usado pelo SERCON.
2. Abra a aba **Importar**.
3. Selecione o arquivo `database_mysql.sql` que acompanha o projeto e clique em **Importar/Executar**.
4. O script cria a tabela `empresas`. Ele não apaga dados e não cria outro banco.

Se já existir uma tabela `empresas`, não importe sem antes verificar sua estrutura e fazer backup. `CREATE TABLE IF NOT EXISTS` não altera uma tabela já existente.

## 4. Instalar no XAMPP
1. Extraia a pasta `sercon_php` para `C:\\xampp\\htdocs\\`.
2. Inicie Apache e MySQL no painel do XAMPP.
3. O arquivo `config/database.php` já aponta para o banco `sercon`. Como você já criou a tabela, não precisa importá-la novamente.
4. Acesse `http://localhost/sercon_php/`.

## 5. Observações
- O projeto não insere empresas fictícias automaticamente no banco.
- A exclusão é definitiva e exige confirmação.
- Faça backup do banco antes de alterações estruturais.
- Se o MySQL não iniciar, resolva isso no painel/logs do XAMPP antes de testar o SERCON.
