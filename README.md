# 📊 Dashboard de BI Performático — Teste Técnico

## 🏗️ Decisões Técnicas e Arquiteturais

### 1. Tabela de Resumo Materializado (`brand_monthly_sales_summary`)

O maior desafio de performance deste projeto é a **Aba 2 (Performance de Marcas)**, que precisa agregar vendas por marca/mês a partir de ~1.7M de registros na tabela `carrinho`, com JOINs em `sales` e `produtos`.

**Problema:** Fazer essa agregação em real-time a cada request seria extremamente lento (full table scan + GROUP BY + JOINs em tabelas de milhões de linhas).

**Solução:** Criei uma tabela de resumo pré-calculado (`brand_monthly_sales_summary`) que guarda:

- `marca_id`, `year_month` (ex: "2026-01"), `total_sales` (centavos), `total_quantity`, `order_count`

Um **Artisan Command** (`app:generate-brand-monthly-summary`) executa uma única query de agregação com `INSERT...SELECT` direto no PostgreSQL, eliminando o overhead do ORM para essa operação massiva.

Em produção, esse comando seria executado via **cron/scheduler** para manter os dados atualizados periodicamente.

### 2. Índices de Performance

Adicionei índices estratégicos:

| Tabela                        | Índice                          | Justificativa                                     |
| ----------------------------- | ------------------------------- | ------------------------------------------------- |
| `produtos`                    | `(marca_id, status)`            | Filtro reativo Fabricante→Marca→Produtos na Aba 1 |
| `sales`                       | `created_at`                    | Agrupamento de pedidos por período (7d/1m/3m)     |
| `sales`                       | `status`                        | Filtro por vendas `completed`                     |
| `carrinho`                    | `(sale_id, product_id)`         | JOINs performáticos na geração do resumo          |
| `brand_monthly_sales_summary` | `(marca_id, year_month)` UNIQUE | Consultas da Aba 2                                |

### 3. Modelagem: 1:N é Suficiente

A estrutura atual (Fabricante 1:N Marca 1:N Produto, Sale 1:N CartItem N:1 Produto) é adequada:

- Produtos pertencem exclusivamente a uma marca/fabricante — não há cenário N:N.
- A tabela `carrinho` já funciona como pivot de facto entre `sales` e `produtos`, com `price_at_purchase` registrando o preço histórico.
- Refatorar para N:N adicionaria complexidade sem ganho de performance ou flexibilidade.

### 4. Gráficos: Chart.js + Alpine.js

O TallStack UI não possui componente nativo de gráficos. Optei por **Chart.js via CDN** controlado por **Alpine.js**, que:

- Mantém o projeto no ecossistema TALL (sem dependências PHP extras).
- É leve (~60KB gzipped) e amplamente suportado.
- Integra-se naturalmente com Livewire via `$wire`.

### 5. Cálculos de Totalização

Conforme especificado, todos os cálculos de vendas utilizam `price_at_purchase` da tabela `carrinho`, nunca o `sales_price` atual do produto.

### 6. UX: Skeletons e Loading States

Todos os componentes pesados possuem:

- `wire:loading.delay` com skeleton de carregamento (animate-pulse).
- `loading` effect na tabela TallStack UI.
- Filtros reativos com debounce de 500ms na busca.

---

## 🚀 Como Executar

```bash
# 1. Subir containers
./vendor/bin/sail up -d

# 2. Instalar dependências
./vendor/bin/sail composer install

# 3. Gerar APP_KEY (se necessário)
./vendor/bin/sail artisan key:generate

# 4. Rodar migrations
./vendor/bin/sail artisan migrate

# 5. Popular banco (se necessário — ~10min)
./vendor/bin/sail artisan migrate:fresh --seed

# 6. Gerar resumo mensal de vendas por marca
./vendor/bin/sail artisan app:generate-brand-monthly-summary

# 7. Compilar assets frontend
./vendor/bin/sail npm install
./vendor/bin/sail npm run build

# 8. Acessar
# http://localhost/dashboards
```

---

## 📁 Estrutura de Arquivos Criados/Modificados

```
app/
├── Console/Commands/
│   └── GenerateBrandMonthlySummary.php     # Artisan Command de geração do resumo
├── Livewire/
│   ├── Dashboard.php                        # Orquestrador (Tabs)
│   ├── SalesChart.php                       # Gráfico de linha de vendas
│   ├── ProductsTable.php                    # Tabela de produtos com filtros
│   ├── BrandSalesTable.php                  # Pivot table vendas/marca/mês
│   └── BrandStackedChart.php                # Gráfico empilhado 100%
├── Models/
│   └── BrandMonthlySalesSummary.php         # Model do resumo materializado
database/migrations/
├── 2026_03_14_034346_add_performance_index_in_produtos_table.php
├── 2026_03_14_034546_add_performance_index_in_sales_table.php
├── 2026_03_14_040000_add_performance_index_in_cart_items_table.php
└── 2026_03_14_040001_create_brand_monthly_sales_summary_table.php
resources/views/
├── components/layouts/app.blade.php         # Layout com Chart.js CDN
└── livewire/
    ├── dashboard.blade.php                  # View principal com Tabs
    ├── sales-chart.blade.php                # Gráfico de vendas
    ├── products-table.blade.php             # Tabela de produtos
    ├── brand-sales-table.blade.php          # Pivot table de marcas
    └── brand-stacked-chart.blade.php        # Gráfico empilhado
routes/web.php                               # Rota /dashboards
```

---

## 🛠️ Stack Utilizada

- **Laravel 12** com **Livewire 3** (componentes reativos)
- **TallStack UI v3** (Tabs, Table com filter/loading/paginate/sort)
- **TailwindCSS v4** (estilização)
- **Chart.js 4** via CDN (gráficos)
- **Alpine.js** (controle dos gráficos no frontend)
- **PostgreSQL** (banco de dados)
- **Redis** (cache e sessões)
