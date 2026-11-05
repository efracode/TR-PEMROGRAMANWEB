# ERD Fase 1

```mermaid
erDiagram
    USERS ||--o{ TRANSACTIONS : creates
    USERS ||--o{ STOCK_LOGS : records
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS ||--o{ STOCK_LOGS : has
    PRODUCTS ||--o{ TRANSACTION_ITEMS : sold_as
    TRANSACTIONS ||--|{ TRANSACTION_ITEMS : contains

    USERS {
        bigint id PK
        string name
        string email UK
        enum role
    }
    CATEGORIES {
        bigint id PK
        string name UK
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name
        string sku UK
        decimal price
        int stock
        int min_stock
    }
    STOCK_LOGS {
        bigint id PK
        bigint product_id FK
        bigint user_id FK
        enum type
        int qty
        text notes
    }
    TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        decimal total
        decimal paid
        decimal change
        text notes
    }
    TRANSACTION_ITEMS {
        bigint id PK
        bigint transaction_id FK
        bigint product_id FK
        int qty
        decimal price
        decimal subtotal
    }
```

Skrip SQL MySQL yang dapat langsung diimpor melalui phpMyAdmin tersedia di
[`schema.sql`](./schema.sql).
