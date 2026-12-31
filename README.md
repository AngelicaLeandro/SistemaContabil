<h1 align="center">Sistema de Análise Fiscal e Apuração de DAE — SERCON</h1>

## Sobre o projeto

Sistema em **Laravel 12** com interface responsiva (**Blade + Tailwind CSS**) construído usando:
- [sistema_previa.html](file:///C:/xampp/htdocs/SistemaContabil/sercon_php/sistema_previa.html) como parâmetro visual e de experiência de uso;
- [modelo_completo_sistema.pdf](file:///C:/xampp/htdocs/SistemaContabil/sercon_php/modelo_completo_sistema.pdf) como referência técnica da arquitetura de dados e regras de integridade.

> A pasta `sercon_php/` foi mantida intacta como referência da versão anterior em PHP puro.

## Escopo implementado nesta entrega

- **Central de Empresas (Hub)**: acesso rápido às empresas recentes, resumos globais demonstrativos, busca instantânea via modal (`Selecionar Empresa`) e menu responsivo para telas menores.
- **CRUD completo de Empresas**: listagem com busca por razão social/CNPJ/UF e filtros, cadastro com validação de dígitos verificadores do CNPJ e unicidade, edição com abas (`Dados Cadastrais` e `Histórico Tributário`) e exclusão definitiva com tela de confirmação.
- **Histórico Tributário (`TRIBUTACAO_EMPRESA`)**: controle temporal separado da tabela `EMPRESA`, exigência condicional de enquadramento (`MEI`, `ME`, `EPP`) para **Simples Nacional** e validação de não sobreposição de períodos (`data_inicio` / `data_fim`).
- **Dashboard Fiscal (dados fictícios/demonstrativos)**: KPIs, filtros por competência/finalidade/status, tabela responsiva (com cards em telas menores) e modal de prévia das análises.

## Entidades do banco criadas (fase atual)

Seguindo fielmente o modelo relacional de `modelo_completo_sistema.pdf`:
1. `uf` (27 estados brasileiros via seeder)
2. `regime_tributario` (`Simples Nacional`, `Lucro Presumido`, `Lucro Real`)
3. `enquadramento` (`MEI`, `ME`, `EPP`)
4. `empresa` (`id_empresa`, `cnpj`, `razao_social`, `ie`, `id_uf`, `ultimo_acesso`, timestamps)
5. `tributacao_empresa` (`id_tributacao_empresa`, `id_empresa`, `id_regime`, `id_enquadramento`, `data_inicio`, `data_fim`, timestamps)

## Configuração local (XAMPP / MySQL)

1. Inicie o **MySQL** no painel do XAMPP e garanta que o banco `sercon` exista (ou altere o nome em `DB_DATABASE`).
2. Ajuste o arquivo `.env` na raiz do projeto (modelo pronto em `.env.example`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sercon
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
```

3. Execute as migrations e os seeders das tabelas de referência:

```bash
php artisan migrate
php artisan db:seed
```

4. *(Opcional)* Para popular 3 empresas de demonstração com histórico tributário:

```bash
php artisan db:seed --class=EmpresaDemoSeeder
```

5. Inicie o servidor local (não há build de Vite/Node necessário — o Tailwind é carregado diretamente via CDN):

```bash
php artisan serve
```

Acesse `http://127.0.0.1:8000`.

## Testes automatizados

Os testes utilizam SQLite em memória (configurado em `phpunit.xml`) para não interferir no banco MySQL:

```bash
php artisan test
```

## Próximas etapas previstas

As demais 17 entidades do modelo completo (`FORNECEDOR`, `TRIBUTACAO_FORNECEDOR`, `REGRA_CALCULO`, `PAUTA_FISCAL`, `CLASSIFICACAO_FISCAL`, `PARAMETRO_CLASSIFICACAO`, `CODIGO_BARRAS`, `ALIQUOTA_INTERESTADUAL`, `NOTA_FISCAL`, `ITEM_NOTA`, `FINALIDADE_AQUISICAO`, `ANALISE_FISCAL`, `CLASSIFICACAO_ITEM`, `RESULTADO_CALCULO`, `GRUPO_CALCULO`, `ITEM_CALCULADO`, `PARAMETRO_ITEM_CALCULADO`), a importação de XML e o motor de cálculo DAE 058-2 ficam preparados para os próximos incrementos.
