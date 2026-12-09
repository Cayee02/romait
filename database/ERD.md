# ERD simplificado

```mermaid
erDiagram
    SECTORS ||--o{ COLLABORATORS : contains
    ASSET_CATEGORIES ||--o{ ASSETS : classifies
    COLLABORATORS ||--o{ ASSIGNMENTS : receives
    ASSIGNMENTS ||--|{ ASSIGNMENT_ITEMS : includes
    ASSETS ||--o{ ASSIGNMENT_ITEMS : assigned_in
    ASSETS ||--o{ ASSET_MOVEMENTS : records
    USERS ||--o{ ASSIGNMENTS : delivers
    USERS ||--o{ ASSET_MOVEMENTS : performs
    USERS ||--o{ AUDIT_LOGS : creates
```

Ver `docs/04-MODELO-DATOS.md` para campos, estados y restricciones.
