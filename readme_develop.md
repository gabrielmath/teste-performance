# 📊 Dashboard de BI Performático — Teste Técnico (Branch Develop)

Este repositório (branch `develop`) utiliza a estratégia de **Tabela de Resumo Materializado** para otimizar a performance do Dashboard de BI.

## 🏗️ Decisões Técnicas e Arquiteturais

### 1. Tabela de Resumo (`brand_monthly_sales_summary`)

O maior desafio de performance deste projeto é a **Aba 2 (Performance de Marcas)**, que precisa agregar vendas por marca/mês a partir de ~1.7M de registros na tabela `carrinho`.

**Solução:** Implementação de uma tabela de resumo pré-calculado.

- Um **Artisan Command** (`app:generate-brand-monthly-summary`) executa a agregação massiva via SQL puro.
- **Automação**: Um **Job** (`RefreshBrandMonthlySummaryJob`) encapsula esse comando.
- **Scheduler**: O Job está agendado para rodar a cada 15 minutos em `routes/console.php`.

### 2. Índices de Performance

Adicionei índices estratégicos em `produtos`, `sales` e `carrinho` para garantir que até mesmo a listagem de milhões de itens na Aba 1 seja fluida.

### 3. Modelagem e UX

- Uso de `Strict Types` e `Clean Code`.
- Componentes Livewire 3 utilizando `#[Computed]` para redução de chamadas desnecessárias.
- Placeholders/Skeletons para melhor percepção de velocidade.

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

# 5. Iniciar Scheduler (Para atualização a cada 15min)
./vendor/bin/sail artisan schedule:work

# 6. Compilar assets e Acessar
./vendor/bin/sail npm install && ./vendor/bin/sail npm run dev
# http://localhost/dashboards
```

---

## 🛠️ Stack Utilizada

- **Laravel 12**;
- **Livewire 3**;
- **TallStack UI v3**;
- **TailwindCSS v4**;
- **Chart.js**,
- **Redis (sessão e cache)**;
- **PostgreSQL**.
