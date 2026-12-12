# SKIN MÓVIL Child

Tema hijo inicial para Flatsome. El tema padre debe estar instalado para que
WordPress pueda reconocer `Template: flatsome`.

## Estructura

- `style.css`: metadatos de WordPress y declaración del tema padre.
- `functions.php`: carga los módulos de `inc/`.
- `inc/theme-setup.php`: configuración inicial y dominio de traducciones.
- `inc/enqueue-assets.php`: carga los recursos propios del tema hijo.
- `inc/homepage.php`: valores predeterminados, lectura y sanitización de la
  configuración de portada y renderizado de imágenes.
- `inc/homepage-admin.php`: menú **SKIN MÓVIL > Portada**, Settings API y
  selector multimedia nativo de WordPress; organiza los campos en secciones
  desplegables y permite a Shop Manager administrar solo el contenido de
  portada con la capacidad `sm_manage_homepage`.
- `inc/products-admin.php`: menú **SKIN MÓVIL > Administrar mi tienda** para
  listar, crear y editar productos simples con WooCommerce CRUD. Permite
  fotografía desde la Biblioteca de medios, categoría, precio normal,
  inventario, disponibilidad, destacado, publicación y retiro a papelera.
  Los productos con variaciones u opciones avanzadas se derivan al editor
  nativo de WooCommerce.
- `inc/orders-admin.php`: menú **SKIN MÓVIL > Mis pedidos** para consultar,
  buscar, filtrar y actualizar pedidos con la API CRUD de WooCommerce,
  compatible con HPOS. Los cambios se limitan a estados estándar; los pedidos
  reembolsados se pueden consultar, pero no reembolsar ni modificar desde aquí.
- `inc/woocommerce.php`: consulta productos y categorías publicados para la
  portada; añade búsqueda y filtros nativos al catálogo WooCommerce, y conserva
  sus plantillas, ordenamiento, conteo y paginación. Añade clases de contexto
  al carrito, checkout y Mi cuenta, y un enlace de continuar comprando sin
  reemplazar sus flujos nativos.
- `inc/woocommerce-payments.php`: limita la disponibilidad del gateway nativo
  `cod` a direcciones verificadas en Medellín y valida la restricción en los
  checkouts clásico y Store API; no registra ni modifica ePayco.
- `assets/js/homepage-admin.js`: interacción del selector de medios en el
  panel y en la pantalla de productos, cargada solo en esas pantallas.
- `assets/css/homepage-admin.css`: estilos aislados del administrador de
  portada.
- `front-page.php`: plantilla de inicio que conserva el header y footer nativos
  del tema padre y permite usar contenido existente o el del panel.
- `template-parts/homepage/`: secciones PHP independientes usadas como
  estructura de portada administrable y respaldo cuando la página está vacía.
- `assets/css/theme-base.css`: tokens, utilidades y estilos compartidos,
  cargados globalmente.
- `assets/css/theme-home.css` y `assets/css/theme-*.css`: estilos de portada y
  módulos WooCommerce cargados según el tipo de página.
- `assets/css/theme.css`: agregador local de las hojas CSS para `preview/`;
  WordPress carga los módulos por separado.
- `assets/js/theme.js`: animación de aparición opcional con soporte de
  movimiento reducido, cargada en el pie de página.
- `assets/js/catalog-filters.js`: interacción del panel móvil de filtros,
  cargada solo en tienda y archivos de productos.
- `assets/images/`: recursos gráficos del tema.
- `template-parts/header/` y `template-parts/footer/`: espacios vacíos; el
  encabezado y el pie de página siguen siendo responsabilidad de Flatsome.

## Sistema visual

Las clases se pueden añadir desde el campo de clase CSS de elementos de UX
Builder o UX Blocks. Se recomienda añadir solo las clases necesarias al
elemento, sin sustituir el contenido y comportamiento nativos de Flatsome.

### Tokens

`theme-base.css` declara en `:root` los colores oficiales `--sm-white`,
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

## Administración simplificada de productos

En **SKIN MÓVIL > Administrar mi tienda**, los usuarios con capacidad
`edit_products` pueden revisar el catálogo, crear productos simples y editar
los productos que WordPress les permita editar. `publish_products` controla
la publicación y `delete_post` controla el retiro a la papelera. La pantalla
usa la Biblioteca de medios y las funciones CRUD de WooCommerce; no crea
categorías ni productos de muestra.

Las categorías disponibles son las existentes en WooCommerce cuyo nombre o
slug corresponde a **iPhone nuevos**, **iPhone de exhibición** y
**Accesorios**. Si falta alguna, debe crearse o revisarse en **Productos >
Categorías** antes de usarla desde este panel. Los productos con variaciones
u opciones avanzadas se editan en el editor nativo de WooCommerce para no
alterar sus datos de variación. Para fotografías y categorías, el usuario
también necesita las capacidades `upload_files` y `assign_product_terms`.

## Administración simplificada de pedidos

En **SKIN MÓVIL > Mis pedidos**, los usuarios con `manage_woocommerce` o
`edit_shop_orders` (incluido el rol Shop Manager de WooCommerce) pueden consultar
pedidos paginados, buscar por número o nombre del cliente y filtrar por estado.
El detalle muestra los productos, cantidades, datos de contacto del comprador,
dirección de entrega, método de pago y total; no expone datos sensibles de pago.

El estado se cambia con un formulario protegido por nonce y solo permite
pendiente de pago, en espera, procesando, completado, cancelado o fallido.
Los pedidos reembolsados y otros estados no gestionables desde este panel son
de solo lectura. Las consultas y actualizaciones usan `wc_get_orders()` y
objetos `WC_Order`, sin consultas directas a tablas de pedidos.

## Vista previa local

`../preview/index.html` es una maqueta estática e independiente de WordPress.
Carga `assets/css/theme.css` mediante una ruta relativa; esa hoja importa
localmente los módulos CSS para mantener la vista previa completa. WordPress
no encola el agregador y la maqueta no consulta WooCommerce. Los SVG de
`assets/images/` son ilustraciones conceptuales de respaldo; no son productos
ni fotografías de catálogo.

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

- `front-page.php` renderiza la página de inicio con `the_content()` cuando hay
  contenido de WordPress/UX Builder y usa las partes del panel cuando está
  vacía, salvo que se elija explícitamente la portada del panel en **SKIN MÓVIL
  > Portada**. El modo inicial automático conserva el contenido existente;
  ningún modo lo elimina.
- La barra de aviso se coloca en `wp_body_open` tanto en modo de panel como
  cuando se conserva el contenido existente; si el hook no se ejecuta, se
  muestra al inicio del contenido principal sin duplicarse. Está desactivada
  por defecto para no añadir un aviso de vista previa a una portada existente.
- Las partes PHP leen sus textos y medios del panel. Las categorías proceden
  de términos `product_cat` con productos publicados. Se respeta el orden de
  las seleccionadas y las automáticas alfabéticas completan los espacios
  restantes, sin duplicados y con un máximo de cuatro.
- La cuadrícula consulta productos publicados, visibles y destacados en lotes
  de 12, en orden `menu_order` ascendente, hasta llenar el límite del panel o
  agotar resultados. Nombre, imagen, precio/oferta y estado se leen del producto;
  la disponibilidad distingue entre disponible, agotado y disponible bajo
  pedido. Los productos sin fotografía se omiten y, si no queda ninguno, no se
  renderiza una cuadrícula.
- Los valores predeterminados de envíos y garantías indican que la información
  está pendiente de confirmación oficial y no constituye una política vigente.
  Las preguntas frecuentes se limitan a ocho entradas y se guardan como texto
  plano.
- No se copian ni sobrescriben plantillas originales de WooCommerce.
- La compatibilidad objetivo de esta fase es WooCommerce 8.5.5 con Flatsome
  3.18.3; estas versiones requieren validación en una instalación de staging.
- La tienda, los archivos de categorías y las fichas individuales conservan
  las plantillas y los flujos nativos de WooCommerce/Flatsome. Las tarjetas
  muestran los datos de productos reales, el precio/oferta nativos y el estado
  de disponibilidad que WooCommerce calcula. Las categorías nativas conservan
  sus miniaturas y cantidades; las vacías se ocultan.
- Las fichas mantienen la galería, descripciones, selectores de variación,
  inventario, cantidad, añadir al carrito, pestañas y productos relacionados
  nativos. Los estilos específicos solo cambian la presentación y se adaptan a
  móvil.
- El catálogo añade un formulario GET que utiliza la búsqueda de productos
  nativa, los filtros `min_price`/`max_price`, `product_cat` y los parámetros
  `filter_pa_*` de atributos globales. La búsqueda amplía la búsqueda de
  WordPress con coincidencias de SKU mediante SQL, sin cargar productos en
  memoria. Los filtros de categoría, atributos y marcas solo muestran términos
  publicados; las marcas se detectan en taxonomías públicas asociadas a
  productos cuyo nombre incluye `brand` o `marca`.
- Los precios mínimo y máximo se normalizan antes de que WooCommerce ejecute
  la consulta. Valores no escalares, no numéricos o negativos se descartan; si
  el mínimo supera al máximo, se descarta el rango completo. En archivos de
  etiquetas de producto, el formulario usa el enlace nativo del término para
  conservar el archivo al aplicar o limpiar filtros. En la paginación, los
  valores `post_type` no escalares o inválidos se descartan sin procesarlos.
- Se conserva el selector nativo de ordenamiento de WooCommerce (precio
  ascendente/descendente, popularidad y fecha/novedades), el contador, el
  mensaje nativo de catálogo vacío y los enlaces de paginación. Los filtros
  añadidos de marca se aplican mediante `woocommerce_product_query_tax_query`;
  la paginación conserva los parámetros validados.
- El panel usa los tokens `--sm-*` y las clases `sm-`; en móvil se contrae con
  un control accesible y se mantiene disponible si JavaScript está desactivado.
- Carrito y checkout mantienen las plantillas, formularios, campos requeridos,
  productos/variaciones, cantidades, cupones, totales, impuestos, validaciones,
  privacidad, términos y métodos de pago nativos de WooCommerce. El tema solo
  añade estilos, clases de contexto y el enlace de continuar comprando en
  carritos con productos; el carrito vacío conserva el retorno nativo a la
  tienda. No se modifican cálculos ni operaciones AJAX.
- «Mi cuenta» conserva el endpoint y los formularios nativos de WooCommerce
  para inicio de sesión, registro según la configuración de la tienda,
  recuperación de contraseña, panel, pedidos y detalles, direcciones, datos de
  cuenta, cambio de contraseña y cierre de sesión. El tema añade la clase
  `sm-woocommerce-account` al `body` y aplica estilos `sm-`/tokens a la
  navegación, formularios, botones, direcciones, tablas, avisos y foco visible.
  No crea usuarios, procesa contraseñas ni modifica capacidades o permisos de
  acceso a pedidos. La clase se añade con el filtro `body_class` de WordPress;
  no se reemplazan plantillas ni hooks de autenticación de WooCommerce.
- La contraentrega no crea una pasarela: filtra el gateway nativo `cod` con
  `woocommerce_available_payment_gateways` y solo lo conserva para carritos con
  envío y una dirección completa (calle, país `CO`, departamento `CO-ANT` y
  ciudad Medellín/Medellin). En el checkout clásico usa el destino de envío si
  está marcada esa opción y, en caso contrario, el de facturación. En Store API
  prioriza la dirección enviada en la solicitud y, si no se envía una distinta,
  utiliza la dirección de facturación sincronizada por WooCommerce. Los campos
  omitidos en una dirección Store API explícita no se completan con datos
  antiguos de la sesión.
  Normaliza acentos, mayúsculas y espacios de la ciudad. Cambia únicamente el
  título y la descripción visibles de `cod`; no altera la configuración de
  ePayco ni la registra o modifica. La regla se vuelve a validar en
  `woocommerce_after_checkout_validation` y
  `woocommerce_store_api_checkout_order_processed`, antes de procesar el pago.
  WooCommerce debe tener habilitado su método nativo de contra reembolso en
  **Ajustes > Pagos**; el tema no fuerza ni guarda ese ajuste.
- `inc/enqueue-assets.php` encola `theme-base.css` globalmente. La portada
  (`is_front_page()`) recibe `theme-home.css`; tienda y archivos de productos
  reciben `theme-woocommerce-common.css` y `theme-catalog.css`; una ficha
  individual recibe los módulos común y `theme-product.css`; carrito/checkout
  reciben los módulos común y `theme-cart-checkout.css`; y **Mi cuenta** recibe
  los módulos común y `theme-account.css`. Los contextos WooCommerce se
  determinan con sus conditional tags nativos. La hoja `theme.css` agregadora
  se reserva a la vista previa estática.
- `theme.js` permanece en el pie de página para que las clases de reveal
  puedan usarse también en contenido de UX Builder fuera de la portada. El
  comportamiento del panel de filtros está en `catalog-filters.js` y solo se
  encola en tienda y archivos de productos. `homepage-admin.js` y sus
  dependencias de medios continúan limitados al panel de administración.
- Los scripts del tema no tienen dependencias de scripts WooCommerce ni
  alteran sus actualizaciones AJAX; el de filtros conserva el fallback sin
  JavaScript. No se añade `defer` a los scripts nativos de WooCommerce.
- No se modificaron dimensiones ni atributos de imágenes en esta fase. Se
  conserva la carga eager del hero y lazy de imágenes secundarias; no se añade
  `fetchpriority="high"` sin una medición de LCP. La optimización adicional de
  imágenes sigue dependiendo de la configuración real de medios/Smush Pro.
- Los estilos del tema hijo mantienen el callback de encolado en prioridad 20,
  pero no declaran una dependencia de handle de Flatsome: el handle no se ha
  confirmado en la instalación real. El orden final respecto al CSS del padre
  y la apariencia de cada contexto deben verificarse en staging.
- Header, footer, carrito, pagos, envíos e inventario continúan dependiendo de
  Flatsome y WooCommerce.

## SEO técnico

- **Portada:** el panel **SKIN MÓVIL > Portada > SEO de la portada** permite
  definir título (máximo 60 caracteres) y descripción (máximo 160). Se
  sanitizan al guardar y se vuelven a limitar al imprimir. El título SEO no
  reemplaza el H1 visible (`hero_title`) ni altera el contenido de la página.
- **Proveedor externo:** antes de imprimir metadatos propios se detectan las
  rutas y APIs habituales de Yoast SEO, Rank Math, All in One SEO, SEOPress,
  The SEO Framework y Slim SEO. Si se detecta uno, el tema omite su salida de
  título, descripción, Open Graph y Twitter y muestra un aviso en el panel para
  configurar esos datos en el proveedor. Integraciones de terceros con rutas
  no reconocidas pueden indicar su presencia mediante el filtro
  `sm_homepage_seo_provider_active`.
- **Sin proveedor:** WordPress conserva el título nativo; el tema filtra el
  título y emite description, Open Graph y Twitter Cards únicamente cuando se
  muestra la portada administrada: modo panel explícito o modo automático con
  contenido de página vacío. La condición compartida excluye el índice de
  publicaciones, páginas internas y el modo automático que conserva contenido.
  La URL social usa `home_url('/')`. No se añade canonical manual: se conserva
  el canonical nativo de WordPress o del proveedor activo. `og:image` solo se
  emite si se seleccionó una imagen real de la Biblioteca; su texto alternativo
  se toma del campo de portada o del adjunto cuando existe.
- **Catálogo y Schema:** no se reemplazan enlaces permanentes, títulos,
  descripciones, canonical ni Schema de productos/categorías. WooCommerce y el
  proveedor SEO activo conservan la responsabilidad por Product, Offer,
  BreadcrumbList y otros datos estructurados. La portada no añade Schema: no
  hay datos de organización/oferta que deban inventarse.
- **Indexación:** el tema no cambia visibilidad de WordPress, `robots.txt` ni
  sitemap. `aprobado-2026-12-08/` y `preview/` son maquetas locales, no páginas
  comerciales; no deben publicarse como URLs indexables.
- **H1 y alternativas:** la portada administrada mantiene `hero_title` como su
  H1 y separa de él el título SEO. En modo automático, el H1 depende del
  contenido existente/UX Builder y debe revisarse en la página real. Los textos
  alternativos configurados para la portada se conservan; para imágenes reales,
  se usa el dato del adjunto si el campo de portada está vacío. No se inventan
  descripciones de productos.
- **Guardado de opciones:** si los campos SEO no se envían (por ejemplo, al
  ocultarse por un proveedor activo), se conservan los valores almacenados. Si
  el administrador envía el campo vacío, se permite borrar su valor. Ambos
  casos mantienen los límites y la sanitización configurados.

## Administración de la portada

1. Abre **SKIN MÓVIL > Portada** como administrador o como Shop Manager de
   WooCommerce. El Shop Manager puede gestionar el contenido de portada, pero
   no recibe `manage_options` ni acceso a opciones generales.
2. En modo **Automático**, una página de inicio con contenido existente
   (incluido UX Builder) se sigue mostrando; si está vacía, aparece la portada
   del panel. Para activar la portada de código incluso cuando ya hay contenido,
   un administrador puede seleccionar **Usar la portada de SKIN MÓVIL** en
   **Opciones avanzadas** y guardar. La página anterior no se borra y se puede
   volver al modo automático.
3. Edita los campos en las secciones **Portada principal**, **Categorías y
   productos destacados**, **Colecciones de iPhone**, **Accesorios**, **Envíos
   y garantías** y **Preguntas frecuentes**. SEO y modo están en **Opciones
   avanzadas**. Las políticas y afirmaciones comerciales pendientes deben
   revisarse con información oficial antes de publicar.
4. Elige medios desde la Biblioteca de WordPress. Al seleccionar una imagen,
   el campo alternativo toma el texto del adjunto; revísalo para cada uso. Si
   no se elige un medio, se conserva la ilustración conceptual incluida con el
   tema.
5. Publica productos, añade fotografía y datos reales en WooCommerce y márcalos
   como destacados. Las categorías seleccionadas solo aparecen si tienen
   productos publicados.

La opción se registra mediante Settings API, con capacidad personalizada
`sm_manage_homepage` para Shop Manager y `manage_options` para administradores,
nonce generado por `settings_fields()` y una función de sanitización por tipo
de campo. El modo de portada solo puede cambiarlo un administrador; los demás
usuarios conservan el valor guardado. La salida se escapa en las plantillas.
El selector usa la API nativa `wp.media`; no requiere plugins ni dependencias
externas.

## Validación pendiente

El proyecto no incluye una instalación de WordPress, Flatsome ni WooCommerce,
y el ejecutable PHP no está disponible en el entorno de trabajo. El menú,
`wp.media`, el hook `wp_body_open`, los argumentos de consulta WooCommerce y el
renderizado deben probarse en staging con las versiones concretas de esos
componentes (objetivo WooCommerce 8.5.5 y Flatsome 3.18.3). Para esta
integración también queda pendiente confirmar el
resultado visual de las plantillas de catálogo y producto de Flatsome y probar
productos simples, variables, en oferta, agotados y con backorder. No se ha
modificado la instalación publicada ni se han ejecutado cambios comerciales.
En particular, hay que comprobar en WordPress real los hooks
`woocommerce_before_shop_loop`, `woocommerce_product_query_tax_query`,
`woocommerce_pagination_args`, `posts_search` y `woocommerce_after_cart_table`;
validar la búsqueda de SKU, atributos globales y la taxonomía de marcas
instalada; y probar formularios y paginación con inventario real. También hay
que probar carrito vacío, productos simples/variables, cantidades, eliminación,
cupones, AJAX, errores de validación del checkout, privacidad, términos y los
métodos de pago instalados. Para contraentrega, probar en staging: Medellín,
Antioquia (visible); Medellin sin tilde (visible); Bogotá (oculta); Bello,
Antioquia (oculta); Medellín con departamento incorrecto (oculta); dirección
incompleta (oculta); y cambio de dirección durante checkout (disponibilidad
actualizada). Probar esos casos tanto en checkout clásico como en Store API,
incluyendo una solicitud manipulada que intente seleccionar `cod` fuera de
Medellín. No se ha ejecutado un pago real. Las verificaciones estáticas del
repositorio no sustituyen esa prueba de integración. Para «Mi cuenta», probar
en staging los formularios de inicio de sesión y registro según ajustes de
WooCommerce, recuperación/restablecimiento de contraseña, panel, navegación
por endpoints, historial y detalle de pedidos del cliente autenticado,
direcciones, edición de datos, cambio de contraseña y cierre de sesión.
Comprobar también accesibilidad por teclado, mensajes/errores nativos,
responsive, compra como invitado y que un cliente no pueda ver pedidos de otra
cuenta.
Para SEO, probar en staging con y sin cada proveedor compatible: un solo título,
description, canonical, Open Graph y Twitter según corresponda; comprobar que
los metadatos no se duplican, que el título SEO no cambia el H1 y que los datos
del catálogo/Schemas continúan viniendo de WooCommerce/proveedor. Confirmar
también el título/meta renderizados, sitemap, indexación y canonical con la
configuración real de WordPress, Flatsome y plugins. Verificar además: portada
administrada sin plugin (metadatos propios presentes); portada automática con
contenido (ausentes); índice de publicaciones (ausentes); proveedor activo (sin
duplicados); campos SEO omitidos al guardar (valores preservados); y campos
enviados vacíos (valores borrados).
Para la carga modular, comprobar en staging las solicitudes de recursos de
portada (también con contenido UX Builder existente), tienda/categorías,
producto, carrito/checkout y cuenta; confirmar que los estilos compartidos
siguen disponibles, que los estilos no correspondientes no se solicitan y
que reveal funciona donde se usa. Probar el panel de filtros en móvil con y sin
JavaScript y verificar el administrador de portada. La vista previa estática
solo confirma la carga local de los imports y la presentación de la maqueta;
no se midieron Core Web Vitals ni se afirma una mejora de velocidad.

## Empaquetado

Para instalarlo mediante ZIP, comprime la carpeta `skinmovil-child` de modo
que esa carpeta sea la raíz del archivo. Instala el ZIP desde **Apariencia >
Temas > Añadir nuevo > Subir tema**. El tema padre Flatsome debe estar
disponible en WordPress.

El ZIP contiene el código del tema, no productos, contenido de UX Builder,
ajustes del sitio ni configuración de WooCommerce.
