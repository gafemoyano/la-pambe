# Pambele Gigs Plugin

Plugin de WordPress para gestionar toques (conciertos) de La Pambelé.

## Características

- **Custom Post Type**: `toque` para conciertos
- **Campos personalizados**: fecha, hora, lugar, ciudad, precio, boletas, etc.
- **REST API**: Endpoints para frontend headless
- **Admin UI**: Interfaz en español con campos optimizados
- **Filtros**: Próximos toques, toques pasados

## Instalación

### Método 1: Docker (Recomendado)

El plugin está montado automáticamente desde `backend/plugins/pambele-gigs/` al contenedor de WordPress.

```bash
# Desde el directorio backend/
docker-compose restart wordpress
```

Luego activar en el admin de WordPress:
```
Plugins → Plugins Instalados → Pambele Gigs → Activar
```

### Método 2: Manual

1. Copiar carpeta `pambele-gigs/` a `wp-content/plugins/`
2. Activar desde el admin de WordPress

## Uso

### Agregar un Toque

1. En el admin: **Toques → Agregar Toque**
2. Completar campos:
   - **Título**: Nombre del evento (ej: "La Pambelé en Teatro Colsubsidio")
   - **Fecha** * (requerido): Fecha del toque
   - **Hora**: Hora de entrada
   - **Lugar** * (requerido): Nombre del venue
   - **Ciudad** * (requerido): Ciudad
   - **Precio**: Texto libre (ej: "$50.000 COP")
   - **Link de Boletas**: URL para comprar boletas
   - **Con**: Artistas invitados
   - **Agotado**: Checkbox para marcar sold out

### Vista Admin

Columnas personalizadas muestran:
- Fecha (con indicador si es pasado)
- Lugar
- Ciudad
- Agotado (badge rojo si aplica)

Ordenado por defecto: **fecha descendente** (próximos primero)

## REST API

### Endpoints

**Listar todos los toques:**
```
GET /wp-json/wp/v2/toques
```

**Filtrar próximos toques:**
```
GET /wp-json/wp/v2/toques?proximos=true
```

**Filtrar toques pasados:**
```
GET /wp-json/wp/v2/toques?pasados=true
```

**Obtener un toque específico:**
```
GET /wp-json/wp/v2/toques/{id}
```

### Estructura de Respuesta

```json
{
  "id": 123,
  "title": {
    "rendered": "La Pambelé en Teatro Colsubsidio"
  },
  "meta": {
    "toque_fecha": "2024-12-31",
    "toque_hora": "20:00",
    "toque_lugar": "Teatro Colsubsidio",
    "toque_ciudad": "Bogotá",
    "toque_precio": "$50.000 COP",
    "toque_boletas_url": "https://tuboleta.com/...",
    "toque_agotado": false,
    "toque_con": "Jimmy Bosch, Tony Succar"
  },
  "featured_media": 456,
  "_links": { ... }
}
```

### Testing API

```bash
# Listar próximos toques
curl http://localhost/wp-json/wp/v2/toques?proximos=true

# Ver toque específico
curl http://localhost/wp-json/wp/v2/toques/123
```

## Campos Meta

| Campo | Meta Key | Tipo | Requerido | Descripción |
|-------|----------|------|-----------|-------------|
| Fecha | `toque_fecha` | string | Sí | YYYY-MM-DD |
| Hora | `toque_hora` | string | No | HH:MM |
| Lugar | `toque_lugar` | string | Sí | Nombre del venue |
| Ciudad | `toque_ciudad` | string | Sí | Ciudad |
| Link Boletas | `toque_boletas_url` | string | No | URL |
| Agotado | `toque_agotado` | boolean | No | Sold out |
| Precio | `toque_precio` | string | No | Texto libre |
| Con | `toque_con` | string | No | Artistas invitados |

Todos los campos están expuestos en REST API (`show_in_rest: true`).

## Integración con Frontend (Astro)

### Ejemplo de Fetch

```typescript
// src/lib/api.ts
interface Toque {
  id: number;
  title: {
    rendered: string;
  };
  meta: {
    toque_fecha: string;
    toque_hora?: string;
    toque_lugar: string;
    toque_ciudad: string;
    toque_boletas_url?: string;
    toque_agotado: boolean;
    toque_precio?: string;
    toque_con?: string;
  };
}

export async function getProximosToques(): Promise<Toque[]> {
  const response = await fetch(
    `${import.meta.env.PUBLIC_WP_API_URL}/wp/v2/toques?proximos=true`
  );
  return response.json();
}
```

## Desarrollo

### Estructura de Archivos

```
pambele-gigs/
├── pambele-gigs.php    # Plugin principal
├── README.md           # Este archivo
└── languages/          # Traducciones (futuro)
```

### Hooks y Filtros

**Modificar query de toques:**
```php
add_filter('rest_toque_query', function($args, $request) {
    // Personalizar query
    return $args;
}, 10, 2);
```

**Antes de guardar meta:**
```php
add_action('save_post_toque', function($post_id) {
    // Custom logic
}, 20);
```

## Troubleshooting

### El plugin no aparece en el admin

1. Verificar permisos de archivo:
   ```bash
   docker-compose exec wordpress ls -la /var/www/html/wp-content/plugins/custom/
   ```

2. Ver logs de PHP:
   ```bash
   docker-compose logs wordpress
   ```

### Los meta fields no aparecen en REST API

1. Ir a: **Ajustes → Enlaces Permanentes**
2. Guardar (sin cambiar nada) para refrescar permalinks
3. Intentar de nuevo

### Cambios no se reflejan

```bash
# Reiniciar WordPress container
docker-compose restart wordpress

# Limpiar caché de Redis
docker-compose exec redis redis-cli FLUSHALL
```

## Changelog

### 1.0.0 (2024-12-28)
- Initial release
- Custom post type `toque`
- 8 meta fields
- REST API con filtros
- Admin UI en español
- Ordenamiento por fecha

## License

Proprietary - La Pambelé © 2024
