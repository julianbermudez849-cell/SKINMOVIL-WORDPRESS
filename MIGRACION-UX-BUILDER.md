# SKIN MÓVIL — mapa de migración a UX Builder

## Alcance y reglas de migración

La carpeta `aprobado-2026-12-08/` es una copia local de referencia; no es una
página de WordPress. La implementación final se montará en una página creada
con UX Builder y UX Blocks de Flatsome. El contenido debe seguir siendo
editable visualmente y los datos comerciales deben venir de fuentes reales.

Antes de comenzar, hay que comprobar las versiones y el entorno de staging
indicados al final de este documento. Los nombres y disponibilidad de
elementos del constructor pueden variar entre versiones. Se priorizarán los
elementos nativos existentes, sin reemplazar plantillas de WooCommerce ni
duplicar carrito, cuenta, búsqueda, pagos o envío.

Las clases del sistema visual (`sm-`) y las composiciones de portada
(`sm-home-*`) pueden aplicarse a las secciones, filas, columnas y elementos
desde sus opciones de clase CSS. Se conservarán el orden de secciones,
jerarquías tipográficas, espacios, paleta, fondos, proporciones de imagen y
breakpoints que aparecen en la copia aprobada.

## Mapa por sección

### 1. Header y navegación

- **UX Builder/Flatsome:** configurar primero el Header Builder y las opciones
  nativas de header que estén disponibles en la versión instalada. Usar el
  menú de WordPress, búsqueda, cuenta y carrito nativos.
- **Editable:** logo, menús, etiquetas y orden de navegación mediante las
  opciones del tema y de WordPress; confirmar dónde se administra cada control
  en la versión detectada.
- **WooCommerce:** el icono/carrito debe enlazar al carrito real y mostrar su
  estado; cuenta y búsqueda deben usar las funciones existentes.
- **Código:** CSS `sm-` para medidas, tipografía, separación y estados
  responsive. PHP solo si hace falta conectar un elemento que la configuración
  nativa no resuelva, usando hooks compatibles y sin sobrescribir header.php.
- **Fidelidad:** mantener altura, alineación, logo tipográfico, jerarquía del
  menú y controles de la referencia. Los controles actualmente desactivados
  son únicamente de demostración.

### 2. Hero principal

- **UX Builder:** Section con Row/Columns, Text, Image y Button; gestionar el
  fondo y la alineación con controles visuales o clases `sm-home-hero-*`.
- **Editable:** título, subtítulo, imagen, texto alternativo, CTA y destino del
  botón desde la página/UX Block.
- **WooCommerce:** no necesita consulta dinámica si es una pieza editorial.
  Los enlaces a productos solo se añaden cuando el producto/categoría exista.
- **Código:** CSS para composición, contraste y escalado responsive. Sin PHP
  ni JavaScript salvo una necesidad verificada durante la integración.
- **Fidelidad:** preservar el fondo oscuro, proporción texto/imagen y jerarquía
  del título; usar fotografía real aprobada, con derechos y créditos
  conservados. La ilustración SVG local es solo un placeholder conceptual.

### 3. Categorías de telefonía

- **UX Builder:** elemento nativo de Product Categories o una composición
  Row/Columns con imágenes y enlaces, según las opciones disponibles.
- **Editable:** nombres, imágenes de categoría y orden desde Productos >
  Categorías; la composición y el texto introductorio desde UX Builder.
- **WooCommerce:** categorías, enlaces y, si el elemento lo permite, conteos
  se obtienen del catálogo real.
- **Código:** CSS para tarjetas, proporciones y grid. No crear consultas PHP
  propias mientras el elemento nativo cubra el caso.
- **Fidelidad:** mantener las tarjetas equilibradas y el grid responsive; no
  mostrar categorías sin productos o recursos aprobados.

### 4. Productos destacados

- **UX Builder:** Products/Products Grid nativo de Flatsome o bloque de
  productos WooCommerce compatible con la instalación.
- **Editable:** título, introducción, orden y número de elementos desde UX
  Builder; marcar los productos destacados desde WooCommerce si se usa ese
  criterio.
- **WooCommerce:** imagen, nombre, precio vigente, oferta, inventario, estado
  de disponibilidad, variaciones y enlace de compra salen del producto real.
  La selección podrá basarse en destacados, categoría o una selección manual,
  según lo que soporte la versión instalada.
- **Código:** CSS para mantener imagen, título, precio y botón alineados. No
  imprimir precios manualmente ni reemplazar la plantilla del loop de
  productos. Hooks PHP solo si se requiere un dato no expuesto por el
  componente nativo.
- **Fidelidad:** comparar el número de columnas, el espacio entre tarjetas y
  la proporción de las imágenes con el diseño aprobado. Las tarjetas de la
  maqueta no son productos.

### 5. Bloques editoriales

Incluye las áreas de iPhone nuevos y equipos de exhibición.

- **UX Builder:** UX Blocks reutilizables con Section, Row/Columns, Image,
  Text y Button; agregar cada bloque a la portada desde el constructor.
- **Editable:** títulos, textos, fotografía, notas de estado y CTA desde el
  UX Block o la página.
- **WooCommerce:** los enlaces y listas de equipos deben filtrar productos
  existentes con categorías/atributos verificados. El estado nuevo o de
  exhibición debe describirse con datos reales de cada ficha.
- **Código:** CSS para variantes clara/oscura, orden alterno de imagen y texto
  y adaptación móvil. No se presupone que WooCommerce tenga un campo de
  condición o garantía personalizado.
- **Fidelidad:** conservar el tratamiento editorial y los fondos alternos.
  Antes de publicar, sustituir las ilustraciones por fotografías autorizadas
  y retirar los avisos propios de la maqueta solo cuando el contenido oficial
  esté listo.

### 6. Universo de accesorios

- **UX Builder:** UX Block con Section, Text, Image y Button; opcionalmente,
  un elemento de categorías o productos si se desea navegación dinámica.
- **Editable:** titular, texto, imagen y CTA desde UX Builder/UX Blocks y la
  Biblioteca de medios.
- **WooCommerce:** si se muestran artículos o categorías, obtenerlos de los
  términos y productos existentes, no de texto fijo.
- **Código:** CSS para imagen panorámica, recorte y alineación. Sin consulta
  PHP propia inicialmente.
- **Fidelidad:** mantener la pieza panorámica, el espacio generoso y la
  llamada a explorar; no usar arte conceptual como fotografía de catálogo.

### 7. Fundas y protección

- **UX Builder:** UX Block editorial y elemento nativo de productos/categorías.
- **Editable:** copy, imagen y botón desde el bloque; categorías y fotografías
  desde WooCommerce/Medios.
- **WooCommerce:** productos, imágenes de galería, categorías, atributos de
  compatibilidad y precios se leen de sus fichas. Confirmar la estructura
  actual de compatibilidades antes de definir filtros.
- **Código:** CSS para composición editorial y clases `sm-`. PHP solo si un
  filtro imprescindible no se puede resolver con la taxonomía o el widget
  existente.
- **Fidelidad:** mantener la sección clara, el contraste y la proporción de
  imagen; evitar prometer compatibilidad si no consta en el producto.

### 8. Cargadores y cables

- **UX Builder:** UX Block editorial más Product Categories/Products nativo.
- **Editable:** texto, CTA y arte editorial desde el constructor; fichas y
  fotografías desde WooCommerce.
- **WooCommerce:** conectores, potencia, compatibilidades, precio y
  disponibilidad deben salir de atributos/fichas confirmados.
- **Código:** CSS para la composición y sus variantes responsive. No calcular
  ni inferir especificaciones desde el tema.
- **Fidelidad:** conservar la alternancia de fondos y espacios del diseño,
  empleando fotos y descripciones reales en producción.

### 9. Audio

- **UX Builder:** UX Block con imagen, texto y botón, acompañado por un grid
  nativo si se van a presentar productos.
- **Editable:** titular, texto, medios y enlace desde UX Builder; fichas desde
  WooCommerce.
- **WooCommerce:** marca, conexión, características, precios y existencias se
  muestran únicamente si están registrados en los productos.
- **Código:** CSS `sm-` para imagen y disposición. No duplicar reseñas,
  filtros u otros módulos que ya existan en Flatsome/WooCommerce.
- **Fidelidad:** mantener composición simple y visual, sin atribuir marcas o
  prestaciones a imágenes genéricas.

### 10. Envíos y garantías

- **UX Builder:** sección informativa con Icon Box/Columns o UX Block y
  enlaces a páginas de políticas.
- **Editable:** textos, iconos y enlaces desde UX Builder; las páginas de
  políticas se redactan y mantienen en WordPress.
- **WooCommerce:** métodos, zonas y costos de envío se configuran en los
  ajustes de envío. Los importes finales dependen del destino y del carrito,
  por lo que un banner estático no debe sustituir el cálculo del checkout.
  WooCommerce no implica por sí mismo una política de garantía particular.
- **Código:** CSS para tarjetas e iconografía. Evitar PHP para plazos/costos
  hasta conocer las reglas reales; no mostrar garantías automáticamente si
  no hay una fuente de datos fiable.
- **Fidelidad:** conservar la sección destacada y clara, pero reemplazar las
  notas “pendiente” por condiciones comerciales verificadas antes de publicar.

### 11. Preguntas frecuentes

- **UX Builder:** elemento Accordion/Toggle nativo de Flatsome, si está
  disponible, o contenido editable en un UX Block.
- **Editable:** preguntas y respuestas desde UX Builder/UX Blocks.
- **WooCommerce:** las respuestas sobre precio, stock, estado y compatibilidad
  deben remitir al producto real; no repetir valores que cambian en el catálogo.
- **Código:** CSS para separadores, tipografía y foco de teclado. Preferir la
  interacción nativa del constructor; JavaScript propio solo si una carencia
  concreta se confirma.
- **Fidelidad:** conservar jerarquía, espaciado y comportamiento accesible.
  Las respuestas comerciales se aprobarán con información oficial.

### 12. Footer

- **UX Builder/Flatsome:** Footer Builder o áreas/widgets nativos de Flatsome,
  según la versión; UX Blocks si se usan piezas compartidas.
- **Editable:** identidad visual, menú y enlaces desde las opciones del tema,
  menús de WordPress y páginas de políticas.
- **WooCommerce:** enlaces al carrito/cuenta y cualquier dato comercial
  dinámico deben apuntar a las rutas/funciones existentes.
- **Código:** CSS para columnas, separadores y estados responsive. Evitar
  duplicar el footer nativo mediante un archivo PHP.
- **Fidelidad:** mantener el fondo claro, la marca, el orden de enlaces y la
  jerarquía de textos; incluir políticas reales y vigentes.

## Panel de administración

| Contenido | Administración recomendada |
|---|---|
| Productos e imágenes | **WooCommerce > Productos**: título, descripción, imágenes de producto y galería, texto alternativo, SKU, atributos y variaciones. Usar fotografías reales autorizadas. |
| Precios e inventario | Campos nativos de precio, oferta, inventario y disponibilidad del producto. No mantener precios paralelos en UX Builder. |
| Categorías | **Productos > Categorías** y miniatura de categoría en WooCommerce. |
| Marcas | Reutilizar la taxonomía de marcas existente si la hay. Comprobar si Flatsome, WooCommerce o una extensión ya la aporta antes de instalar o desarrollar otra. |
| Banners y fotografías editoriales | Biblioteca de medios de WordPress; seleccionar y enlazar desde UX Builder/UX Blocks. Registrar créditos/licencias junto al activo o en el proceso editorial. |
| Textos y botones | Campos de texto y Button de UX Builder/UX Blocks; mantener copy comercial fuera del CSS/PHP. |
| Secciones | Página de inicio editada visualmente con UX Builder; UX Blocks para secciones globales o reutilizables, si la instalación los tiene habilitados. |
| Envíos | Ajustes nativos de WooCommerce para zonas, métodos y tarifas; checkout como fuente del cálculo según dirección y carrito. |
| Garantías y políticas | Páginas de WordPress enlazadas desde header/footer y desde las fichas que correspondan. Los detalles por producto se gestionan en el producto o en un campo/atributo cuya necesidad se confirme; no se inventan en la maqueta. |

## Cómo preservar la apariencia aprobada

1. Usar `aprobado-2026-12-08/` como referencia visual inmutable durante la
   integración.
2. Construir la estructura con elementos nativos y añadir las clases
   `sm-`/`sm-home-*` correspondientes; guardar encabezados, fondos, orden,
   anchos y proporciones de imagen tal como aparecen en la referencia.
3. Mantener el CSS propio aislado en el tema hijo. No editar archivos de
   Flatsome ni copiar plantillas de WooCommerce.
4. Confirmar el orden de carga y el handle real del CSS del tema padre en la
   versión instalada antes de declarar dependencias. El `enqueue-assets.php`
   actual no asume un handle no verificado; el orden también debe probarse en
   staging.
5. Hacer revisión visual en escritorio, tablet y móvil y validar enlaces,
   accesibilidad de imágenes, menú, carrito, checkout, inventario y métodos
   de envío antes de publicar.

## Compatibilidad y datos pendientes

No se han consultado la tienda publicada, el hosting ni una instalación de
WordPress. Estos datos siguen **pendientes de verificación**:

- Versión exacta de WordPress.
- Versión de PHP del hosting y versiones requeridas por el tema/plugins.
- Versión exacta de Flatsome.
- Versión exacta de WooCommerce.
- Disponibilidad y acceso efectivo a UX Builder y UX Blocks.
- Disponibilidad de Header Builder/Footer Builder en la versión instalada.
- Acceso autorizado al hosting y existencia de un entorno de staging.
- Acceso de prueba a WordPress con permisos para editar la página y productos.
- Configuración existente de marcas, atributos, productos de exhibición,
  políticas, pagos, envíos y medios con licencia.

No empezar la instalación o migración productiva hasta reunir esos datos,
confirmar compatibilidad con la documentación de las versiones concretas y
preparar backup/staging. No se han ejecutado actualizaciones ni cambios en
WordPress.
