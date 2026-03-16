# 📊 Dashboard de BI Performático — Teste Técnico (Branch Develop)

Este repositório (branch `develop`) utiliza a estratégia de **Tabela de Resumo Materializado** para otimizar a performance do Dashboard de BI.

## 🏗️ Decisões Técnicas e Arquiteturais

### 1. Tabela de Resumo (`brand_monthly_sales_summary`)

O maior desafio de performance deste projeto é a **Aba 2 (Performance de Marcas)**, que precisa agregar vendas por marca/mês a partir de ~1.7M de registros na tabela `carrinho`, com JOINs em `sales` e `produtos`.

**Problema:** Fazer essa agregação em real-time a cada request seria extremamente lento (full table scan + GROUP BY + JOINs em tabelas de milhões de linhas).

**Solução:** Criei uma tabela de resumo pré-calculado (`brand_monthly_sales_summary`) que guarda os totais pivotados por tempo.

- Um **Artisan Command** (`app:generate-brand-monthly-summary`) executa uma única query de agregação com `INSERT...SELECT` direto no PostgreSQL.
- **Automação**: Um **Job** (`RefreshBrandMonthlySummaryJob`) encapsula esse comando para processamento asíncrono.
- **Scheduler**: O sistema utiliza o scheduler do Laravel para manter os dados atualizados periodicamente sem intervenção manual.

### 2. Índices de Performance

Adicionei índices estratégicos para otimizar as consultas massivas:

| Tabela                        | Índice                          | Justificativa                                     |
| ----------------------------- | ------------------------------- | ------------------------------------------------- |
| `produtos`                    | `(marca_id, status)`            | Filtro reativo Fabricante→Marca→Produtos na Aba 1 |
| `sales`                       | `created_at`                    | Agrupamento de pedidos por período (7d/1m/3m)     |
| `sales`                       | `status`                        | Filtro por vendas `completed`                     |
| `carrinho`                    | `(sale_id, product_id)`         | JOINs performáticos na geração do resumo          |
| `brand_monthly_sales_summary` | `(marca_id, year_month)` UNIQUE | Consultas da Aba 2                                |

### 3. Modelagem: 1:N é Suficiente

A estrutura atual (Fabricante 1:N Marca 1:N Produto) foi mantida por ser filosoficamente correta para este domínio. A tabela `carrinho` já atua como o elo de ligação necessário com registros históricos de preço (`price_at_purchase`), evitando complexidade desnecessária de relações N:N.

### 4. Gráficos: Chart.js + Alpine.js

Utilizei **Chart.js via CDN** integrado com **Alpine.js**. Esta abordagem mantém o projeto leve, sem dependências PHP pesadas para gráficos, e permite uma comunicação fluida com o Livewire via `$wire`.

### 5. Cálculos de Totalização

Todos os cálculos de vendas respeitam a regra de negócio de utilizar o `price_at_purchase` da tabela `carrinho`, garantindo que o faturamento reflita o valor real da venda no momento da transação.

### 6. UX: Skeletons e Loading States

Utilizei os recursos do **TallStack UI** e **Livewire 3** para implementar:

- `wire:loading.delay` com skeletons (`animate-pulse`).
- Debounce de 500ms nos filtros de busca para evitar sobrecarga.

---

## 🚀 Como Executar (Develop)

```bash
# 1. Subir containers
./vendor/bin/sail up -d

# 2. Instalar dependências
./vendor/bin/sail composer install

# 3. Gerar APP_KEY e Migrations
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed # ~10min

# 4. Iniciar Processamento de Fila (Necessário para o Job)
./vendor/bin/sail artisan queue:work

# 5. Iniciar Scheduler (Atualização automática de 15 em 15 min)
./vendor/bin/sail artisan schedule:work

# 6. Compilar assets e Acessar
./vendor/bin/sail npm install && ./vendor/bin/sail npm run build
# http://localhost/dashboards
```

---

## 📁 Estrutura de Arquivos Relevantes

```
app/
├── Console/Commands/
│   └── GenerateBrandMonthlySummary.php     # Command de geração do resumo
├── Jobs/
│   └── RefreshBrandMonthlySummaryJob.php   # Job de atualização assíncrona
├── Livewire/
│   ├── Dashboard.php                        # Orquestrador (Tabs)
│   ├── SalesChart.php                       # Gráfico de vendas
│   ├── Products.php                         # Tabela de produtos (Filtros Naturais)
│   ├── BrandSales.php                       # Tabela pivot de vendas/marca
│   └── BrandStackedChart.php                # Gráfico empilhado 100%
├── Models/
│   └── BrandMonthlySalesSummary.php         # Model da tabela de resumo
```

---

## 🛠️ Stack Utilizada

- **Laravel 12**;
- **Livewire 3**;
- **TallStack UI v3**;
- **TailwindCSS v4**;
- **Chart.js**;
- **Redis (sessão e cache)**;
- **PostgreSQL**.
