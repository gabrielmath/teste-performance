# 📊 Dashboard de BI Performático — Teste Técnico (Branch Main)

Este repositório (branch `main`) utiliza a estratégia de **Materialized Views do PostgreSQL** para otimizar a performance do Dashboard de BI.

## 🏗️ Decisões Técnicas e Arquiteturais

### 1. Materialized View (`brand_monthly_sales_summary`)

O maior desafio de performance deste projeto é a agregação de vendas por marca/mês a partir de milhões de registros. Diferente da abordagem de tabela comum, nesta branch utilizamos uma **Materialized View (MV)** nativa do PostgreSQL.

**Vantagens:**

- **Performance Nativa**: A agregação é processada e armazenada no nível do banco de dados.
- **Refresh Concorrente**: Permite o uso de `REFRESH MATERIALIZED VIEW CONCURRENTLY`, atualizando os dados sem bloquear as leituras do usuário.
- **Atomicidade**: A troca dos dados antigos pelos novos é instantânea e segura.

**Automação:**

- Um **Job** (`RefreshBrandMonthlySummaryJob`) dispara o comando de atualização da MV.
- O **Scheduler** do Laravel gerencia a execução desse Job a cada 15 minutos.

### 2. Índices de Performance

Além dos índices na MV, aplicamos otimizações nas tabelas base:

| Tabela                        | Índice                          | Justificativa                            |
| ----------------------------- | ------------------------------- | ---------------------------------------- |
| `produtos`                    | `(marca_id, status)`            | Filtro reativo Fabricante→Marca na Aba 1 |
| `sales`                       | `created_at`                    | Filtros temporais (7d/1m/3m)             |
| `brand_monthly_sales_summary` | `(marca_id, year_month)` UNIQUE | Necessário para o Refresh Concorrente    |

### 3. Modelagem e UX

- **Modelagem 1:N**: Mantida para preservar a integridade sem custo de complexidade N:N.
- **Gráficos**: Chart.js controlado por Alpine.js para máxima reatividade.
- **UX**: Implementação de Skeletons e Debounce para garantir fluidez mesmo com dados massivos.

### 4. Cálculos de Totalização

Garantimos que os totais financeiros utilizem o `price_at_purchase` do `carrinho`, preservando o histórico real de faturamento independentemente de alterações futuras no preço dos produtos.

---

## 🚀 Como Executar (Main/MV)

```bash
# 1. Subir containers
./vendor/bin/sail up -d

# 2. Instalar dependências e Migrar
./vendor/bin/sail composer install
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed

# 3. Gerar a Materialized View inicial
./vendor/bin/sail artisan app:generate-brand-monthly-summary

# 4. Iniciar Processamento de Fila
./vendor/bin/sail artisan queue:work

# 5. Iniciar Scheduler (Atualização a cada 15 min)
./vendor/bin/sail artisan schedule:work >> storage/logs/cron.log 2>&1

# 6. Compilar assets e Acessar
./vendor/bin/sail npm install && ./vendor/bin/sail npm run build
# http://localhost/dashboards
```

---

## 📁 Estrutura de Arquivos Relevantes

```
app/
├── Console/Commands/
│   └── GenerateBrandMonthlySummary.php     # Refresh da MV via SQL
├── Jobs/
│   └── RefreshBrandMonthlySummaryJob.php   # Automação do Refresh
├── Livewire/
│   ├── Dashboard.php                        # Tabs e Layout
│   ├── SalesChart.php                       # Gráfico Vendas
│   ├── Products.php                         # Tabela Produtos
│   ├── BrandSales.php                       # Tabela Marcas
│   └── BrandStackedChart.php                # Gráfico 100%
```

---

## 🛠️ Stack Utilizada

- **Laravel 12**;
- **Livewire 3**;
- **TallStack UI v3**;
- **TailwindCSS v4**;
- **Chart.js**;
- **Redis (sessão e cache)**;
- **PostgreSQL (MV)**.
