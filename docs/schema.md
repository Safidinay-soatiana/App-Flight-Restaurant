# Modèle de données — La Cuillère

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "saisit"
    CUSTOMERS ||--o{ ORDERS : "passe"
    CATEGORIES ||--o{ PRODUCTS : "contient"
    ORDERS ||--|{ ORDER_LINES : "comprend"
    PRODUCTS ||--o{ ORDER_LINES : "est_dans"
    

