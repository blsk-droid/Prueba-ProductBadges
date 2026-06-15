PRIMERA ITERACIÓN USANDO IA

# Uso de Inteligencia Artificial (Agente Autónomo)

Para el desarrollo de esta prueba técnica, se ha adoptado una metodología de **Supervisión Senior / Tech Lead**. 

El trabajo manual repetitivo (boilerplate, scaffolding MVC, y estructura SQL) fue delegado a un agente autónomo de IA (Antigravity), guiado mediante un "Mega-Prompt" de arquitectura diseñado por mí. 

Mi rol como desarrollador se ha centrado en:
1. Diseñar la arquitectura relacional estricta (Tablas `_lang`, `_shop` y pivote).
2. Definir los estándares de seguridad y validación de PrestaShop 1.7 (`ObjectModel`, `HelperForm`).
3. Auditoría de código, Testing y QA del resultado generado.


SEGUNDA ITERACIÓN SIN USAR IA (documentación)
### Auditoría y Debugging (Correcciones manuales)

Uso de IA en este proyecto
1. Herramientas utilizadas

Versión / Modelo: Agente Antigravity Última versión
Autonómo (generación de boilerplate, estructura y código) en un 60%
Gemini 3.1 Pro (correcciones de código) 30%
Commits y subida manual a Git 10%

2. Configuración del proyecto
Antigravity Agent / Gemini.md
No se utiliza un archivo global de directrices de agente en el repo porque se optó por un Mega-Prompt de ejecución "One-Shot" inyectado directamente en el contexto de Antigravity, definiendo las reglas estrictas de arquitectura PrestaShop 1.7 (MVC, ObjectModel, Framework Legacy).

Settings.json u otra configuración equivalente
Ninguno. Se utilizaron los permisos estándar de lectura/escritura de archivos del agente.

3. Skills personalizadas
Ninguna.

4. Slash commands personalizados
Ninguna, no hicieron falta, aunque sí solía usarlos cuando no usaba asistencia IA para guardar archivos que no podía subir en el momento de crearlos/actualizarlos por inconsistencias entre códigos distintos y quejas de git.

5. Sub-agentes invocados
Ninguna de forma explícita, el agente principal planificó y ejecutó la estructura del módulo de forma secuencial en una única sesión.

6. MCPs (Model Context Protocol)

¿Para qué se usó?, ¿me aportó algo?
Basicamente lo usé para generar toda la estructora del proyecto y la escritura del código, con ello conseguía que la capacidad del agente Antigravity con los directorios MVC de PrestaShop fuera autónoma, aunque falló al no tener debidamente configurado Git, esa parte (commit y subida) la hice manual.

7. Prompts importantes

Herramienta: Agente Antigravity
Prompt: "Actúa como un desarrollador Senior de PrestaShop 1.7. Genera de forma autónoma un módulo productbadges cumpliendo estos requisitos: 4 tablas SQL (relacionales y multilang), ObjectModel con validaciones estrictas (isColor), ModuleAdminController (Legacy) para CRUD, configuración en getContent() y hooks de front (displayProductPriceBlock). Genera todo el código en la carpeta modules/productbadges/..."
Qué generó (resumen): Estructura completa de archivos, clases, controladores, vistas y SQL del módulo.
Qué hice con el output: Acepté la estructura base (muy precisa), pero realicé una auditoría manual de seguridad y lógica de negocio (detallado en la sección 8).

8. Errores que detecté
Nota: Durante el desarrollo, utilicé la IA para el boilerplate, pero asumiendo la responsabilidad de la arquitectura. Detecté los siguientes fallos críticos de la IA al trabajar con la arquitectura de PrestaShop 1.7:

1. Error de Entorno Git
¿Qué se generó?: Fallo en la ejecución del control de versiones (Git) retornando CommandNotFoundException.
¿Qué estaba mal?: El entorno de ejecución de la IA carecía de acceso a las herramientas del sistema host (PATH).
Cómo lo corregí: Tomé el control en mi terminal manual, creé la rama (git checkout -b feature/product-badges-module) e hice el commit asegurando la integridad de los archivos.

2. Alucinación de Arquitectura Legacy vs Symfony (IMPORTANTE)
¿Qué se generó?: Ubicó la lógica para guardar las etiquetas del producto dentro del método hookDisplayAdminProductsExtra usando Tools::isSubmit(), y omitió registrar el hook actionProductUpdate.

¿Qué estaba mal?: En PrestaShop 1.6 esto funcionaba, pero en PS 1.7 la ficha de producto se gestiona mediante Symfony y llamadas AJAX. Un hook de tipo display solo sirve para renderizar la vista. El código de la IA jamás iba a insertar o borrar la relación en la base de datos al guardar el producto.

Cómo lo corregí:
1. Registré el hook actionProductUpdate en el método install().

2. Limpié hookDisplayAdminProductsExtra dejándolo exclusivamente como un renderizador hacia Smarty.

y 3. Implementé la lógica correcta en hookActionProductUpdate($params), interceptando la petición global de guardado ($_POST['product_badges_assigned']) y añadiendo la validación cruzada con $_POST['form']['id_product'] para detectar cuando el usuario desmarca todas las insignias (array vacío) y borrar los registros correctamente.

9. Partes donde NO usé IA
Auditoría de Arquitectura (Symfony vs Legacy), hice testing: La IA falló al distinguir el ciclo de vida del guardado de productos en PS 1.7, por lo que la reescritura de los hooks y la inyección SQL (Db::getInstance()->delete / insert) la realicé y depuré manualmente.
Integración en Git: Gestionado manualmente, a veces es conveniente hacerlo así.

10. Reflexión final
¿Qué me ahorró la IA en este ejercicio? Me ahorró un  90% de trabajo. La escritura del "Boilerplate" es laboriosa: la creación de los instaladores SQL, la tediosa definición del array $definition en el ObjectModel, y la sintaxis de array anidado de HelperForm para el Backoffice.
¿Qué me entorpeció o me llevó por mal camino? Las IAs generativas no entienden la transición inacabada de PrestaShop (Backoffice Legacy vs Ficha de Producto en Symfony). Intentó resolver todo como si fuera PrestaShop 1.6, lo que requirió una auditoría estricta por mi parte para que el módulo fuera realmente funcional.
¿Qué cambiaría de mi flujo con IA si lo repitiera? Tal vez ser más concreto a la hora de indicarle a la IA en el master prompt algo como "La ficha de producto está en Symfony, por lo que el guardado debe capturarse en hookActionProductUpdate". Asumí que la IA sabía esto por defecto y está claro que no, no tuvo en cuenta PS 1.7, fue un error mío de planificación.
(Nota: esta documentación la he escrito a mano sin la ayuda de la IA), obviamente hice copypaste de algunos errores y cosas con nombres raros, fui medianamente rapido.)
