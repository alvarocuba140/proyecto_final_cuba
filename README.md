# 🚗 Sistema de Gestión de Productos Automotrices

API RESTful para la gestión de productos automotrices (autopartes, vehículos y accesorios) desarrollada con Laravel 11.

## 📋 Requisitos Previos

- PHP >= 8.2
- Composer
- MySQL >= 5.7
- XAMPP / WAMP / Laragon (opcional)

## 🚀 Instalación

### 1. Clonar el repositorio
```bash
git clone https://github.com/TU_USUARIO/proyecto_final_cuba.git
cd proyecto_final_cuba
2.instalar dependencias php 
composer install
3.Configurar variables de entorno
cp .env.example .env
4. Generar clave de la aplicación
php artisan key:generate
5. Configurar base de datos
Editar el archivo .env con tus credenciales de MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=productos_automotrices
DB_USERNAME=root
DB_PASSWORD=
6. Crear la base de datos
Abre phpMyAdmin o MySQL y ejecuta:
CREATE DATABASE productos_automotrices;
7. Ejecutar migraciones y seeders
php artisan migrate --seed
8. Iniciar el servidor
php artisan serve
La API estará disponible en: http://localhost:8000
🔐 Credenciales de Acceso
Email	Contraseña	Rol
admin@automotriz.com	admin123	Administrador
vendedor@automotriz.com	vendedor123	Vendedor
test@test.com	12345678	Usuario de prueba
Endpoints de la API
Productos
Método	URL	Descripción
GET	/api/v1/productos	Listar todos los productos (paginado)
GET	/api/v1/productos/{id}	Ver un producto específico
POST	/api/v1/productos	Crear un nuevo producto
PUT	/api/v1/productos/{id}	Actualizar un producto
DELETE	/api/v1/productos/{id}	Eliminar un producto
GET	/api/v1/productos/categoria/{id}	Filtrar productos por categoría
GET	/api/v1/productos/marca/{id}	Filtrar productos por marca
GET	/api/v1/productos/stock/bajo	Productos con stock menor a 10
Categorías
Método	URL	Descripción
GET	/api/v1/categorias	Listar todas las categorías
POST	/api/v1/categorias	Crear una categoría
GET	/api/v1/categorias/{id}	Ver una categoría
PUT	/api/v1/categorias/{id}	Actualizar una categoría
DELETE	/api/v1/categorias/{id}	Eliminar una categoría
Marcas
Método	URL	Descripción
GET	/api/v1/marcas	Listar todas las marcas
POST	/api/v1/marcas	Crear una marca
GET	/api/v1/marcas/{id}	Ver una marca
PUT	/api/v1/marcas/{id}	Actualizar una marca
DELETE	/api/v1/marcas/{id}	Eliminar una marca
Proveedores
Método	URL	Descripción
GET	/api/v1/proveedores	Listar todos los proveedores
POST	/api/v1/proveedores	Crear un proveedor
GET	/api/v1/proveedores/{id}	Ver un proveedor
PUT	/api/v1/proveedores/{id}	Actualizar un proveedor
DELETE	/api/v1/proveedores/{id}	Eliminar un proveedor


Ejecutar Tests
php artisan test
Tests específicos
# Solo tests de productos
php artisan test --filter ProductoTest

# Solo tests de categorías
php artisan test --filter CategoriaTest

# Test específico
php artisan test --filter puede_crear_un_producto
Tests: 15 passed (81 assertions)
Duration: 1.29s
proyecto_final_cuba/
├── app/
│   ├── Http/
│   │   ├── Controllers/API/     # Controladores de la API
│   │   └── Resources/           # Transformación de respuestas
│   ├── Models/                  # Modelos con relaciones Eloquent
│   ├── Repositories/            # Repository Pattern
│   │   ├── Contracts/           # Interfaces
│   │   └── *Repository.php      # Implementaciones
│   └── Providers/               # Service Providers
├── database/
│   ├── migrations/              # 8 migraciones
│   ├── factories/               # 5 factories
│   └── seeders/                 # 6 seeders (500+ productos)
├── routes/
│   ├── api.php                  # Rutas de la API
│   └── web.php                  # Rutas del frontend
├── tests/
│   └── Feature/                 # Tests automatizados
├── .env.example                 # Variables de entorno ejemplo
└── README.md                    # Este archivo
Relaciones Eloquent Implementadas
✅ One-to-Many (Categoría → Productos, Marca → Productos)

✅ Many-to-Many (Productos ↔ Proveedores)

✅ Polymorphic Many-to-Many (Etiquetas para múltiples modelos)
Datos de Prueba
Los seeders generan automáticamente:

500+ productos con datos realistas

20+ categorías

25+ marcas

50+ proveedores

70+ etiquetas

Relaciones Many-to-Many y polimórficas


 Tecnologías Utilizadas
Tecnología	Versión	Uso
Laravel	11.x	Framework principal
PHP	8.2+	Lenguaje de programación
MySQL	5.7+	Base de datos
Eloquent ORM	-	Modelado de datos
PHPUnit	-	Tests automatizados
Tailwind CSS	-	Frontend (Blade)


URLs de Acceso
Recurso	URL
Frontend (Login)	http://localhost:8000/login
Frontend (Productos)	http://localhost:8000/productos
API (Productos)	http://localhost:8000/api/v1/productos
API (Categorías)	http://localhost:8000/api/v1/categorias
API (Marcas)	http://localhost:8000/api/v1/marcas
API (Proveedores)	http://localhost:8000/api/v1/proveedores
Ejemplo de Petición
Crear un producto
curl -X POST http://localhost:8000/api/v1/productos \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "Freno de Disco",
    "sku": "AUTO-001",
    "descripcion": "Freno de disco delantero",
    "precio": 2500.00,
    "stock": 50,
    "estado": "activo",
    "categoria_id": 1,
    "marca_id": 2
  }'
  Listar productos
  curl http://localhost:8000/api/v1/productos
  Estado del Proyecto
Componente	Estado
Migraciones	✅ 8 tablas
Seeders	✅ 500+ registros
Modelos con relaciones	✅ Completas
API RESTful	✅ 28 endpoints
Repository Pattern	✅ Implementado
API Resources	✅ Implementados
Feature Tests	✅ 15 tests pasando
Documentación	✅ Completa
 