# PC Des Componentes

Una tienda en línea completa para componentes de PC, construida con PHP, MySQL y Bootstrap. Permite a los usuarios navegar por productos, gestionar carritos de compra, realizar pagos seguros con Stripe y gestionar pedidos. Incluye un panel de administración para gestionar usuarios, categorías, productos y pedidos.

## Características

### Para Usuarios
- **Catálogo de Productos**: Navegación por categorías jerárquicas, búsqueda de productos, ordenamiento (alfabético, precio), paginación.
- **Registro e Inicio de Sesión**: Validación de NIF, teléfono y email. Gestión de cuentas de usuario.
- **Carrito de Compras**: Soporte para usuarios invitados (sesión) y registrados (base de datos). Añadir, actualizar y eliminar productos.
- **Proceso de Pago**: Integración con Stripe para pagos seguros.
- **Gestión de Pedidos**: Ver historial de pedidos, estados (sin finalizar, pagado, procesando, enviado).
- **Envío**: Opciones de agencia de envío (SEUR, MRW, Correos).
- **Cuenta de Usuario**: Gestión de perfil personal.
- **Consentimiento de Cookies**: Integración con cookieconsent para cumplimiento de privacidad.

### Para Administradores
- **Dashboard Administrativo**: Acceso restringido para roles de administración.
- **Gestión de Usuarios**: Crear, editar, activar/desactivar usuarios con roles (cliente, administración, compras, almacén).
- **Gestión de Categorías**: Crear y gestionar categorías jerárquicas.
- **Gestión de Productos**: Añadir, editar, activar/desactivar productos con imágenes, precios, descuentos.
- **Procesamiento de Pedidos**: Cambiar estados de pedidos, asignar agencias de envío.
- **Informes**: Ver informes de ventas y pedidos.

### Tecnologías
- **Backend**: PHP 8.1+, MySQL (MariaDB)
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Pagos**: Stripe API
- **Base de Datos**: Estructura relacional con tablas para usuarios, productos, categorías, pedidos y líneas de pedido.
- **Seguridad**: Validación de entrada, hashing de contraseñas (bcrypt), sesiones seguras.

## Instalación y Despliegue

Este proyecto está diseñado para ser desplegado en un servidor web con PHP y MySQL. Actualmente está alojado en [InfinityFree](https://infinityfree.com) con dominio gratuito.

### Requisitos
- PHP 8.1 o superior
- MySQL 5.7+ o MariaDB
- Servidor web (Apache/Nginx)
- Composer para dependencias de Stripe (si se usa localmente)

### Pasos de Instalación
1. **Clona el repositorio**:
   ```bash
   git clone https://github.com/tuusuario/pcdescomponentes.git
   cd pcdescomponentes
   ```

2. **Configura la base de datos**:
   - Importa el archivo `componentes2.sql` en tu servidor MySQL.
   - Actualiza `database.php` con tus credenciales de base de datos.

3. **Configura Stripe**:
   - Regístrate en [Stripe](https://stripe.com) y obtén tus claves API.
   - Actualiza las claves en `stripe/payment.php` y `stripe/index.php`.

4. **Sube los archivos**:
   - Sube la carpeta `htdocs` al directorio raíz de tu servidor web.
   - Asegúrate de que las carpetas `uploads` y `stripe` tengan permisos de escritura.

5. **Configura permisos**:
   - Otorga permisos 755 a las carpetas y 644 a los archivos.
   - Para la carpeta `uploads`, permite escritura para subir imágenes.

### Despliegue en Producción
- Usa HTTPS para pagos seguros.
- Configura copias de seguridad automáticas para la base de datos.
- Monitorea logs para seguridad.

## Uso

### Para Usuarios
1. Regístrate o inicia sesión.
2. Navega por categorías o busca productos.
3. Añade productos al carrito.
4. Procede al checkout y paga con Stripe.
5. Revisa tus pedidos en "Mi Cuenta".

### Para Administradores
1. Inicia sesión con un usuario de rol 'administracion'.
2. Accede al dashboard desde `admin_dashboard.php`.
3. Gestiona usuarios, categorías, productos y pedidos según sea necesario.

## Prueba la Aplicación

Puedes probar la aplicación en vivo en: [pcdescomponentes.free.nf](https://pcdescomponentes.free.nf)

## Licencia

Este proyecto está bajo la Licencia MIT. Consulta el archivo `LICENSE` para más detalles.

## Contribución

Si deseas contribuir:
1. Haz un fork del repositorio.
2. Crea una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`).
3. Haz commit de tus cambios (`git commit -am 'Añade nueva funcionalidad'`).
4. Push a la rama (`git push origin feature/nueva-funcionalidad`).
5. Abre un Pull Request.

## Contacto

Para preguntas o soporte, contacta a [pascugalvan@hotmail.com].

---

Desarrollado con ❤️ para entusiastas de la tecnología.
