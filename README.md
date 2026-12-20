<h1 align="center">Sistema de Análise Fiscal e Apuração de DAE </h1>

## 📌 Sobre o projeto

O sistema tem como objetivo processar e analisar arquivos XML de notas fiscais, utilizando informações armazenadas em uma base de dados para identificar regras de negócio, classificar operações e realizar os cálculos correspondentes.

A aplicação utilizará uma base de dados para armazenar informações essenciais ao processamento, incluindo:

- **Regras de cálculo: parâmetros e condições que determinam como cada cálculo deve ser realizado.

- **Produtos: informações necessárias para identificar e analisar os produtos presentes nas notas fiscais.

- **Tabelas auxiliares: dados complementares utilizados em cálculos e situações específicas.

## 🎯 Para quem estamos construindo

| Público | Necessidade atendida |
| --- | --- |
| Escritório de contabilidade | Auomação de cálculos e conferências fiscais. reduzindo o tempo gasto em atividades repetidas |

## 🧩 Funcionalidades previstas

- **Cadastros fiscais: gerenciamento de empresas, fornecedores, regimes tributários, produtos e regras de cálculo.
- **Parâmetros tributários: cadastro de alíquotas, classificações fiscais, MVAs e pautas fiscais.
- **Importação de arquivos XML: O sistema deve processar arquivos XML de NF-e de compra, verificando a unicidade da chave de
acesso de 44 dígitos para bloquear duplicidades, armazenando o arquivo original, os dados do
cabeçalho da nota e os valores originais de todos os itens.
- **Cálculos automatizados: aplicação das regras e dos parâmetros fiscais correspondentes a cada operação.
- **Exibição e agrupamento dos resultados: exibiçãodo valor total do DAE apurado, o detalhamento por grupos de
cálculo, a memória de cálculo individual de cada produto e o comparativo entre os valores originais do
XML e os valores calculados.