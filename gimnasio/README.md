# Elite Fitness Gym — Mini-CRM de Socios (PHP + MySQL)

**Usuario por defecto:** `admin`  
**Contraseña por defecto:** `nico123` *(ejecutá `instalar_admin.php` una sola vez tras importar la BD)*

Incluye: login, CRUD, búsqueda, filtros, paginación, export CSV, cambio de clave, auditoría, CSRF y **resumen de métricas** con UI mejorada (tarjetas).

## Instalación
1. Importá `instalacion.sql` en MySQL (crea BD y tablas).
2. Copiá la carpeta `gimnasio-crm-elite-v3` a tu servidor (XAMPP/Laragon).
3. Ajustá `config/bd.php` si hace falta (usuario/clave de MySQL).
4. En el navegador, abrí `http://localhost/gimnasio-crm-elite-v3/instalar_admin.php` (verás un OK).
5. Entrá a `http://localhost/gimnasio-crm-elite-v3/login.php` con `admin / nico123`.
6. Borrá `instalar_admin.php` por seguridad.

## Notas de UI
- Se usan solo etiquetas semánticas (`header`, `nav`, `main`, `section`, `article`, `aside`, `footer`, `menu`, `figure`, `svg`) — **nunca `div`**.
- Tailwind CDN aplicado en etiquetas semánticas.
