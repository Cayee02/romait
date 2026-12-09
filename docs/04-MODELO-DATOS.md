# 04 — Modelo de datos propuesto

## users
- id
- name
- email (unique)
- password
- role: admin, it_manager, viewer
- is_active
- timestamps

## sectors
- id
- name (unique)
- description nullable
- is_active
- timestamps

## collaborators
- id
- employee_code nullable (unique cuando exista)
- full_name
- sector_id nullable
- job_title nullable
- admission_date nullable
- termination_date nullable
- status: active, inactive
- notes nullable
- timestamps

## asset_categories
- id
- name (unique)
- description nullable
- is_active
- timestamps

## assets
- id
- internal_code (unique; generado)
- asset_category_id
- brand nullable
- model nullable
- serial_number nullable (index; no asumir unique hasta verificar política)
- description nullable
- current_status: available, assigned, repair, retired
- current_location nullable
- purchase_date nullable
- notes nullable
- created_by
- timestamps

## assignments
Representa una entrega a un colaborador.
- id
- collaborator_id
- sector_id_snapshot nullable
- assigned_at
- delivered_by (user_id)
- status: open, closed
- notes nullable
- closed_at nullable
- timestamps

## assignment_items
- id
- assignment_id
- asset_id
- returned_at nullable
- received_by nullable (user_id)
- return_condition nullable: good, damaged, incomplete, other
- return_notes nullable
- timestamps

## asset_movements
Historial inmutable de eventos.
- id
- asset_id
- assignment_id nullable
- movement_type: registered, assigned, returned, sent_to_repair, repaired, retired, transferred, adjusted
- from_status nullable
- to_status nullable
- from_collaborator_id nullable
- to_collaborator_id nullable
- performed_by (user_id)
- occurred_at
- notes nullable
- metadata JSON nullable
- timestamps

## audit_logs
- id
- user_id nullable
- action
- entity_type
- entity_id
- old_values JSON nullable
- new_values JSON nullable
- ip_address nullable
- user_agent nullable
- created_at

## Relaciones
- Sector hasMany Collaborators.
- AssetCategory hasMany Assets.
- Collaborator hasMany Assignments.
- Assignment belongsTo Collaborator and hasMany AssignmentItems.
- AssignmentItem belongsTo Asset.
- Asset hasMany AssignmentItems and AssetMovements.
- User hasMany delivered/received assignments and movements.

## Restricciones e integridad
- `assets.internal_code` unique.
- `assignment_items.asset_id` no puede tener más de un item sin `returned_at` en asignaciones abiertas. Implementar validación transaccional y, si DB lo permite, índice/estrategia adicional.
- No confiar únicamente en `assets.current_status`; contrastar con asignación abierta.
- Una devolución parcial cierra solo el item correspondiente. La asignación padre queda abierta mientras existan items pendientes.
- Al cerrar todos los items, marcar assignment `closed` y `closed_at`.
- Movimientos no se actualizan ni eliminan desde la interfaz normal.
