Master Plan - Prueba Técnica PrestaShop: Módulo productbadges

1. Modo de proceder con el Agente (Antigravity)

Para que el agente trabaje de forma eficiente lo vamos a dividir en las siguientes fases iterativas (Prompts estructurados):

Fase 1: Esqueleto y Base de Datos

Instrucción al Agente: "Crea la estructura base del módulo productbadges para PrestaShop 1.7.8. Genera el archivo principal productbadges.php con los métodos install() y uninstall(). Debes crear un archivo sql/install.php y sql/uninstall.php que defina 4 tablas: la tabla principal (ps_productbadges), la tabla multilingüe (ps_productbadges_lang), la tabla multitienda (ps_productbadges_shop) y la tabla pivote de asignación a productos (ps_productbadges_product). Asegúrate de usar ENGINE=_MYSQL_ENGINE_ y eliminar las tablas en el uninstall."

Fase 2: Modelo de Datos (ObjectModel)

Instrucción al Agente: "Genera la clase ProductBadge extendiendo de ObjectModel. Define la propiedad $definition mapeando los campos de la BD. Asegúrate de configurar 'multilang' => true y 'multilang_shop' => true. Añade validaciones estrictas usando isColor, isString, isBool, etc."

Fase 3: Backoffice - CRUD de Etiquetas

Instrucción al Agente: "Crea el controlador AdminProductBadgesController extendiendo ModuleAdminController. Usa HelperList para mostrar el listado de badges creados y HelperForm para el formulario de creación/edición. Configura el controlador para que soporte multitienda y multidioma automáticamente llamando al parent."

Fase 4: Configuración del Módulo y Asignación

Instrucción al Agente: "Añade el método getContent() en el archivo principal para la configuración global (Activar global, Mostrar en listados, Mostrar en ficha, Max badges por producto) usando HelperForm y guardando en Configuration. Además, implementa un hook en la ficha de producto del Backoffice (hookDisplayAdminProductsExtra) para permitir asignar múltiples badges al producto actual."

Fase 5: Frontoffice y Hooks de visualización

Instrucción al Agente: "Implementa los hooks de front. hookDisplayHeader para inyectar un CSS mínimo. Luego implementa hookDisplayProductPriceBlock (o el recomendado para 1.7 según la vista) y hookDisplayProductAdditionalInfo. Crea una función privada getProductBadges($id_product) que haga una consulta SQL a las tablas creadas, respetando el id_lang y id_shop actuales, y un LIMIT según la configuración. Retorna la vista con $this->display() y un archivo TPL."

3. Ejemplo Técnico y Arquitectura (El "Cómo funciona")

Esta es la documentación arquitectónica que debes vigilar que el agente construya exactamente así:

A. Estructura de Base de Datos (Eficiente y Escalable)

Necesitamos 4 tablas para cumplir estrictamente con los estándares PS 1.7:

_productbadges: Campos estáticos (id_productbadges, bg_color, text_color, position, active).

_productbadges_lang: Textos traducibles (id_productbadges, id_lang, id_shop, name). Ojo: id_shop es clave aquí si la traducción varía por tienda, aunque para simplificar se puede omitir si se asume mismo idioma para todas las tiendas, pero PS lo exige en multilang estricto.

_productbadges_shop: Vinculación de tienda (id_productbadges, id_shop).

_productbadges_product: Tabla relacional pura (id_productbadges, id_product).

B. El ObjectModel (ProductBadge.php)

El core de la eficiencia. Al definir correctamente esto, PrestaShop gestiona el CRUD multitienda casi solo:

Validaciones vitales: Obligar al agente a usar Validate::isColor para los HEX de color y Validate::isCleanHtml o isGenericName para el texto.

C. Sistema de Hooks (Front-end)

PrestaShop 1.7 cambió mucho los hooks de front. El enfoque eficiente es:

Listados de productos: El mejor hook sin ensuciar el core es displayProductPriceBlock interceptando un tipo específico (ej. $params['type'] == 'weight' o similar) O displayProductListReviews.

Ficha de producto: displayProductAdditionalInfo o displayProductPriceBlock dependiendo de dónde se quiera visualmente.

Carga de Assets: displayHeader. El CSS debe ser muy ligero y usar Flexbox/Absolute positioning para colocar el badge sobre la imagen basado en el campo position (ej. clases .badge-top-left, .badge-top-right).

D. Rendimiento y Seguridad (Puntos a revisar)

SQL Injection: Exige al agente que cada consulta custom que haga (especialmente al recuperar las badges por producto en el front) use (int)$id_product y Db::getInstance()->executeS().

Caché: Si el agente es muy bueno, sugiérele que cachee el resultado del Front en Smarty ($this->isCached()), ya que las badges no cambian por usuario, sino por producto. Esto demuestra un nivel Senior enorme.

MEGA-Prompt:

INSTRUCCIONES MAESTRAS PARA AGENTE AUTÓNOMO (ANTIGRAVITY)

Rol del Agente: Eres un Senior Backend Developer experto en PrestaShop 1.7. Tu tarea es generar de forma autónoma, completa y sin requerir intervenciones intermedias, el módulo productbadges para una prueba técnica.
Contexto del Sistema: Estás operando en un entorno con terminal PowerShell y Git inicializado.

Debes ejecutar este plan secuencialmente, creando los archivos y ejecutando los comandos de terminal indicados. No omitas la seguridad, el soporte multitienda (_shop) ni el multidioma (_lang).

FASE 1: Preparación del Entorno (PowerShell & Git)

Ejecuta los siguientes comandos en la terminal de PowerShell para preparar la rama y el directorio:

git checkout main
git checkout -b feature/product-badges-module
New-Item -ItemType Directory -Force -Path "modules/productbadges"


A partir de ahora, todos los archivos generados deben ubicarse dentro de modules/productbadges/.

FASE 2: Generación de Código del Módulo (PrestaShop 1.7)

Genera los siguientes archivos con sus respectivas lógicas. Escribe el código completo, listo para producción.

1. Archivos SQL (sql/install.php y sql/uninstall.php)

Crea las consultas para 4 tablas usando _MYSQL_ENGINE_.

ps_productbadges: id_productbadges, bg_color, text_color, position, active.

ps_productbadges_lang: id_productbadges, id_lang, id_shop, name.

ps_productbadges_shop: id_productbadges, id_shop.

ps_productbadges_product: id_productbadges, id_product (Tabla pivote).

2. ObjectModel (classes/ProductBadge.php)

Genera la clase ProductBadge extendiendo de ObjectModel.

Define $definition mapeando las 4 tablas.

Configura 'multilang' => true y 'multilang_shop' => true.

Usa validaciones de clase Validate (isColor, isString, isBool).

3. Archivo Principal (productbadges.php)

Crea la clase principal del módulo extendiendo Module.

Constructor: Define nombre, tab, versión, autor, etc.

Install: Llama a sql/install.php, registra los hooks: displayHeader, displayProductPriceBlock, y displayAdminProductsExtra.

Uninstall: Llama a sql/uninstall.php y borra la configuración.

getContent(): Crea un formulario de configuración general (ej. límite máximo de insignias por producto) usando HelperForm.

Hooks de Front: En hookDisplayProductPriceBlock, recupera las insignias asociadas al id_product actual (validando tienda e idioma) y pásalas a Smarty.

Hook de Back: En hookDisplayAdminProductsExtra, crea un formulario básico para asignar insignias existentes al producto actual.

4. Controlador de Administración (controllers/admin/AdminProductBadgesController.php)

Extiende ModuleAdminController.

Implementa un CRUD completo usando HelperList y HelperForm del framework Legacy de PrestaShop.

Permite crear, editar, eliminar y cambiar el estado (active) de las insignias.

5. Vistas y Assets (Front y Back)

views/css/productbadges.css: Crea clases CSS usando Flexbox o Absolute positioning para .badge-top-left, .badge-top-right, etc.

views/templates/hook/product_badges.tpl: Plantilla Smarty que itere sobre la variable $badges generada por el hook del front y pinte un <span> o <div> con los colores configurados.

views/templates/hook/admin_product_extra.tpl: Plantilla para el tab en la ficha del producto en el backoffice (para asignar la insignia).

FASE 3: Generación de Documentación

Crea los siguientes archivos Markdown en la raíz del repositorio (fuera de la carpeta del módulo, en el root principal):

1. README.md

Genera una documentación completa del proyecto.

Título: Prueba Técnica - Módulo Product Badges para PrestaShop 1.7.

Descripción: Resumen de lo que hace el módulo (creación de insignias personalizadas y asignación a productos).

Instalación: Pasos estándar para instalar un módulo en PrestaShop.

Uso: Breve explicación de cómo ir al backoffice a crear insignias y cómo asignarlas.

2. IA.md

Genera el documento de trazabilidad y coworking. Escribe exactamente esta estructura:

# Uso de Inteligencia Artificial (Agente Autónomo)

Para el desarrollo de esta prueba técnica, se ha adoptado una metodología de **Supervisión Senior / Tech Lead**. 

El trabajo manual repetitivo (boilerplate, scaffolding MVC, y estructura SQL) fue delegado a un agente autónomo de IA (Antigravity), guiado mediante un "Mega-Prompt" de arquitectura diseñado por mí. 

Mi rol como desarrollador se ha centrado en:
1. Diseñar la arquitectura relacional estricta (Tablas `_lang`, `_shop` y pivote).
2. Definir los estándares de seguridad y validación de PrestaShop 1.7 (`ObjectModel`, `HelperForm`).
3. Auditoría de código, Testing y QA del resultado generado.

### Auditoría y Debugging (Correcciones Manuales)
*(Espacio reservado para documentar los ajustes manuales realizados tras la ejecución del agente. Por ejemplo, correcciones en consultas SQL mal formateadas por la IA, ajustes de Hooks en el entorno Symfony de PrestaShop 1.7, o solución de problemas de caché en Smarty).*


FASE 4: Confirmación y Sincronización (PowerShell & Git)

Una vez que hayas creado de forma exitosa todo el código y la documentación, ejecuta los siguientes comandos en PowerShell para guardar los cambios en el repositorio:

git add .
git commit -m "feat: complete automated development of productbadges module"
git push -u origin feature/product-badges-module


Instrucción Final para el Agente: Procede a ejecutar este plan completo de principio a fin de forma silenciosa. Al terminar, infórmame de que el código ha sido subido a la rama.