# KalkuBoard — Pizarra Matemática Interactiva

Pizarra web a pantalla completa (`100vw × 100vh`) para escribir fórmulas matemáticas a mano alzada, con menú flotante auto-ocultable, zoom táctil con dos dedos, símbolos matemáticos y guardado/recuperación de fórmulas por `username`.

## Características
- **Lienzo 100% pantalla completa** con soporte para mouse, stylus y touch.
- **Menú flotante auto-ocultable** (tecla `M` para mostrar/ocultar).
- **Herramientas:** Lápiz (`P`), Resaltador (`H`), Línea recta (`L`), Borrador (`E`), panel de símbolos matemáticos (`S`), colores, grosor y 4 tipos de fondo (cuadrícula oscura, puntos, liso y papel blanco).
- **Guardado por `username`:** backend ligero en `api.php` para guardar, listar, cargar y eliminar fórmulas por usuario.
- **SEO:** meta tags completos (Open Graph, Twitter Card, descripción y favicon).

## Ejecución local
```bash
php -S 127.0.0.1:8765 -t .
```
Luego abre `http://127.0.0.1:8765` en tu navegador.
