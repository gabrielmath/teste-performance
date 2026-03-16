# 1. Desafio Técnico: Performance e Visualização de Dados Massivos (Laravel)

Este projeto é um ambiente pré-configurado para um teste técnico de nível Pleno/Sênior. O banco de dados já contém um volume massivo de dados (Fabricantes, Marcas, Produtos e Histórico de Vendas de 25 meses) para testar a eficiência de código e performance de banco de dados.

## 1.1. 🚀 Como subir o projeto

1. **Clone o repositório** e entre na pasta.
2. **Suba os containers (Laravel Sail):**
    ```bash
    ./vendor/bin/sail up -d
    ```
3. **Instale as dependências do Composer:**
    ```bash
    ./vendor/bin/sail composer install
    ```
4. **Configure o ambiente:**
    ```bash
    ./vendor/bin/sail artisan key:generate
    ```
5. **Migrações e Dados (Opcional - Já deve estar populado):**
   _Nota: O banco contém milhões de registros. O comando abaixo pode levar +10 minutos._
    ```bash
    ./vendor/bin/sail artisan migrate:fresh --seed
    ```

### 1.1.1. 📊 Volume de Dados (Seed)

O seeder deste projeto foi projetado para simular um ambiente de produção de grande escala. Abaixo estão as quantidades médias de registros gerados:

- **Fabricantes:** 3.000 registros.
- **Marcas:** ~12.000 registros (média de 4 por fabricante).
- **Produtos:** **~13.200.000 registros** (média de 1.100 por marca).
- **Vendas (Sales):** ~56.250 registros (histórico de 25 meses, ~75 vendas/dia).
- **Itens de Venda (Carrinho):** ~1.687.500 registros (média de 30 itens por pedido).

### 1.1.2. 📦 Entrega do Projeto

Para que possamos realizar a avaliação técnica, você deve:

1.  Subir o seu projeto em um **repositório público no GitHub**.
2.  Garantir que todos os arquivos necessários para a execução estejam presentes.
3.  Enviar o link do repositório para o responsável pela sua avaliação.

---

## 📋 Especificação do Desafio (Prazo: 6 Horas)

Seu objetivo é criar um Dashboard de BI performático utilizando o **TALL Stack**, mas não se limitando a ele caso precise melhorar performance.

### 🛠️ Requisitos de Setup

1. Instalar e configurar **Livewire 3**.
2. Instalar e configurar **TallStack UI** ([Instalação](https://tallstackui.com/docs/v2/installation)).
3. Configurar **TailwindCSS v4**.

### 🖼️ Funcionalidades da Rota `/dashboards`

A rota deve conter duas abas principais (Tabs):

#### Aba 1: Visão de Inventário e Pedidos

- **Gráfico de Linha (Vendas):** Mostrar a quantidade de pedidos ao longo do tempo.
    - Filtros de período: Últimos 7 dias, Último mês, Últimos 3 meses.
- **Tabela de Produtos:**
    - Listagem performática (atenção ao volume de dados!).
    - Filtros: Fabricante e Marca.
    - **Lógica de Filtro:** O filtro de Marca deve ser dependente (reativo) ao Fabricante selecionado.

#### Aba 2: Performance de Marcas

- **Tabela de Vendas por Marca:** Uma tabela que agrupe e mostre o valor total vendido por cada Marca em cada mês (Pivot Table de tempo).
- **Gráfico de Empilhamento 100% (Stacked 100%):** Abaixo da tabela, um gráfico mostrando o acumulado dos últimos 3 meses. Cada coluna representa um mês (100%), dividida proporcionalmente pela participação de vendas de cada marca.

---

## 1.2. 🎯 O que será avaliado (Diferenciais de Senioridade)

1.  **Performance de Banco de Dados:**
    - Uso de **Eager Loading** para evitar problemas de N+1.
    - Uso de **Indexes** (se necessário criar novos via migration).
    - Eficiência nas queries de agregação (Sum/Count) em tabelas com milhões de linhas.
2.  **Modelagem de Dados:**
    - Identificar se a estrutura atual (1:N) é suficiente ou se deve ser refatorada para N:N (Tabelas Pivot) para melhorar a performance ou flexibilidade.
3.  **Experiência do Usuário (UX):**
    - Uso de placeholders/skeletons durante o carregamento de componentes Livewire pesados.
    - Interface limpa utilizando os componentes do TallStack UI.
4.  **Qualidade de Código:**
    - Uso de Strict Types e Clean Code.
    - Organização lógica entre Componentes Livewire e Models.

---

## 💡 Sugestão para o Candidato

O banco de dados possui dados simulados com variações de preço históricas (-5% a +10%). Certifique-atendimento que os cálculos de totalização de vendas utilizam o campo `price_at_purchase` da tabela `carrinho` e não o preço atual do produto.
você tem liberdade para criar mais estruturas, ou o que jugar necessário para entregar com boa performance

---

## 🚩 Estratégias de Solução

Para este desafio, explorei duas abordagens distintas para lidar com a agregação de dados massivos:

- **[Solução com Tabela de Resumo](https://github.com/gabrielmath/teste-performance/blob/develop/readme.md)**: Utiliza uma tabela comum e Jobs agendados para atualização periódica. (Foco em compatibilidade e controle via App).
- **[Solução com Materialized View (Oficial)](https://github.com/gabrielmath/teste-performance/blob/main/readme_mv.md)**: Utiliza recursos nativos do PostgreSQL para agregação e refresh concorrente. (Foco em performance bruta e integridade).

**Justificativa da Decisão Final (Materialized Views):**
Optei pelas Materialized Views como solução oficial (Branch Main) por ser uma estratégia mais robusta e performática no nível do banco de dados. Ela simplifica o código da aplicação ao delegar a complexidade da agregação ao PostgreSQL, permitindo atualizações atômicas e concorrentes que garantem que o usuário sempre visualize dados consistentes sem degradar a performance das queries de BI. Confesso já ter ouvido falar das "MVs" (Materialized Views), mas não tinha usado em nenhum projeto, então foi uma ótima oportunidade para aprender e aplicar em um cenário real. E claro, considerando que o Oracle é um dos bancos de dados que a empresa utiliza (e que possui recursos similares), faz sentido utilizar os recursos nativos do banco de dados para otimizar a performance.
