# SKIN MÓVIL Child

Tema hijo inicial para Flatsome. El tema padre debe estar instalado para que
WordPress pueda reconocer `Template: flatsome`.

## Estructura

- `style.css`: metadatos de WordPress y declaración del tema padre.
- `functions.php`: carga los módulos de `inc/`.
- `inc/theme-setup.php`: configuración inicial y dominio de traducciones.
- `inc/enqueue-assets.php`: carga los recursos propios del tema hijo.
- `inc/woocommerce.php`: punto de extensión para integraciones futuras; no
  reemplaza plantillas de WooCommerce.
- `assets/css/theme.css`: tokens de diseño y clases visuales reutilizables.
- `assets/js/theme.js`: animación de aparición opcional con soporte de
  movimiento reducido.
- `assets/images/`: recursos gráficos del tema.
- `template-parts/homepage/`, `template-parts/header/` y
  `template-parts/footer/`: espacios para componentes PHP puntuales, si se
  necesitan más adelante.

## Sistema visual

Las clases se pueden añadir desde el campo de clase CSS de elementos de UX
Builder o UX Blocks. Se recomienda añadir solo las clases necesarias al
elemento, sin sustituir el contenido y comportamiento nativos de Flatsome.

### Tokens

`theme.css` declara en `:root` los colores oficiales `--sm-white`,
`--sm-light`, `--sm-black`, `--sm-gray`, `--sm-blue` y `--sm-border`. También
define tonos de texto secundario accesibles `--sm-text-muted` y
`--sm-text-muted-on-dark`, la pila de fuentes de sistema `--sm-font-sans`,
anchos de contenido, espaciado y radios de borde.

### Clases disponibles

- **Ancho y sección:** `sm-container`, `sm-container--narrow`, `sm-section`,
  `sm-section--compact`, `sm-section--light`, `sm-section--dark`.
- **Tipografía:** `sm-h1`, `sm-h2`, `sm-h3`, `sm-editorial-title`,
  `sm-subtitle`, `sm-copy`, `sm-eyebrow`, `sm-label`, `sm-price` y
  `sm-price__compare`.
- **Acciones:** `sm-button` con `sm-button--primary` o
  `sm-button--secondary`; `sm-link` para enlaces textuales.
- **Tarjetas:** `sm-card`, `sm-card__content`, `sm-product-card`,
  `sm-product-card__image`, `sm-product-card__content`,
  `sm-product-card__title`, `sm-product-card__description`.
- **Categorías:** `sm-category`, `sm-category__image` y
  `sm-category__title`.
- **Imágenes:** `sm-image`, `sm-image--contain`, `sm-image--cover` y
  `sm-image-zoom`.
- **Grids:** `sm-grid` junto a `sm-grid--2`, `sm-grid--3`, `sm-grid--4` o
  `sm-grid--products`. Las variantes se adaptan a tablet y móvil.
- **Detalles y movimiento:** `sm-divider`, `sm-hover-lift` y `sm-reveal`.
  La última anima elementos al entrar en pantalla solo cuando el navegador
  admite `IntersectionObserver` y no se ha solicitado reducir movimiento.

Las clases de producto y categoría son estilos visuales para los elementos
que se compongan con UX Builder; no sustituyen las plantillas ni generan
productos. Los datos del catálogo siguen viniendo de WooCommerce.

## Vista previa local

`../preview/index.html` es una maqueta estática e independiente de WordPress.
Carga `assets/css/theme.css` mediante una ruta relativa; no consulta
WooCommerce, no activa navegación comercial y no reproduce cuentas ni carrito.
La portada real se construirá después con UX Builder/UX Blocks.

La carpeta de fotografías solicitada
`C:\Users\PERSONAL\Desktop\SKINMOVIL-PROTOTIPO\assets\images\stock` no estaba
disponible al crear la vista previa. Por eso no se copiaron fotografías ni
créditos Pexels. Los SVG de `assets/images/` son ilustraciones conceptuales
originales sin marcas/modelos y se identifican como tales en la maqueta; no
son fichas de productos.

### Composición específica de la vista previa

La página usa las clases reutilizables anteriores y añade clases `sm-home-*`
para componer la maqueta sin modificar funcionalidades de Flatsome:

- **Barra, header y marca:** `sm-home-notice`, `sm-home-header`,
  `sm-home-brand`, `sm-home-nav`, `sm-home-actions` y `sm-home-action`.
- **Portada:** `sm-home-hero`, `sm-home-hero__copy`, `sm-home-hero__art`,
  `sm-home-hero__buttons` y `sm-home-hero__index`.
- **Catálogo y categorías:** `sm-home-section-heading`,
  `sm-home-category-grid`, `sm-home-product-grid`, `sm-home-product` y
  `sm-home-demo-note`. Son contenido de maqueta, no un catálogo dinámico.
- **Editorial y accesorios:** `sm-home-editorial` con modificadores
  `sm-home-editorial--new` y `sm-home-editorial--display`;
  `sm-home-universe`, `sm-home-detail-layout` y
  `sm-home-detail-layout--reverse`.
- **Información, FAQ y cierre:** `sm-home-policies`,
  `sm-home-policy-card`, `sm-home-policy-warning`, `sm-home-faq`,
  `sm-home-faq__item` y `sm-home-footer`.

Los controles de búsqueda, cuenta y carrito están deshabilitados en la
demostración. La sección de envíos y garantías indica explícitamente que faltan
las políticas oficiales; no inventa plazos, costos, cobertura, precios ni
promociones.

## Compatibilidad y carga de recursos

- La portada se construirá y editará con UX Builder y UX Blocks de Flatsome;
  no se genera una portada fija desde PHP.
- No se copian ni sobrescriben plantillas originales de WooCommerce.
- `inc/enqueue-assets.php` encola solo los recursos del tema hijo y no vuelve
  a encolar la hoja de estilo del tema padre.
- El CSS no declara una dependencia de handle de Flatsome porque todavía no se
  ha comprobado el handle en la instalación real. El callback corre en
  prioridad 20 para seguir al encolado habitual del padre; hay que verificar
  el orden real al probarlo en la instalación antes de darlo por confirmado.
- Header, footer, carrito, pagos, envíos e inventario continúan dependiendo de
  Flatsome y WooCommerce.

## Empaquetado

Para instalarlo mediante ZIP, comprime la carpeta `skinmovil-child` de modo
que esa carpeta sea la raíz del archivo. Instala el ZIP desde **Apariencia >
Temas > Añadir nuevo > Subir tema**. El tema padre Flatsome debe estar
disponible en WordPress.

El ZIP contiene el código del tema, no productos, contenido de UX Builder,
ajustes del sitio ni configuración de WooCommerce.
