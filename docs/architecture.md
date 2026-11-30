# Architecture Specification: Sistema-Farmacia

## 1. Overview
Sistema-Farmacia is a web-based pharmaceutical management and e-commerce platform developed in PHP and MySQL. It features authentication, role-based authorization (administrator and customer), product catalog browsing, an interactive shopping cart, checkout processing with inventory deduction, order history tracking, and automated PDF report generation.

## 2. Architecture Pattern
The project follows a modular Model-View-Controller (MVC) architecture:
- **Model (`Modelo/`)**: Handles domain business logic, data persistence, SQL transaction management, prepared query executions, and PDF generation.
- **View (`Vista/`)**: Renders HTML5/CSS3 user interfaces, responsive navigation sidebars, product catalogs, and form layouts.
- **Controller (`Controlador/`)**: Routes incoming requests and dispatches view states based on explicit route identifiers.
- **Configuration & Middleware (`Config/`)**: Centralizes database connectivity (`Conexion.php`), environment variable parsing, and session authentication / role verification middleware (`Sesion.php`).

## 3. Directory Layout
```
Sistema-Farmacia/
|-- BaseDatos/
|   `-- schema.sql              # Complete database schema, indices, constraints, and seeds
|-- Config/
|   |-- Conexion.php            # Environment-aware database connection (mysqli)
|   |-- LoginBD.php             # Backward compatibility database wrapper
|   `-- Sesion.php              # Authentication and RBAC middleware
|-- Controlador/
|   `-- Controlador.php         # Central view router dispatcher
|-- docs/
|   `-- architecture.md         # Technical architecture documentation
|-- Fpdf/                       # FPDF core library for PDF reporting
|   |-- font/                   # Standard font metrics
|   |-- makefont/               # Font generation utilities
|   `-- fpdf.php                # Core FPDF class
|-- imagen/                     # Dynamic product image uploads
|-- img/                        # Static UI icons, logos, and vector illustrations
|-- imgCarr/                    # Carousel graphics
|-- Modelo/
|   |-- actualizar_s.php        # Transactional checkout handler (cash / delivery)
|   |-- actualizar_Tarje.php    # Transactional checkout handler (credit card)
|   |-- BuscarNombre.php        # Product search dispatcher
|   |-- editarP.php             # User profile update handler
|   |-- EliminarSql.php         # Product deletion handler (admin only)
|   |-- ingreso.php             # Product insertion handler with upload validation
|   |-- modificarP.php          # Product details update handler (admin only)
|   |-- MostrarCat.php          # Catalog product rendering and shopping cart bridge
|   |-- perfil.php              # User profile presentation component
|   |-- ReporteComprasUs.php    # User purchases PDF report
|   |-- ReportePMasVendidos.php # Best selling products PDF report
|   |-- ReporteProductosStock.php # Low stock products PDF report
|   |-- ReporteRentabilidad.php # Registered users PDF report
|   `-- ReporteVentas.php       # High stock products PDF report
|-- pdf/                        # System manual (m1.pdf)
|-- Vista/
|   |-- buscar.php              # Product search and management view (admin)
|   |-- Catalogo.php            # Product catalog and cart view
|   |-- conten.php              # Dashboard main landing view
|   |-- editarPer.php           # User profile editing view
|   |-- HistorialPedidos.php    # Customer purchase history view
|   |-- insertar.php            # Product registration view (admin)
|   |-- Modificar.php           # Product modification view (admin)
|   |-- perfilU.php             # User profile view
|   |-- PlantillaReporte.php    # FPDF header/footer reporting template
|   |-- ProcesoC.php            # Checkout payment processing view
|   `-- Reportes.php            # PDF reports dashboard (admin)
|-- .env.example                # Example environment configuration
|-- .gitignore                  # Git ignore rules
|-- app.js                      # UI animation scripts for login/register
|-- index.php                   # Public entry point (sign-in and sign-up)
|-- login.php                   # Authentication processor
|-- README.md                   # Main documentation
|-- registro.php                # User registration processor
`-- style.css                   # Global stylesheet for login and core layouts
```

## 4. Database Schema
The relational database `farmacia` contains three primary tables:

### 4.1. Table: `usuarios`
- `id_user` (INT, PRIMARY KEY, AUTO_INCREMENT): Unique user identifier.
- `usuario` (VARCHAR(50), UNIQUE, NOT NULL): System username.
- `Nombre` (VARCHAR(50), NOT NULL): First name.
- `apellido` (VARCHAR(50), NOT NULL): Last name.
- `correo` (VARCHAR(100), UNIQUE, NOT NULL): Email address.
- `contra` (VARCHAR(255), NOT NULL): Securely hashed password (BCRYPT).
- `rango` (VARCHAR(20), NOT NULL, DEFAULT 'usuario'): User role (`administrador` or `usuario`).
- `direccion` (VARCHAR(255)): Residential address.
- `telefono` (VARCHAR(20)): Contact phone number.
- `cedula` (VARCHAR(20)): National identification number.
- `fotoU` (VARCHAR(255)): Path to uploaded profile picture.
- `fecha_creacion` (TIMESTAMP): Account registration timestamp.

### 4.2. Table: `productos`
- `id_producto` (INT, PRIMARY KEY, AUTO_INCREMENT): Product identifier.
- `nombre_producto` (VARCHAR(100), NOT NULL): Commercial medicine/product name.
- `imagen` (VARCHAR(255)): Stored image file name.
- `descripcion` (TEXT): Clinical description and administration details.
- `precio` (DECIMAL(10,2), NOT NULL): Price per unit.
- `stock_disponible` (INT, NOT NULL, DEFAULT 0): Current warehouse inventory.
- `categoria` (VARCHAR(50), NOT NULL): Product category (e.g., Analgesicos, Antibioticos, Vitaminas).
- `fecha_registro` (TIMESTAMP): Registration timestamp.

### 4.3. Table: `detallecompra`
- `id_detalle` (INT, PRIMARY KEY, AUTO_INCREMENT): Order detail transaction ID.
- `D_usuario` (VARCHAR(100), NOT NULL): Customer full name.
- `fecha` (DATE, NOT NULL): Date of transaction.
- `id_usuario` (INT, NOT NULL, FOREIGN KEY -> `usuarios.id_user`): Reference to customer.
- `id_producto` (INT): Reference to primary product.
- `cantidad` (INT, NOT NULL): Aggregate quantity of items purchased.
- `productos` (LONGTEXT): JSON-serialized array of line items with name, unit price, and quantity.
- `fecha_registro` (TIMESTAMP): Transaction creation timestamp.

## 5. Security & Concurrency Design

### 5.1. Prepared Statements (SQL Injection Prevention)
Every dynamic SQL operation across controllers, models, and views employs parameterized queries through `mysqli_prepare`, `mysqli_stmt_bind_param`, and `mysqli_stmt_execute`. Raw query string concatenation has been eliminated.

### 5.2. Password Security
Passwords are hashed using PHP `password_hash()` with `PASSWORD_DEFAULT` (BCRYPT) and verified via `password_verify()`. Plaintext passwords are never stored in the database.

### 5.3. Session Validation & Role-Based Access Control
The `Config/Sesion.php` module verifies that an authenticated session exists before loading any application view. When a session is missing or expired, the user is redirected to `index.php`. Administrative functions (`insertar.php`, `Modificar.php`, `buscar.php`, `Reportes.php`, and administrative model actions) enforce authorization through `verificarAdmin()`.

### 5.4. Atomic Inventory Transactions
Checkout handlers (`actualizar_s.php` and `actualizar_Tarje.php`) wrap inventory reduction and order insertion in explicit MySQL transactions:
1. `mysqli_begin_transaction($conn)` initiates transaction.
2. `SELECT ... FOR UPDATE` locks relevant product rows to prevent race conditions during concurrent purchases.
3. Inventory decrement is calculated and applied.
4. Order record is inserted into `detallecompra`.
5. `mysqli_commit($conn)` persists changes; on failure, `mysqli_rollback($conn)` reverts all alterations.
