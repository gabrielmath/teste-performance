# 📊 Dashboard de BI Performático — Teste Técnico (Branch Main)

Este repositório (branch `main`) utiliza a estratégia de **Materialized Views do PostgreSQL** para otimizar a performance do Dashboard de BI.

## 🏗️ Decisões Técnicas e Arquiteturais

### 1. Materialized View (`brand_monthly_sales_summary`)

Diferente da abordagem de tabela comum, nesta branch utilizamos uma **Materialized View (MV)** nativa do PostgreSQL.

**Vantagens:**

- Mantém a definição da query de agregação vinculada à estrutura da view.
- Permite o uso de `REFRESH MATERIALIZED VIEW CONCURRENTLY`, atualizando os dados sem bloquear leituras.
- Gerenciamento simplificado via banco de dados para grandes volumes de agregação.

**Automação:**

- Um **Job** (`RefreshBrandMonthlySummaryJob`) é responsável por disparar o comando de refresh da view.
- O **Scheduler** do Laravel gerencia a execução periódica desse Job a cada 15 minutos, garantindo dados sempre frescos sem intervenção manual.

### 2. Índices e SQL

- Índices únicos na MV para suportar o refresh concorrente.
- Otimização de queries de agregação focadas em performance bruta de banco de dados.

### 3. Experiência do Usuário (UX)

- Interface reativa com Livewire 3 e TallStack UI.
- Filtros dependentes otimizados para lidar com a escala de milhões de produtos.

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

# 4. Iniciar Processamento de Fila (Para atualização via Job)
./vendor/bin/sail artisan queue:work

# 5. Iniciar Scheduler (Atualização automática de 15 em 15 min), salvar logs em storage/logs/cron.log
./vendor/bin/sail artisan schedule:work >> storage/logs/cron.log 2>&1

# 6. Compilar assets e Acessar
./vendor/bin/sail npm install && ./vendor/bin/sail npm run build
# http://localhost/dashboards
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
