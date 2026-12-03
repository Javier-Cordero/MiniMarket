**FACULTAD DE CIENCIAS DE LA COMPUTACIÓN Y TELECOMUNICACIONES**

**![](images/image1.png)**

**SISTEMA PARA LA GESTIÓN DE MINIMARKETS**

**INTEGRANTES:**

Hinojosa Rodriguez Gian Franco 222008644

Choque Flores Fabio Andres 220000905

Javier Cordero Mamani 217013600

Felix Cristian Hidalgo Quispe 217023037

Santa Cruz de la Sierra, 12 de octubre del 2026

**Índice**

[**1\. Introducción 4**](#1-introducción)

[**2\. Antecedentes del problema 4**](#2-antecedentes-del-problema)

[2.1. Planteamiento del problema 6](#21-planteamiento-del-problema)

[2.2. Objeto de Estudio 6](#22-objeto-de-estudio)

[**3\. Objetivos 7**](#3-objetivos)

[3.2. Objetivos específicos 7](#32-objetivos-específicos)

[**4\. Justificación 8**](#4-justificación)

[4.1. Justificación Práctica 8](#41-justificación-práctica)

[4.2. Justificación Económica 8](#-42-justificación-económica)

[4.3. Justificación Social 9](#-43-justificación-social)

[4.4. Justificación Metodológica 9](#-44-justificación-metodológica)

[4.5. Justificación Teórica 9](#-45-justificación-teórica)

[4.6. Justificación Personal 10](#_3nho5l387e0j)

[**5\. Delimitación de la investigación 10**](#5-delimitación-de-la-investigación)

[Delimitación temática 10](#delimitación-temática)

[5.1 Delimitación espacial 12](#51-delimitación-espacial)

[5.2 Delimitación temporal 13](#52-delimitación-temporal)

[**6\. Propuesta de solución al planteamiento del problema 16**](#propuesta-de-solución-al-planteamiento-del-problema)

[6.1. Tipo de Investigación 17](#61-tipo-de-investigación)

[6.2. Método de Investigación 17](#62-método-de-investigación)

[6.3. Técnicas e Instrumentos de Investigación 17](#63-técnicas-e-instrumentos-de-investigación)

[6.4. Población y Muestra 18](#64-población-y-muestra)

[**Índice tentativo y Fundamentos Teóricos 18**](#índice-tentativo-y-fundamentos-teóricos)

[Índice tentativo (Marco Teórico) 18](#índice-tentativo-marco-teórico)

[**1.- Acta de reunión inicial 19**](#1--acta-de-reunión-inicial)

[1.1 - Propósito del documento 19](#11---propósito-del-documento)

[**2.- Contexto de REUNION CON LOS CLIENTES 20**](#2--contexto-de-reunion-con-los-clientes)

[2.1 DATOS DE LA REUNIÓN 20](#21-datos-de-la-reunión)

[2.2 Participantes 20](#22-participantes)

[2.3 Método empleado 21](#23-método-empleado)

[2.4 Fuentes de Derivación 21](#24-fuentes-de-derivación)

[**3.- Actores y Necesidades en General 22**](#-3--actores-y-necesidades-en-general)

[**4\. Codificación 23**](#4-codificación)

[**5\. Requerimientos de usuario del gerente o propietario 24**](#5-requerimientos-de-usuario-del-gerente-o-propietario)

[**6\. Requerimientos de usuario del administrador 25**](#6-requerimientos-de-usuario-del-administrador)

[**7\. Requerimientos del Contador 27**](#7-requerimientos-del-contador)

[**8\. Requerimientos de usuario del Cajero. 28**](#8-requerimientos-de-usuario-del-cajero)

[**9\. Requerimientos de usuario de encargado de almacén 30**](#9-requerimientos-de-usuario-de-encargado-de-almacén-)

[**10\. Requerimientos de usuario transversales 32**](#10-requerimientos-de-usuario-transversales)

[**11\. Necesidades excluidas de la primera versión 34**](#11-necesidades-excluidas-de-la-primera-versión)

[**12\. Reglas de negocio identificadas 34**](#12-reglas-de-negocio-identificadas)

[**13 Distribución por prioridad 36**](#13-distribución-por-prioridad)

[**15\. Acta de validación con los clientes 36**](#15-acta-de-validación-con-los-clientes)

[15.1 Acuerdos alcanzados 36](#151-acuerdos-alcanzados)

[15.2 Observaciones de los clientes 37](#152-observaciones-de-los-clientes)

[15.3 Criterio de aprobación 38](#153-criterio-de-aprobación)

[16\. Firmas de conformidad 38](#16-firmas-de-conformidad)

[**Sistema de inventario y ventas para minimarket 39**](#sistema-de-inventario-y-ventas-para-minimarket)

[UC-01: Iniciar sesión 44](#uc-01-iniciar-sesión)

[UC-02: Gestionar usuarios y roles 46](#uc-02-gestionar-usuarios-y-roles)

[UC-03: Registrar producto 47](#uc-03-registrar-producto)

[UC-04: Actualizar y desactivar producto 49](#uc-04-actualizar-y-desactivar-producto)

[UC-05: Gestionar categorías, marcas y unidades 51](#uc-05-gestionar-categorías-marcas-y-unidades)

[UC-06: Consultar historial de precios 53](#uc-06-consultar-historial-de-precios)

[UC-07: Buscar productos 55](#uc-07-buscar-productos)

[UC-08: Configurar stock mínimo 57](#uc-08-configurar-stock-mínimo)

[UC-09: Configurar promociones 59](#uc-09-configurar-promociones)

[UC-10: Registrar proveedor 62](#uc-10-registrar-proveedor)

[UC-11: Registrar orden de compra 63](#uc-11-registrar-orden-de-compra)

[UC-12: Recibir mercadería 65](#uc-12-recibir-mercadería)

[UC-13: Consultar inventario 67](#uc-13-consultar-inventario)

[UC-14: Registrar movimiento o ajuste de inventario 69](#uc-14-registrar-movimiento-o-ajuste-de-inventario)

[UC-15: Dar de baja producto vencido o dañado 70](#uc-15-dar-de-baja-producto-vencido-o-dañado)

[UC-16: Consultar alertas de stock y vencimiento 72](#uc-16-consultar-alertas-de-stock-y-vencimiento)

[UC-18: Registrar venta 75](#uc-18-registrar-venta)

[UC-19: Emitir comprobante de venta 78](#uc-19-emitir-comprobante-de-venta)

[UC-20: Cancelar venta pendiente 78](#uc-20-cancelar-venta-pendiente)

[UC-21: Registrar devolución 80](#uc-21-registrar-devolución)

[UC-22: Cerrar caja 82](#uc-22-cerrar-caja)

[UC-23: Consultar reportes de ventas y productos más vendidos 83](#uc-23-consultar-reportes-de-ventas-y-productos-más-vendidos)

[UC-24: Consultar reportes de compras 85](#uc-24-consultar-reportes-de-compras)

[UC-25: Consultar reporte de inventario, rotación y pérdidas 86](#uc-25-consultar-reporte-de-inventario-rotación-y-pérdidas)

[UC-26: Consultar cierres y diferencias de caja 88](#uc-26-consultar-cierres-y-diferencias-de-caja)

[UC-27: Consultar historial de operaciones 89](#uc-27-consultar-historial-de-operaciones)

[UC28: Exportar reportes 90](#uc28-exportar-reportes)

[UC-29: Respaldar y restaurar información 92](#uc-29-respaldar-y-restaurar-información)

[UC-30: Configurar medios de pago y cuenta QR 94](#uc-30-configurar-medios-de-pago-y-cuenta-qr)

[UC-31 Configurar medios de pago y cuenta Qr 96](#uc-31-configurar-medios-de-pago-y-cuenta-qr)

[Modelo entidad-relación por módulos 96](#modelo-entidad-relación-por-módulos)

[Tablas y casos de uso que cubren 101](#tablas-y-casos-de-uso-que-cubren)

[Decisiones de diseño 101](#decisiones-de-diseño)

# 1. **Introducción**

El comercio minorista de pequeña escala —tiendas de barrio, minimarkets y negocios familiares— constituye una parte fundamental de la economía urbana, al proveer productos de primera necesidad a la población de forma cercana y accesible. Sin embargo, a pesar de su relevancia social y económica, la mayoría de estos negocios continúa gestionando su inventario y sus ventas mediante métodos manuales, como cuadernos de registro o, en el mejor de los casos, hojas de cálculo actualizadas de forma esporádica. Esta forma de trabajo, heredada de prácticas comerciales tradicionales, ha demostrado ser insuficiente frente a las exigencias actuales de control, precisión y rapidez en la toma de decisiones.

La falta de un sistema estructurado de gestión de inventario genera consecuencias directas sobre la rentabilidad del negocio. A esto se suma que los propietarios de estos negocios, en general, no cuentan con formación en herramientas digitales ni con el presupuesto necesario para adquirir soluciones comerciales de gestión, lo que perpetúa un ciclo de control deficiente e ineficiencia operativa.

En ese contexto, nuestro trabajo radica en abordar esta problemática partiendo de un análisis riguroso del usuario, su procedimiento actual y los factores sociales, económicos y técnicos que inciden en el problema, antes de plantear cualquier solución tecnológica. Se tiene como objeto de estudio el proceso de control de inventario y gestión de ventas en tiendas de barrio y minimarkets, y se busca desarrollar un sistema orientado a este tipo de negocios, aplicando de manera sistemática las técnicas de recolección, especificación y validación de requerimientos abordadas a lo largo de la materia.

# 2. **Antecedentes del problema**

El comercio minorista de pequeña escala tiene una larga tradición en la economía local, siendo una de las principales fuentes de abastecimiento de productos de primera necesidad para la población, especialmente en zonas urbanas y periurbanas. Históricamente, la administración de estos negocios se ha basado en el conocimiento empírico del propietario, quien gestiona el inventario, las ventas y los pedidos a proveedores a partir de su experiencia y memoria, sin apoyo de herramientas tecnológicas.

Con el crecimiento de la competencia en el sector (marcado por la expansión de supermercados, cadenas de conveniencia y plataformas de comercio electrónico), las tiendas de barrio y minimarkets han quedado en desventaja frente a negocios que sí cuentan con sistemas de gestión que les permiten operar con mayor eficiencia, reducir pérdidas y responder con rapidez a la demanda. Esta brecha tecnológica se ha hecho más evidente en los últimos años, en los que la digitalización de procesos comerciales dejó de ser una opción y pasó a ser una condición necesaria para la sostenibilidad de cualquier negocio, sin importar su tamaño.

En cuanto a soluciones existentes, en el mercado se encuentran sistemas de gestión de inventario y punto de venta (POS) orientados principalmente a medianas y grandes empresas, los cuales ofrecen funcionalidades robustas pero a un costo de adquisición y mantenimiento que resulta inaccesible para un minimarket o tienda de barrio. Asimismo, existen aplicaciones móviles genéricas de control de gastos o ventas que, si bien son gratuitas o de bajo costo, no están diseñadas específicamente para gestionar inventario con control de vencimientos, alertas de stock ni reportes de rotación de productos, por lo que no logran cubrir de forma integral la necesidad identificada en este tipo de negocios.

Esta situación motiva el presente trabajo: la ausencia de una solución tecnológica accesible, sencilla de usar y adaptada a la realidad operativa y económica de las tiendas de barrio, evidencia la necesidad de desarrollar un sistema de gestión de inventario y ventas que responda específicamente a este segmento del comercio, partiendo de un levantamiento riguroso de requerimientos que refleje sus procesos reales y sus limitaciones.

A continuación se presenta el diagrama de Ishikawa (causa-efecto) que resume las principales causas identificadas que inciden en el deficiente control de inventario y ventas en las tiendas de barrio y minimarkets, agrupadas en seis categorías: método, mano de obra, tecnología, recursos/presupuesto, medición y control, y entorno/mercado.

![](images/image2.png)

_Figura 1. Diagrama de Ishikawa — Causas del deficiente control de inventario y ventas en tiendas de barrio_

## 2.1. Planteamiento del problema

La falta de un registro automatizado de entradas y salidas de mercancía en las tiendas de barrio y minimarkets genera pérdidas económicas por vencimiento de productos, descuadres de caja e ineficiencias en los tiempos de atención. Esta investigación busca determinar cómo influye la implementación de un sistema web de gestión de inventario y ventas en el control operativo y la rentabilidad de los comerciantes minoristas de minimarkets.

## 2.2. Objeto de Estudio

El proceso de gestión de inventarios y registro de ventas en las tiendas de barrio y minimarkets.

# 3. Objetivos

3.1. Objetivos generales

Desarrollar un sistema web de gestión de inventario y ventas, mediante el análisis de requisitos, diseño de software e implementación de un punto de venta, para optimizar el control de stock y reducir descuadres de caja

## 3.2. Objetivos específicos

1\. Identificar y analizar los procesos actuales de control de inventario y registro de ventas que realizan los propietarios y personal de tiendas de barrio y minimarkets, para determinar los requerimientos funcionales y no funcionales del sistema, mediante entrevistas y observación directa en el contexto de Santa Cruz de la Sierra.

2\. Diseñar el módulo de gestión de inventario que permita el registro, actualización y consulta en tiempo real de las existencias de productos, para eliminar la dependencia del registro manual en cuaderno o Excel y reducir los errores humanos en el control de stock.

3\. Implementar un sistema de alertas y notificaciones sobre fechas de vencimiento y niveles mínimos de stock, para prevenir pérdidas económicas por productos caducados o faltantes, permitiendo al propietario tomar acciones oportunas de reposición y retiro.

4\. Desarrollar el módulo de registro y consulta de ventas que genere automáticamente reportes de los productos más vendidos, ingresos diarios y comportamiento de la demanda, para que el propietario planifique sus compras con base en datos reales y no en la experiencia empírica.

5\. Validar el sistema mediante pruebas funcionales y de usabilidad con los usuarios finales (propietarios y personal de tiendas de barrio y minimarkets), para asegurar que la solución sea comprensible, accesible y adaptable a las condiciones tecnológicas limitadas del contexto boliviano.

# 4. **Justificación**

## **4.1. Justificación Práctica**

Las tiendas de barrio y minimarkets de la ciudad de Santa Cruz de la Sierra enfrentan diariamente pérdidas económicas por descontrol de stock, productos vencidos y falta de información confiable para la toma de decisiones. Actualmente, el control se realiza de forma visual y manual, lo que genera errores, olvidos y una gestión reactiva. Un sistema de inventario y ventas permitirá a estos negocios contar con información actualizada y en tiempo real, reduciendo pérdidas y optimizando la reposición de productos. La solución es práctica porque se adapta a la realidad operativa del negocio, sin requerir conocimientos técnicos avanzados ni infraestructura costosa.

## 4.2. Justificación Económica

La implementación del sistema representa una inversión accesible en comparación con los sistemas comerciales de gestión, cuyo costo suele ser elevado para un negocio minorista de barrio. Al reducir las pérdidas por productos vencidos, evitar el desabastecimiento de productos de alta rotación y mejorar la planificación de compras, el sistema permitirá incrementar la rentabilidad del negocio. Asimismo, al automatizar el registro de ventas y la generación de reportes, se reduce el tiempo administrativo del propietario o encargado, liberándose para otras tareas productivas.

## **4.3. Justificación Social**

El proyecto beneficia directamente a los propietarios, personal y clientes de las tiendas de barrio y minimarkets, quienes constituyen un sector fundamental en la economía local y en el abastecimiento de la comunidad. Al mejorar la gestión del negocio, se contribuye a la sostenibilidad de estos emprendimientos familiares, que en muchos casos dependen de una o dos personas para toda la administración. Además, al facilitar el acceso a herramientas digitales de bajo costo y fácil uso, se promueve la inclusión tecnológica de pequeños comerciantes con poca capacitación en herramientas informáticas.

## **4.4. Justificación Metodológica**

El desarrollo del proyecto aplica un enfoque sistemático de ingeniería de requisitos y modelado, utilizando técnicas de recolección de información como entrevistas, observación directa y análisis documental. Esto permite identificar con precisión las necesidades reales de los usuarios y traducirlas en requerimientos funcionales y no funcionales verificables. La metodología empleada servirá como referencia para futuros proyectos de software orientados a micro y pequeños negocios en contextos similares.

## **4.5. Justificación Teórica**

El proyecto se sustenta en teorías y buenas prácticas de ingeniería de software, específicamente en el área de ingeniería de requisitos, modelado de sistemas y desarrollo de aplicaciones de gestión. Conceptos como el análisis de procesos de negocio, la modelación de datos, la gestión de inventarios (stock mínimo, punto de pedido, rotación de productos) y la usabilidad de sistemas para usuarios no técnicos constituyen el marco teórico que respalda el diseño y desarrollo de la solución propuesta.

**4.6. Justificación Personal**

Como estudiantes de la carrera de Informática, el proyecto representa una oportunidad para aplicar los conocimientos adquiridos en la asignatura de Ingeniería en Requisitos y Modelado, así como para desarrollar competencias en análisis, diseño y validación de sistemas de información. Asimismo, motiva la vinculación con una problemática real de la comunidad, permitiendo que el trabajo académico tenga un impacto positivo en el entorno social y económico local

# 5. **Delimitación de la investigación**

## **Delimitación temática**

La presente investigación se enmarca en el área de la ingeniería de software aplicada a la gestión comercial minorista, específicamente en el desarrollo de un sistema web de gestión de inventario y ventas, también denominado sistema de punto de venta, dirigido a tiendas de abarrotes y minimarkets. El sistema se plantea como una herramienta de apoyo para centralizar la información operativa del negocio y facilitar el registro, consulta y seguimiento de las actividades comerciales que se realizan diariamente.

El estudio considera las necesidades habituales de establecimientos que manejan una cantidad diversa de productos, realizan ventas frecuentes y requieren disponer de información actualizada para tomar decisiones relacionadas con la reposición de mercancía, el control de caja y la identificación de pérdidas. En este contexto, el sistema web permitirá organizar los datos de productos, movimientos de inventario, transacciones y usuarios autorizados, procurando que la información se encuentre disponible de forma clara y oportuna para los responsables del negocio.

El estudio abarca los siguientes aspectos:

Gestión de inventarios: registra las entradas y salidas de mercancía, la actualización de existencias y el control del stock mínimo definido para cada producto. También incluye la generación de alertas relacionadas con niveles reducidos de inventario y fechas próximas de vencimiento, especialmente en productos perecederos. Asimismo, se considera la rotación de productos como un indicador útil para identificar aquellos artículos que tienen una salida frecuente o, por el contrario, permanecen demasiado tiempo almacenados. Estas funciones pueden contribuir a reducir quiebres de stock, compras innecesarias y pérdidas ocasionadas por vencimiento o deterioro.

Registro de ventas: el ingreso de las transacciones realizadas en el establecimiento, la selección de productos, el cálculo de subtotales y totales, y la emisión de comprobantes de acuerdo con las características definidas para el sistema. También incluye el control de caja, mediante el registro de ingresos, retiros y otros movimientos relacionados con la jornada comercial. El arqueo permitirá comparar el monto esperado según las ventas registradas con el dinero disponible al cierre de la jornada, facilitando la identificación de posibles diferencias.

Reportes operativos: el sistema podrá organizar la información generada por las ventas y los movimientos de inventario en reportes de consulta diaria y periódica. Entre estos reportes se consideran las ventas por fecha, los productos con mayor movimiento, los artículos con bajo stock y las diferencias detectadas durante el arqueo de caja. Estos resultados no sustituyen el análisis del responsable del negocio, pero proporcionan una base ordenada para revisar el comportamiento de las operaciones y planificar acciones de reposición o control.

Análisis de requerimientos: se incluyen las técnicas de recolección, especificación y validación de requerimientos aplicadas a un contexto real de comercio minorista. Este proceso permitirá identificar las actividades que actualmente realizan los usuarios, las dificultades que enfrentan y la información que necesitan consultar o registrar. Además, se establecerán los requerimientos funcionales y no funcionales del sistema, considerando aspectos como la facilidad de uso, la seguridad de acceso, la integridad de los datos y la disponibilidad de la información. La validación de estos requerimientos se orientará a comprobar que las funciones propuestas respondan a las necesidades concretas de los encargados del establecimiento.

Control operativo y rentabilidad: se analizará el posible impacto del sistema en la reducción de pérdidas, la disminución de descuadres de caja y el mejor control de los productos disponibles. Para ello, podrán considerarse indicadores como la frecuencia de diferencias entre las ventas registradas y el efectivo recaudado, la cantidad de productos vencidos o faltantes y el tiempo empleado en consultar existencias o elaborar reportes. De esta manera, la evaluación no se limitará al funcionamiento técnico de la aplicación, sino que también examinará su aporte a la organización de las operaciones y al seguimiento de la rentabilidad del negocio.

El alcance contempla las funciones necesarias para que los usuarios autorizados puedan administrar productos, registrar movimientos, procesar ventas, consultar información y obtener reportes básicos. No obstante, el sistema se orienta principalmente al control operativo interno; por tanto, no pretende reemplazar procesos administrativos especializados ni resolver por sí solo todas las necesidades de gestión de la empresa.

No se abordan en este trabajo otros procesos como la gestión de recursos humanos, la contabilidad formal tributaria ni la logística de distribución a gran escala, por quedar fuera del alcance del objeto de estudio. Del mismo modo, no se contempla el análisis de cadenas de suministro complejas, la administración de múltiples sucursales ni la integración con plataformas externas que no sean necesarias para el funcionamiento básico del punto de venta. Estas exclusiones permiten delimitar la investigación y concentrar los esfuerzos en la gestión de inventarios, el registro de ventas y el control operativo de tiendas de abarrotes y minimarkets.

## **5.1 Delimitación espacial**

El estudio se desarrolló en tiendas de abarrotes y minimarkets ubicados en la ciudad de Santa Cruz en la San Martín de Porres, a unas cuadras del bajío. Estos establecimientos se caracterizan por atender principalmente a consumidores de su entorno inmediato, manejar una variedad amplia de productos de consumo diario y realizar un volumen constante de operaciones de compra y venta. En muchos casos, la administración del negocio recae directamente en sus propietarios o en un grupo reducido de familiares, quienes también se encargan de controlar el inventario, atender a los clientes y efectuar el cierre de caja.

La selección de este contexto responde a la necesidad de analizar las condiciones reales en las que se llevan a cabo las actividades comerciales y de identificar las dificultades relacionadas con el registro manual de productos, el seguimiento de las existencias y el control de las ventas. En estos negocios, la información puede registrarse mediante cuadernos, hojas de cálculo u otros mecanismos no integrados, lo que dificulta consultar datos actualizados y comparar los movimientos de inventario con las ventas realizadas. Por ello, el estudio busca validar una solución que se adapte a las capacidades, recursos y dinámicas del establecimiento.

El levantamiento de información y la validación del sistema se realizará en un conjunto de minimarkets y tiendas de barrio seleccionados mediante un muestreo intencional o por conveniencia, según la disponibilidad de los propietarios y las condiciones de acceso al establecimiento. La recopilación de información del negocio permitirá conocer los procesos actuales, sobre las necesidades de los usuarios y comprobar si las funciones propuestas responden a situaciones habituales del comercio minorista. Durante esta etapa podrán emplearse técnicas como la observación directa, las entrevistas y la aplicación de cuestionarios, de acuerdo con los objetivos específicos de la investigación.

Se gestionará previamente con los propietarios o responsables del establecimiento. Antes de recopilar información, se explicarán los objetivos del estudio, las actividades previstas y el uso académico de los datos obtenidos. La información proporcionada será tratada de manera confidencial y, evitando la divulgación de datos comerciales sensibles.

## **5.2 Delimitación temporal**

La investigación se desarrolla dentro del periodo académico establecido para la asignatura, el cual contempla dos momentos principales: la presentación de un avance parcial y la entrega final del proyecto al concluir la materia. El primer momento tiene como propósito evidenciar el progreso de la investigación, la identificación del problema, el diseño metodológico y el levantamiento inicial de información. La entrega final incluirá los resultados del análisis, el desarrollo de la aplicación, las pruebas realizadas, la documentación técnica y las conclusiones correspondientes.

A la fecha de elaboración del informe, el proyecto se encuentra en la fase de investigación y levantamiento de requerimientos. En esta etapa se busca comprender cómo se gestionan actualmente las ventas y el inventario en las tiendas seleccionadas, identificar las principales dificultades de los usuarios y establecer las funciones que deberá incorporar el sistema. La información obtenida durante el trabajo de campo servirá como base para definir los requerimientos funcionales y no funcionales de la aplicación.

**Las actividades realizadas hasta el momento se presentan a continuación:**

| Actividad                                                                                  | Estado    |
| ------------------------------------------------------------------------------------------ | --------- |
| Revisión documental y definición del problema                                              | Concluida |
| ---                                                                                        | ---       |
| Diseño de instrumentos de recolección, como encuestas, entrevistas y fichas de observación | Concluida |
| ---                                                                                        | ---       |
| Trabajo de campo en tiendas de San Martín de Porres, cerca del Bajío (Santa Cruz)          | En curso  |
| ---                                                                                        | ---       |
| Análisis de datos y especificación de requerimientos                                       | En curso  |
| ---                                                                                        | ---       |
| Validación de requerimientos con los usuarios                                              | Pendiente |
| ---                                                                                        | ---       |

La revisión documental permitió reunir antecedentes relacionados con los sistemas de inventario, las aplicaciones de punto de venta y el análisis de requerimientos en pequeños establecimientos comerciales. A partir de esta revisión se delimitó el problema de investigación y se estableció la relación entre la falta de herramientas integradas y las dificultades para controlar las existencias, registrar las ventas y verificar los movimientos de caja.

Por otra parte, los instrumentos de recolección fueron diseñados para obtener información desde diferentes perspectivas. Permitiendo recopilar datos generales sobre el negocio y sus prácticas de gestión; las entrevistas facilitarán conocer las necesidades y opiniones del propietarios o encargados; y las fichas de observación permitirán registrar directamente la forma en que se realizan actividades como el ingreso de productos, la atención de ventas y el cierre de caja. El uso combinado de estos instrumentos contribuirá a contrastar la información proporcionada con las actividades observadas en el establecimiento.

El trabajo de campo en tiendas de San Martín de Porres, cerca del Bajío (Santa Cruz), se encuentra en curso. Durante esta fase se recopilaron datos sobre los procedimientos actuales, los recursos utilizados y los problemas que se presentan con mayor frecuencia. También se observarán aspectos como la forma de registrar los productos, la actualización de las existencias, el control de los productos faltantes o vencidos y la manera en que se determinan los resultados de las ventas diarias.

Una vez recopilada la información, se procederá con su organización y análisis. Esta actividad permitirá identificar patrones comunes entre los establecimientos participantes, clasificar las necesidades de los usuarios y distinguir cuáles funciones deben considerarse prioritarias en la primera versión del sistema. Posteriormente, los requerimientos serán documentados de forma clara y serán revisados con los usuarios para confirmar que representen adecuadamente las actividades y expectativas del contexto estudiado.

Actividades pendientes hasta la entrega final

Una vez concluida la validación de requerimientos, se ejecutarán las fases correspondientes al desarrollo de la aplicación. Estas actividades forman parte del alcance del proyecto y serán presentadas en la entrega final de la materia. La planificación podrá ajustarse según los resultados del levantamiento de información, la disponibilidad de los usuarios y la complejidad de los requerimientos priorizados.

| Fase | Actividad                                                                                 | Duración estimada |
| ---- | ----------------------------------------------------------------------------------------- | ----------------- |
| 1    | Diseño del sistema: arquitectura, estructura de la base de datos e interfaces principales | 2 semanas         |
| ---  | ---                                                                                       | ---               |
| 2    | Implementación del módulo de inventario                                                   | 2 semanas         |
| ---  | ---                                                                                       | ---               |
| 3    | Implementación del módulo de ventas y punto de venta                                      | 2 semanas         |
| ---  | ---                                                                                       | ---               |
| 4    | Pruebas y validación con usuarios reales                                                  | 1 semanas y media |
| ---  | ---                                                                                       | ---               |
| 5    | Documentación final y presentación del proyecto                                           | 1 semana          |
| ---  | ---                                                                                       | ---               |

Durante la primera fase se definirá la arquitectura general de la aplicación, la organización de sus componentes y el modelo de datos necesario para registrar productos, categorías, movimientos de inventario, ventas y usuarios. También se elaborarán las interfaces principales, procurando que sean claras y sencillas para personas con distintos niveles de experiencia en el uso de herramientas informáticas.

La segunda fase estará orientada a la implementación del módulo de inventario. En ella se desarrollarán las funciones relacionadas con el registro y actualización de productos, el control de entradas y salidas, la consulta de existencias y la generación de alertas cuando el stock se encuentre por debajo del nivel establecido. Según los requerimientos validados, también se podrán incluir funciones relacionadas con la identificación de productos próximos a vencer y el seguimiento de su rotación.

La tercera fase comprenderá el desarrollo del módulo de ventas o punto de venta. Este módulo permitirá seleccionar productos, registrar transacciones, calcular los importes correspondientes y actualizar automáticamente las existencias después de cada venta. Además, se considerarán las funciones relacionadas con el control de caja, la consulta de ventas y la emisión de comprobantes, de acuerdo con las características definidas para el proyecto.

En la cuarta fase se realizan pruebas técnicas y pruebas con usuarios reales. Las pruebas técnicas estarán dirigidas a verificar el funcionamiento de las principales operaciones, la consistencia de los datos y la interacción entre los módulos de inventario y ventas. Las pruebas con usuarios permitirán comprobar si la aplicación resulta comprensible, si las funciones responden a las necesidades identificadas y si es necesario efectuar ajustes antes de la entrega final.

Finalmente, la quinta fase estará destinada a organizar la documentación del proyecto y preparar su presentación. Esta documentación incluirá la descripción del problema, los requerimientos, el diseño del sistema, las decisiones de implementación, los resultados de las pruebas, las limitaciones encontradas y las conclusiones de la investigación. La presentación final permitirá exponer tanto el proceso seguido como los resultados obtenidos mediante el desarrollo de la aplicación.

En conjunto, las actividades pendientes representan aproximadamente siete semanas de trabajo, de acuerdo con las duraciones estimadas. Estas fases se ejecutarán de manera progresiva, aunque algunas actividades podrán desarrollarse parcialmente en paralelo cuando los resultados de una etapa permitan adelantar tareas de la siguiente. La validación de requerimientos constituirá un punto de control antes de iniciar el desarrollo, ya que permitirá reducir el riesgo de implementar funciones que no respondan a las necesidades reales de los establecimientos seleccionados.

# **Propuesta de solución al planteamiento del problema**

Como propuesta de solución, se plantea el desarrollo de un sistema web de gestión de inventario y ventas (Punto de Venta - POS) ligero, intuitivo y de bajo costo, adaptado a la realidad operativa de las tiendas de barrio y minimarkets. La aplicación centralizará el registro de productos, las entradas y salidas de mercancía y las transacciones de venta en una base de datos confiable, eliminando la dependencia de cuadernos y hojas de cálculo manuales.

# **6\. Diseño Metodológico**

## **6.1. Tipo de Investigación**

La presente investigación corresponde a un tipo de investigación aplicada y tecnológica, ya que tiene como propósito fundamental resolver un problema práctico y concreto —el deficiente control de inventario y ventas en minimarkets— mediante el diseño y desarrollo de un artefacto de software funcional. Asimismo, adopta un enfoque mixto (cualitativo y cuantitativo), debido a que se recolectan datos cualitativos sobre las percepciones, experiencias y necesidades de los propietarios (mediante entrevistas y observación), y datos cuantitativos relacionados con volúmenes de ventas, frecuencias de errores de inventario y tiempos de atención.

### **6.2. Método de Investigación**

Para el desarrollo del trabajo se emplearán los siguientes métodos científicos y teóricos:

· Método Histórico - Lógico: Permitirá estudiar la evolución de las prácticas de gestión comercial en las tiendas de barrio tradicional (uso de cuadernos y registros manuales) hasta la necesidad actual de digitalización, comprendiendo las causas lógicas que generan la brecha tecnológica actual.

· Método de Análisis Documental: Se utilizará para revisar bibliografía especializada, normativas, guías de ingeniería de requisitos y antecedentes sobre sistemas POS y control de inventarios en microempresas.

· Enfoque de Sistemas: Facilitará la conceptualización de la tienda de barrio como un sistema abierto compuesto por subsistemas interrelacionados (inventario, ventas, caja y reportes), permitiendo diseñar una solución informática integrada y coherente.

· Modelación: Se empleará para representar de forma abstracta los requerimientos, los procesos de negocio y la estructura de datos del sistema web mediante diagramas y especificaciones técnicas estandarizadas.

### **6.3. Técnicas e Instrumentos de Investigación**

· Técnicas:

o Entrevista: Se aplicará a los propietarios y encargados de los minimarkets en la zona de San Martín de Porres (El Bajío) para conocer en profundidad sus rutinas de trabajo, problemáticas críticas y expectativas frente a una herramienta digital.

o Observación Directa: Se utilizará para presenciar de primera mano cómo se realizan el registro de mercancía, la atención al cliente, las ventas diarias y el arqueo de caja en el entorno real del establecimiento.

· Instrumentos:

o Guía de entrevista semiestructurada.

o Ficha de observación directa.

### **6.4. Población y Muestra**

· Población: Está constituida por el conjunto total de propietarios y encargados de tiendas de abarrotes y minimarkets ubicados en la zona de San Martín de Porres y alrededores de El Bajío en la ciudad de Santa Cruz de la Sierra.

· Muestra: Se seleccionará una muestra por muestreo intencional o por conveniencia, abarcando un grupo representativo de 3 a 5 minimarkets de la zona mencionada cuyos propietarios estén dispuestos a colaborar con el levantamiento de información y las fases de validación del software.

· Tipo de Muestreo: No probabilístico por conveniencia, fundamentado en la accesibilidad directa a los establecimientos comerciales y la disponibilidad de los comerciantes.

## **Índice tentativo y Fundamentos Teóricos**

### **Índice tentativo (Marco Teórico)**

1\. Introducción a la Gestión Comercial en el Pequeño Comercio

o 1.1. Definición y características de las tiendas de barrio y minimarkets.

o 1.2. Importancia económica y social del comercio minorista de proximidad.

2\. Sistemas de Gestión de Inventarios y Control de Stock

o 2.1. Conceptos fundamentales de inventario (Stock mínimo, punto de pedido, rotación de productos).

o 2.2. Gestión de productos perecederos y control de fechas de vencimiento.

o 2.3. Consecuencias del descontrol de inventario en la rentabilidad.

3\. Sistemas de Punto de Venta (POS) y Automatización Comercial

o 3.1. Arquitectura y componentes de un sistema POS moderno.

o 3.2. Ventajas de las aplicaciones web frente a métodos de registro manual y hojas de cálculo.

4\. Ingeniería de Requisitos y Modelado de Software

o 4.1. Elicitación, análisis, especificación y validación de requerimientos.

o 4.2. Requerimientos funcionales y no funcionales en sistemas orientados a usuarios no técnicos

# **1.- Acta de reunión inicial**

Sistema de gestión integral para una tienda de minimarkets

## **1.1 - Propósito del documento**

El presente documento especifica el diseño, con la finalidad de desarrollar y gestionar el inventario de una tienda de víveres, insumos médicos entre otros.

Para la lo cual el proyecto cumplirá con los siguientes puntos:

· Flujos propuestos en To -Be (Flujos de la Organización)

· Requerimiento del Usuario

· Requerimiento Funcionales y no Funcionales (Versión 1)

· Caso de uso (Interacción con el software)

· Diseño de Flujo que propongo para la solución (Diagrama de Flujo ) Automatizar

· Diagrama de Tecnología

· Dimensionar y diseño de la base de datos

· Diseños de interfaces ( MookUp)

· Pruebas de aceptación

# **2.- Contexto de REUNION CON LOS CLIENTES**

## **2.1 DATOS DE LA REUNIÓN**

| **CAMPO**                             | **DESCRIPCIÓN**                                       |
| ------------------------------------- | ----------------------------------------------------- |
| Nombre de la reunión                  | Reunión de levantamiento de datos                     |
| ---                                   | ---                                                   |
| Organización                          | Los Hermanos                                          |
| ---                                   | ---                                                   |
| Fecha                                 | 12/10/2026                                            |
| ---                                   | ---                                                   |
| Modalidad                             | Presencial / Virtual                                  |
| ---                                   | ---                                                   |
| Objetivo                              | Identificar y validar las necesidades de los usuarios |
| ---                                   | ---                                                   |
| Responsable de levantamiento de datos | Analista de requerimiento                             |
| ---                                   | ---                                                   |
| Resultado esperado                    | Listar los requerimientos del usuario de la reunión   |
| ---                                   | ---                                                   |

## **2.2 Participantes**

| **Código** | **Participantes**    | **Responsabilidad en el negocio**                                              |
| ---------- | -------------------- | ------------------------------------------------------------------------------ |
| **C-01**   | Dueño                | Administra y atiende el negocio                                                |
| ---        | ---                  | ---                                                                            |
| **C-02**   | Cajero               | Vende producto, reabastece los estantes, emite facturas etc                    |
| ---        | ---                  | ---                                                                            |
| **C-03**   | Administrador        | Se encarga de gestionar los diferentes proceso                                 |
| ---        | ---                  | ---                                                                            |
| **C-04**   | Contador             | Consultar la información de ventas, compras y todos los movimientos            |
| ---        | ---                  | ---                                                                            |
| **C-05**   | Encargado de almacén | Compra los productos que falten en la tienda y mantiene el orden en el almacén |
| ---        | ---                  | ---                                                                            |
| **C-06**   | Cliente              | Adquiere producto , paga y se retira                                           |
| ---        | ---                  | ---                                                                            |

## **2.3 Método empleado**

Durante la reunión se utilizaron las siguientes técnicas:

· Entrevistas semiestructuradas

· Preguntas abiertas y cerradas

· Revisión de procesos actuales, y documentos

· Identificación de problemas y necesidades

· Priorización de requerimientos mediante la metodología **MoSCoW**.

· Validación verbal de los requerimientos

· Confirmación de los requerimientos mediante un acta de reunión.

## **2.4 Fuentes de Derivación**

| **Código** | **Fuente**  | **Descripción**                                                 |
| ---------- | ----------- | --------------------------------------------------------------- |
| **ENT**    | Entrevista  | Necesidades del cliente tomadas en entrevistas                  |
| ---        | ---         | ---                                                             |
| **OBS**    | OBSERVACIÓN | Problemas identificados mediante la observación de los procesos |
| ---        | ---         | ---                                                             |
| **DOC**    | Documento   | Información obtenida, documentos, facturas, (sistema)           |
| ---        | ---         | ---                                                             |
| **CLI**    | CLIENTE     | Entrevista verbal con el cliente                                |
| ---        | ---         | ---                                                             |
| **PRO**    | Propuesta   | Necesidades que el Profesional o sea ustedes encontraron        |
| ---        | ---         | ---                                                             |
| **VAL**    | VAL         | Documentos Confirmados y firmados del cliente                   |
| ---        | ---         | ---                                                             |

# **3.- Actores y Necesidades en General**

| **Actor**            | **Función principal**                                                                              | **Necesidades generales que identifica**                                                                                | **Interfaz principal**                   |
| -------------------- | -------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------- | ---------------------------------------- |
| Propietario          | Supervisar el Negocio y tomar decisiones                                                           | Necesidades de la información consolidada sobre compras, ventas, inventario, ganancias                                  | Panel de administración o Dashboard, APP |
| ---                  | ---                                                                                                | ---                                                                                                                     | ---                                      |
| Administrador        | Gestionar la información general de la tienda                                                      | Centralizar productos, precios, usuarios y configuración                                                                | Plataforma web                           |
| ---                  | ---                                                                                                | ---                                                                                                                     | ---                                      |
| Encargado de Almacén | Comprar mercaderia y gestionar proveedores además de recibir productos y entregar a las sucursales | Necesita controlar Stock de los productos en tiempo real además de los movimientos de productos y fechas de vencimiento | Plataforma Web                           |
| ---                  | ---                                                                                                | ---                                                                                                                     | ---                                      |
| Cajero               | Registro de ventas y pagos, registro de su caja                                                    | Necesita realizar una venta rápida y sencilla                                                                           | Punto Venta/Caja                         |
| ---                  | ---                                                                                                | ---                                                                                                                     | ---                                      |
| Contador             | Revisar la Información con respecto al área económica de la tienda                                 | Necesita realizar reportes fiables de ventas, compras, ganancias , todo ciclo contable                                  | Módulo de Reportes                       |
| ---                  | ---                                                                                                | ---                                                                                                                     | ---                                      |
| Cliente              | Comprar Producto                                                                                   | Recibir la información de la compra con el total                                                                        | Comprobante de ventas                    |
| ---                  | ---                                                                                                | ---                                                                                                                     | ---                                      |

# **4\. Codificación**

| **Prefijo** | **Actor**                    | **Cantidad** |
| ----------- | ---------------------------- | ------------ |
| **RU-PROP** | GERENTE PROPIETARIO          | 14           |
| ---         | ---                          | ---          |
| **RU-CAJ**  | CAJERO                       | 13           |
| ---         | ---                          | ---          |
| **RU-ADM**  | ADMINISTRADOR                | 13           |
| ---         | ---                          | ---          |
| **RU-ALM**  | ENC DE ALMACEN               | 12           |
| ---         | ---                          | ---          |
| **RU-CONT** | CONTADOR                     | 7            |
| ---         | ---                          | ---          |
| **RU-SIS**  | REQUERIMIENTOS TRANSVERSALES | 10           |
| ---         | ---                          | ---          |

Priorización de requerimientos mediante la metodología **MoSCoW**.

| **PRIORIDAD**    | **SIGNIFICADO**   | **CRITERIO DE ASIGNACIÓN**                                          |
| ---------------- | ----------------- | ------------------------------------------------------------------- |
| **Debe**         | Imprescindible    | Sin este requerimiento el sistema no resuelve el problema principal |
| ---              | ---               | ---                                                                 |
| **Debería**      | Importante        | Aporta un valor Significativo, aunque el negocio podría operar      |
| ---              | ---               | ---                                                                 |
| **Podría**       | Deseable          | Mejora la solución, pero puedo implementar posteriormente           |
| ---              | ---               | ---                                                                 |
| **No por ahora** | Fuera del alcance | Es una necesidad Válida, pero en esta versión no la contemplo       |
| ---              | ---               | ---                                                                 |

# **5\. Requerimientos de usuario del gerente o propietario**

Durante la reunión, el dueño expresó que no cuenta con información precisa para conocer el estado en tiempo real del negocio. Indicó que depende de registros manuales, consultas al personal y revisiones de documentos para tomar decisiones.

**Tabla 1. Requerimientos del gerente o propietario**

| **ID**         | **Necesidad expresada por el cliente**                                                | **Fuente** | **Prioridad** | **Criterio de satisfacción**                                                        |
| -------------- | ------------------------------------------------------------------------------------- | ---------- | ------------- | ----------------------------------------------------------------------------------- |
| **RU-PROP-01** | Consultar las ventas realizadas durante un período determinado.                       | ENT, CLI   | Debe          | Permite consultar las ventas por día, semana, mes o rango de fechas.                |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-02** | Conocer cuáles son los productos más vendidos y cuáles menos vendidos.                | ENT, CLI   | Debería       | El sistema muestra un listado ordenado de productos según la cantidad vendida.      |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-03** | Alertar productos con existencias por debajo del mínimo establecido.                  | ENT, CLI   | Debe          | El sistema presenta una alerta o listado de productos con stock bajo.               |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-04** | Identificar productos próximos a vencer.                                              | ENT, OBS   | Debe          | El sistema permite identificar productos próximos a su fecha de vencimiento.        |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-05** | Comparar las ventas con las compras realizadas.                                       | ENT, CLI   | Debería       | El sistema permite consultar ventas y compras en un mismo período.                  |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-06** | el cierre de caja y los reportes separan efectivo, QR y otros medios                  | ENT, OBS   | Debe          | El sistema muestra el monto esperado, el monto declarado y la diferencia.           |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-07** | Ver historial de compras en un determinado periodo                                    | ENT        | Debería       | Consultar qué compras se hicieron en un periodo de tiempo que el dueño elija        |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-08** | Saber qué usuario realizó una operación determinada.                                  | ENT, CLI   | Debe          | Cada operación importante muestra el usuario, fecha y hora de ejecución.            |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-09** | Saber la hora de entrada y salida de cada empleado                                    | ENT        | Debería       | El dueño puede realizar la hora de entrada y salida de cada miembro del personal    |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-10** | Saber cuánto se le debe pagar a cada empleado                                         | ENT        | Debe          | El dueño puede saber cuánto se le debe o pagar a cada miembro del personal          |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-11** | Evitar que cualquier empleado modifique los precios o elimine información importante. | ENT, CLI   | Debe          | Las funciones sensibles sólo están disponibles para usuarios autorizados.           |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-12** | Generar reportes para apoyar las decisiones del negocio.                              | ENT, CLI   | Debe          | Genera reportes consultables y exportables.                                         |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-13** | Consultar información histórica de ventas e inventario.                               | ENT, PRO   | Debería       | Conserva información de períodos anteriores sin eliminarla automáticamente.         |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |
| **RU-PROP-14** | Consultar el estado del negocio desde fuera de la tienda.                             | ENT, PRO   | Debe          | Accede por la web con doble verificación y ve ventas, stock y alertas actualizadas. |
| ---            | ---                                                                                   | ---        | ---           | ---                                                                                 |

# **6\. Requerimientos de usuario del administrador**

El administrador indicó que registra los productos en cuadernos, hojas de cálculo y papeles sueltos, y que los cambios de precio no siempre se comunican igual a todo el personal.

| **ID**        | **Necesidad expresada por el cliente**                                        | **Fuente** | **Prioridad** | **Criterio de satisfacción**                                                             |
| ------------- | ----------------------------------------------------------------------------- | ---------- | ------------- | ---------------------------------------------------------------------------------------- |
| **RU-ADM-01** | Registrar productos nuevos con su información básica.                         | ENT, OBS   | Debe          | El producto se registra con código, nombre, categoría, marca, unidad y precios.          |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-02** | Que cada producto tenga un código único.                                      | ENT, CLI   | Debe          | El sistema no permite registrar dos productos con el mismo código.                       |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-03** | Asociar código de barras a los productos.                                     | ENT, CLI   | Debería       | El producto puede asociarse a un código de barras para agilizar la venta.                |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-04** | Necesito organizar los productos por categorías, marcas y unidades de medida. | ENT, OBS   | Debe          | Cada producto se asocia a una categoría y a una unidad registradas.                      |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-05** | Actualizar el precio de compra y el de venta de un producto.                  | ENT, OBS   | Debe          | Los precios se modifican y queda registrado quién hizo el cambio.                        |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-06** | Consultar el historial de cambios de precio.                                  | ENT, CLI   | Debería       | El sistema muestra precio anterior, precio nuevo, fecha y responsable.                   |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-07** | Desactivar los productos que ya no se venden.                                 | ENT        | Debe          | El producto deja de aparecer en nuevas ventas, pero conserva su historial.               |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-08** | Buscar productos rápidamente por código, nombre o categoría.                  | ENT, OBS   | Debe          | La búsqueda devuelve resultados con cualquiera de esos criterios.                        |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-09** | Registrar a los empleados y asignarles un rol.                                | ENT, CLI   | Debe          | Cada usuario tiene permisos según su función dentro de la tienda.                        |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-10** | Desactivar a los empleados que ya no trabajan en la tienda.                   | ENT, CLI   | Debe          | El usuario desactivado no puede iniciar sesión, pero sus operaciones quedan registradas. |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-11** | Definir el stock mínimo de cada producto.                                     | ENT, OBS   | Debe          | Cada producto puede tener su propio nivel mínimo de existencia.                          |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-12** | Necesito configurar promociones y descuentos autorizados.                     | ENT, CLI   | Podría        | Se registran descuentos con condiciones y fechas de vigencia.                            |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |
| **RU-ADM-13** | configurar la cuenta o el banco que recibe los cobros QR.                     | ENT, CLI   | Debe          | Cada cobro se transfiere a una cuenta bancaria principal                                 |
| ---           | ---                                                                           | ---        | ---           | ---                                                                                      |

# **7\. Requerimientos del Contador**

| **ID**                      | **Necesidad expresada por el cliente**                 | **Fuente** | **Prioridad** | **Criterio de satisfacción**                                                                                                                    |
| --------------------------- | ------------------------------------------------------ | ---------- | ------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| **RU-CONT**<br><br>**E-01** | Acceso a registros contables claros y actualizados.    | ENT        | Debe          | El contador recibe reportes diarios/semanales sin errores in faltantes.                                                                         |
| ---                         | ---                                                    | ---        | ---           | ---                                                                                                                                             |
| **RU-CONT**<br><br>**E-02** | Cumplimiento de normas fiscales y legales              | DOC        | Debe          | Declaraciones y reportes entregados en tiempo y forma.                                                                                          |
| ---                         | ---                                                    | ---        | ---           | ---                                                                                                                                             |
| **RU-CONT**<br><br>**E-03** | Software de gestión contable                           | PRO        | Debería       | Uso de sistema que automatice cálculos y genere reportes.                                                                                       |
| ---                         | ---                                                    | ---        | ---           | ---                                                                                                                                             |
| **RU-CONT**<br><br>**E-04** | Reportes periódicos de ventas e inventario             | OBS        | Debería       | Informes mensuales entregados puntualmente                                                                                                      |
| ---                         | ---                                                    | ---        | ---           | ---                                                                                                                                             |
| **RU-CONT**<br><br>**E-05** | Integración con facturación electrónica                | CLI        | Podría        | Sistema conectado a facturación oficial.                                                                                                        |
| ---                         | ---                                                    | ---        | ---           | ---                                                                                                                                             |
| **RU-CONT**<br><br>**E-06** | Participación en atención al cliente                   | VAL        | No por ahora  | No se requiere que atienda clientes directamente.                                                                                               |
| ---                         | ---                                                    | ---        | ---           | ---                                                                                                                                             |
| **RU-CONTE-07**             | Conciliar los cobros por QR con el extracto del banco. | DOC        | Debería       | El sistema lista los cobros QR de un período con fecha, monto y venta asociada, para compararlos con el extracto, y marca los que no coinciden. |
| ---                         | ---                                                    | ---        | ---           | ---                                                                                                                                             |

# **8\. Requerimientos de usuario del Cajero.**

El cajero indicó que el proceso de venta debe ser rápido, especialmente en horas de mayor afluencia. También señaló que necesita conocer claramente el total, el cambio y el estado de la caja.

| **ID**        | **Necesidad expresada por el cliente**                              | **Fuente** | **Prioridad** | **Criterio de satisfacción**                                                                       |
| ------------- | ------------------------------------------------------------------- | ---------- | ------------- | -------------------------------------------------------------------------------------------------- |
| **RU-CAJ-01** | Iniciar mi turno del cajero registrando el monto inicial en caja.   | ENT, OBS   | Debe          | El cajero puede abrir su caja indicando el monto inicial disponible.                               |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-02** | Registrar una venta buscando o escaneando los productos.            | ENT, OBS   | Debe          | Los productos pueden agregarse por código, nombre o código de barras.                              |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-03** | Ver el precio y la cantidad disponible antes de confirmar la venta. | ENT, CLI   | Debe          | El sistema muestra el precio y verifica la disponibilidad del producto.                            |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-04** | Modificar la cantidad de un producto antes de finalizar la venta.   | ENT        | Debe          | El cajero puede aumentar, disminuir o eliminar productos del detalle.                              |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-05** | Conocer automáticamente el subtotal y el total a pagar.             | ENT, OBS   | Debe          | El sistema calcula los importes sin que el cajero tenga que realizar operaciones manuales.         |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-06** | Registrar diferentes formas de pago.                                | ENT, CLI   | Debe          | La venta puede registrarse mediante efectivo, tarjeta, QR, transferencia u otro medio autorizado.  |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-07** | Cobrar con QR y saber si el pago se acreditó."                      | ENT, CLI   | Debe          | El sistema genera el QR con el monto de la venta y muestra su estado: pendiente, pagado o vencido. |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-08** | Conocer el cambio que debo entregar al cliente.                     | ENT, OBS   | Debe          | El sistema calcula el cambio a partir del total y del importe recibido.                            |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-09** | Aplicar descuentos sólo cuando tenga autorización.                  | ENT, CLI   | Debe          | Los descuentos restringidos requieren permisos o autorización correspondiente.                     |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-10** | Emitir o imprimir un comprobante de venta.                          | ENT, CLI   | Debe          | Al confirmar la venta se genera un comprobante con el detalle de productos y total.                |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-11** | Cancelar una venta antes de confirmar si el cliente desiste.        | ENT        | Debe          | Una venta pendiente puede cancelarse sin afectar el inventario.                                    |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-12** | Registrar devoluciones de acuerdo con la autorización definida.     | ENT, CLI   | Debería       | El cajero puede iniciar una devolución, pero las operaciones restringidas requieren autorización.  |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |
| **RU-CAJ-13** | Cerrar mi caja al terminar el turno.                                | ENT, OBS   | Debe          | El cierre registra el efectivo declarado, ventas, otros pagos y diferencias.                       |
| ---           | ---                                                                 | ---        | ---           | ---                                                                                                |

# **9\. Requerimientos de usuario de encargado de almacén**

requiere un control sobre el ingreso, salida y rotación de los productos. Es crucial mitigar las pérdidas por vencimiento, agilizar la recepción de mercadería de los proveedores y mantener una comunicación directa con las necesidades de stock de la tienda.

**Tabla 6. Requerimientos del personal encargado de almacén**

| **ID**        | **Necesidad expresadas por el cliente**                                                               | **Fuente** | **Prioridad** | **Criterio de satisfacción**                                                                                  |
| ------------- | ----------------------------------------------------------------------------------------------------- | ---------- | ------------- | ------------------------------------------------------------------------------------------------------------- |
| **RU-ALM-01** | Registrar el ingreso de mercadería comprada asociándose a su proveedor respectivo.                    | ENT, RN-17 | Debe          | El sistema obliga a seleccionar o registrar un proveedor antes de guardar la entrada de productos.            |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-02** | Verificar la mercadería recibida con la nota de pedido o orden de compra registrada.                  | ENT, RN-16 | Debe          | El sistema permite validar ítem por ítem lo recibido contra lo solicitado.                                    |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-03** | Registrar la fecha de vencimiento de los productos al momento de su ingreso.                          | OBS, RN-06 | Debe          | El sistema exige ingresar la fecha de caducidad de los productos que apliquen según su categoría.             |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-04** | Controlar y visualizar el stock de productos en el almacén en tiempo real.                            | CLI, PRO   | Debe          | La plataforma web muestra las existencias exactas y actualizadas de forma inmediata.                          |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-05** | Registrar la salida de productos desde el almacén hacia los estantes de la tienda.                    | ENT, CLI   | Debe          | El sistema descuenta las unidades del almacén central y las transfiere al inventario disponible de la tienda. |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-06** | Necesito que cada movimiento de inventario guarde el rastro de quién lo hizo, la fecha y la cantidad. | OBS, RN-18 | Debe          | El sistema genera un registro de auditoría automático no modificable por cada movimiento.                     |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-07** | Necesito visualizar alertas visuales cuando un producto esté próximo a vencer.                        | ENT, OBS   | Debería       | El módulo de almacén resalta en color preventivo los lotes con fechas críticas.                               |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-08** | Recibir notificaciones cuando un producto llegue a su nivel de stock mínimo.                          | ENT, RN-15 | Debería       | El sistema genera un aviso automático en el panel indicando qué productos requieren reabastecimiento.         |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-09** | Necesito gestionar un catálogo de proveedores con sus datos de contacto y productos que suministran.  | ENT, PRO   | Deberían      | Se dispone de un módulo para crear, editar y consultar la información de los proveedores.                     |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-10** | Generar un reporte de productos dañados/vencidos indicando el motivo de la baja.                      | PRO, RN-01 | Podría        | El sistema genera un formato imprimible con el código único del artículo para su etiquetado.                  |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-11** | Imprimir etiquetas de códigos de barras para los productos que no lo traigan de fábrica.              | PRO, RN-01 | Podría        | El sistema genera un formato imprimible con el código único del artículo para su etiquetado.                  |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |
| **RU-ALM-12** | Sugerir automáticamente órdenes de compra basadas en el historial de productos con stock bajo.        | PRO        | Podría        | El sistema genera un borrador de pedido con las cantidades recomendadas para reabastecer el almacén.          |
| ---           | ---                                                                                                   | ---        | ---           | ---                                                                                                           |

# **10\. Requerimientos de usuario transversales**

Necesidades comunes a todos los usuarios y condiciones generales de aceptación del sistema.

| **ID**        | **Necesidad expresada por el cliente**                                             | **Fuente** | **Prioridad** | **Criterio de satisfacción**                                                                                                                                                                                                                     |
| ------------- | ---------------------------------------------------------------------------------- | ---------- | ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **RU-SIS-01** | Todo usuario debe iniciar sesión con su cuenta, incluido el propietario.           | ENT, CLI   | Debe          | Sin sesión iniciada no se accede a ninguna función del sistema.                                                                                                                                                                                  |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-02** | Cada rol debe ver y usar solo las funciones que le corresponden.                   | ENT, CLI   | Debe          | Los permisos se asignan por rol; por ejemplo, el cajero no modifica precios.                                                                                                                                                                     |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-03** | Las operaciones importantes deben quedar registradas.                              | ENT, CLI   | Debe          | Se conserva usuario, fecha, hora y tipo de operación.                                                                                                                                                                                            |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-04** | La información debe respaldarse fuera de la tienda.                                | ENT, CLI   | Debe          | Existen respaldos y un procedimiento de recuperación.                                                                                                                                                                                            |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-05** | La caja debe poder seguir vendiendo si se cae internet.                            | ENT, PRO   | Debe          | La caja opera en modo local y sincroniza las ventas al recuperar la conexión.                                                                                                                                                                    |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-06** | Registrar una venta debe ser rápido incluso con la tienda llena.                   | ENT, OBS   | Deberia       | Agregar un producto y confirmar la venta responde en pocos segundos..                                                                                                                                                                            |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-07** | El sistema debe usarse por la web desde la tienda o desde fuera.                   | ENT, PRO   | Debe          | Se accede por navegador con conexión segura (HTTPS), también desde un celular.                                                                                                                                                                   |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-08** | El acceso desde fuera de la tienda debe tener una verificación adicional.          | PRO        | Debe          | El propietario y el administrador confirman su identidad con doble verificación al entrar desde fuera (RN-19).                                                                                                                                   |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-09** | El sistema debe registrar desde dónde se accede.                                   | PRO        | Debería       | Cada acceso guarda el dispositivo y la dirección, y el cajero solo opera desde la tienda (RN-19, RN-20).                                                                                                                                         |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |
| **RU-SIS-10** | El sistema debe conectarse con el banco o la pasarela de pagos para cobrar con QR. | ENT,CLI    | Debe          | El sistema genera el QR a través del banco o la pasarela y recibe el estado del pago, sin guardar contraseñas, claves ni datos bancarios del cliente. Las credenciales de conexión se guardan cifradas y solo el administrador puede cambiarlas. |
| ---           | ---                                                                                | ---        | ---           | ---                                                                                                                                                                                                                                              |

# **11\. Necesidades excluidas de la primera versión**

Durante la reunión se identificaron algunas necesidades que podrían ser útiles, pero que no forman parte del alcance inicial.

| **ID**    | **Necesidad**                                                      | **Motivo de exclusión**                                            |
| --------- | ------------------------------------------------------------------ | ------------------------------------------------------------------ |
| RU-FUT-01 | Permitir pedidos en línea desde una aplicación móvil para clientes | Se requiere analizar previamente el modelo de comercio electrónico |
| ---       | ---                                                                | ---                                                                |
| RU-FUT-02 | Integrar el sistema con plataformas bancarias                      | Depende de acuerdos y servicios externos                           |
| ---       | ---                                                                | ---                                                                |
| RU-FUT-03 | Implementar un programa avanzado de puntos y fidelización          | Puede desarrollarse en una segunda etapa                           |
| ---       | ---                                                                | ---                                                                |
| RU-FUT-04 | Incorporar inteligencia artificial para predecir ventas            | Requiere datos históricos suficientes                              |
| ---       | ---                                                                | ---                                                                |
| RU-FUT-05 | Integrar múltiples sucursales                                      | La primera versión se concentrará en una tienda                    |
| ---       | ---                                                                | ---                                                                |

# **12\. Reglas de negocio identificadas**

Se propusieron las siguientes normas para el correcto manejo de el negocio

| **Código** | **Regla de negocio**                                                                                                  |
| ---------- | --------------------------------------------------------------------------------------------------------------------- |
| **RN-01**  | Todo producto que ingrese a la tienda debe contar con un código único o de barras                                     |
| ---        | ---                                                                                                                   |
| **RN-02**  | El sistema no permitirá registrar la venta de un artículo que no esté dado de alta en la base de datos.               |
| ---        | ---                                                                                                                   |
| **RN-03**  | No se puede vender una cantidad superior a las existencias físicas disponibles en el local                            |
| ---        | ---                                                                                                                   |
| **RN-04**  | Al confirmar una venta, el inventario se actualizará restando los artículos vendidos.                                 |
| ---        | ---                                                                                                                   |
| **RN-05**  | El sistema debe permitir definir un nivel mínimo de stock por producto para alertar cuándo es momento de reabastecer. |
| ---        | ---                                                                                                                   |
| **RN-06**  | Los productos perecederos deben registrar su fecha de vencimiento.                                                    |
| ---        | ---                                                                                                                   |
| **RN-07**  | Sólo los usuarios autorizados pueden modificar los precios.                                                           |
| ---        | ---                                                                                                                   |
| **RN-08**  | Toda devolución o cambio de mercadería debe estar vinculado obligatoriamente a un ticket o boleta de venta real.      |
| ---        | ---                                                                                                                   |
| **RN-09**  | Las anulaciones deben indicar un motivo.                                                                              |
| ---        | ---                                                                                                                   |
| **RN-10**  | Toda entrada de mercadería comprada debe quedar asociada al proveedor que la suministró.                              |
| ---        | ---                                                                                                                   |
| **RN-11**  | Los movimientos de inventario deben conservar la fecha, el usuario que lo hizo y la cantidad.                         |
| ---        | ---                                                                                                                   |
| **RN-12**  | Queda estrictamente prohibido que el personal de caja otorgue fiados o créditos a los clientes                        |
| ---        | ---                                                                                                                   |
| **RN-13**  | Los historiales de transacciones y ventas no se eliminarán de forma definitiva de la base de datos                    |
| ---        | ---                                                                                                                   |
| **RN-14**  | Un usuario cuya cuenta haya sido deshabilitada no podrá ingresar al sistema bajo ninguna circunstancia                |
| ---        | ---                                                                                                                   |
| **RN-15**  | Cada producto debe contar con una alerta configurable de stock mínimo                                                 |
| ---        | ---                                                                                                                   |
| **RN-16**  | La mercadería recibida de los proveedores debe cotejar contra la nota de pedido u orden de compra registrada.         |
| ---        | ---                                                                                                                   |
| **RN-17**  | Toda entrada de productos por compra debe registrar obligatoriamente al proveedor correspondiente.                    |
| ---        | ---                                                                                                                   |
| **RN-18**  | Los movimientos de inventario deben conservar fecha, usuario y cantidad.                                              |
| ---        | ---                                                                                                                   |
| **RN-19**  | Todo reporte o informe emitido indicará el rango de fechas evaluado y el momento exacto en que fue generado           |
| ---        | ---                                                                                                                   |
| **RN-20**  | Una venta con QR solo se confirma cuando el pago está acreditado.                                                     |
| ---        | ---                                                                                                                   |
| **RN-21**  | Cada QR tiene un tiempo de vigencia y vence si no se paga.                                                            |
| ---        | ---                                                                                                                   |
| **RN-22**  | Si el monto pagado no coincide con el total, la venta no se confirma y queda para revisión.                           |
| ---        | ---                                                                                                                   |
| **RN-23**  | Una devolución de una venta pagada con QR se devuelve por el mismo medio y requiere autorización.                     |
| ---        | ---                                                                                                                   |

# **13 Distribución por prioridad**

El universo total de los requerimientos de usuario se ha clasificado bajo la metodología MoSCoW para definir el alcance de la primera iteración del software.

De los **69 requerimientos identificados**, **47 son «Debe»**, lo que significa que representan el núcleo no negociable del negocio: el control estricto de existencias, la alerta de vencimientos de productos perecederos, la rapidez en el registro de ventas en caja y el procesamiento de reportes económicos básicos para auditoría.

| **Prioridad** | **Cantidad** |
| ------------- | ------------ |
| Debe          | 47           |
| ---           | ---          |
| Debería       | 16           |
| ---           | ---          |
| Podría        | 5            |
| ---           | ---          |
| No por ahora  | 1            |
| ---           | ---          |
| **Total**     | **69**       |
| ---           | ---          |

# **15\. Acta de validación con los clientes**

## **15.1 Acuerdos alcanzados**

1. El sistema operará sobre una base de datos centralizada que unifica la gestión de productos, proveedores, compras, inventario y transacciones de venta.
2. Quedan estrictamente prohibidas las cuentas compartidas; cada trabajador ingresará al sistema mediante credenciales de acceso individuales y únicas.
3. El acceso a los módulos y las funciones se restringirá mediante un control basado en roles alineado al puesto del empleado.
4. El stock de inventario se actualizará en tiempo real de forma automatizada mediante los módulos de compras, ventas, devoluciones y bajas por daño/vencimiento.
5. El módulo de caja dispondrá de una interfaz ágil e intuitiva orientada a optimizar el tiempo de atención al cliente en el punto de venta.
6. El sistema aplicará validaciones lógicas basadas en las existencias físicas del local, impidiendo la venta de cualquier artículo que supere el stock disponible.
7. Los productos perecederos contarán con un control estricto de lotes para disparar alertas visuales preventivas antes de su fecha de caducidad.
8. El proceso de cierre de caja calculará automáticamente el balance financiero, exponiendo de forma explícita las diferencias entre el efectivo esperado y el monto declarado.
9. Las operaciones críticas del negocio alimentarán una bitácora no modificable para conservar la trazabilidad de los responsables, fechas y horas.
10. El módulo de reportes permitirá la extracción consolidada de información por períodos, incluyendo estadísticas clave como el listado de productos más vendidos.
11. Todos los requerimientos clasificados con la prioridad «Debe» conformarán el alcance obligatorio de la primera versión del sistema.
12. Los requerimientos catalogados como «Debería» y «Podría» quedarán sujetos a evaluación según el cronograma de tiempo y el presupuesto remanente.

## **15.2 Observaciones de los clientes**

| **Código** | **Observación**                                                                                               | **Tratamiento**           |
| ---------- | ------------------------------------------------------------------------------------------------------------- | ------------------------- |
| OBS-CLI-01 | El propietario solicita un reporte estadístico para identificar los artículos con mayor demanda.              | Incorporado en RU-PROP-02 |
| ---        | ---                                                                                                           | ---                       |
| OBS-CLI-02 | El encargado de almacén exige mitigar pérdidas mediante el control estricto de lotes y vencimientos.          | Incorporado en RU-ALM-03  |
| ---        | ---                                                                                                           | ---                       |
| OBS-CLI-03 | El cajero solicita que el sistema automatizar el cálculo del cambio en efectivo para evitar errores manuales. | Incorporado en RU-CAJ-07  |
| ---        | ---                                                                                                           | ---                       |
| OBS-CLI-04 | El administrador requiere mantener un registro histórico de las variaciones de costos y precios de venta.     | Incorporado en RU-ADM-06  |
| ---        | ---                                                                                                           | ---                       |
| OBS-CLI-05 | El encargado de almacén solicita poder verificar la mercadería física recibida contra los pedidos originales. | Incorporado en RU-ALM-02  |
| ---        | ---                                                                                                           | ---                       |
| OBS-CLI-06 | El propietario exige visibilidad inmediata sobre los faltantes o sobrantes de dinero al finalizar cada turno. | Incorporado en RU-PROP-06 |
| ---        | ---                                                                                                           | ---                       |
| OBS-CLI-07 | El propietario solicita medir el impacto financiero real provocado por los productos dañados o caducados.     | Incorporado en RU-ALM-10  |
| ---        | ---                                                                                                           | ---                       |

### **15.3 Criterio de aprobación**

Un requerimiento se considera aprobado cuando:

• El cliente confirma que la necesidad está bien expresada.

• El actor asociado es el correcto.

• El cliente acepta la prioridad.

• El criterio de satisfacción es comprensible.

• No contradice a otro requerimiento.

• Puede convertirse después en una funcionalidad verificable.

## **16\. Firmas de conformidad**

| **Participante**               | **Cargo**                  | **Firma** | **Fecha**    |
| ------------------------------ | -------------------------- | --------- | ------------ |
| Hinojosa Rodriguez Gian Franco | Dueño/ Gerente             |           | _12/10_/2026 |
| ---                            | ---                        | ---       | ---          |
| Cordero Mamani Javier          | Encargado de almacén       |           | _12/10_/2026 |
| ---                            | ---                        | ---       | ---          |
| Hinojosa Rodriguez Gian Franco | Cajero                     |           | _12/10_/2026 |
| ---                            | ---                        | ---       | ---          |
| Felix Cristian Hidalgo Quispe  | Contador                   |           | _12/10_/2026 |
| ---                            | ---                        | ---       | ---          |
| Choque Flores Fabio Andres     | Analista de requerimientos |           | _12/10_/2026 |
| ---                            | ---                        | ---       | ---          |

**Casos de Uso**

# **Sistema de inventario y ventas para minimarket**

**1\. Propósito del documento**

El presente documento especifica los casos de uso del sistema de gestión integral para una tienda de supermercado. Cada caso de uso representa una interacción entre un actor y el sistema para alcanzar un objetivo concreto del negocio.

Los casos de uso se derivan de los requerimientos de usuario elaborados durante la reunión con los clientes. Por ello, cada caso de uso se relaciona con:

**2\. Actores del sistema**

| **Código** | **Caso de uso**                                       | **Módulo**           | **Actor principal**               | **Prioridad** |
| ---------- | ----------------------------------------------------- | -------------------- | --------------------------------- | ------------- |
| **UC-01**  | Iniciar sesión                                        | Identidad y acceso   | Usuarios internos                 | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-02**  | Gestionar usuarios y roles                            | Identidad y acceso   | Administrador, Propietario        | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-03**  | Registrar producto                                    | Productos y precios  | Administrador                     | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-04**  | Actualizar y desactivar producto                      | Productos y precios  | Administrador                     | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-05**  | Gestionar categorías, marcas y unidades               | Productos y precios  | Administrador                     | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-06**  | Consultar historial de precios                        | Productos y precios  | Administrador                     | Debería       |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-07**  | Buscar productos                                      | Productos y precios  | Administrador, Cajero             | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-08**  | Configurar stock mínimo                               | Productos y precios  | Administrador                     | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-09**  | Configurar promociones                                | Productos y precios  | Administrador                     | Podría        |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-10**  | Registrar proveedor                                   | Compras e inventario | Encargado de almacén              | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-11**  | Registrar orden de compra                             | Compras e inventario | Encargado de almacén              | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-12**  | Recibir mercadería                                    | Compras e inventario | Encargado de almacén              | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-13**  | Consultar inventario                                  | Compras e inventario | Encargado de almacén, Propietario | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-14**  | Registrar movimiento o ajuste de inventario           | Compras e inventario | Encargado de almacén              | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-15**  | Dar de baja producto vencido o dañado                 | Compras e inventario | Encargado de almacén              | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-16**  | Consultar alertas de stock y vencimiento              | Compras e inventario | Encargado de almacén, Propietario | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-17**  | Abrir caja                                            | Ventas y caja        | Cajero                            | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-18**  | Registrar venta                                       | Ventas y caja        | Cajero                            | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-19**  | Emitir comprobante de venta                           | Ventas y caja        | Cajero                            | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-20**  | Cancelar venta pendiente                              | Ventas y caja        | Cajero                            | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-21**  | Registrar devolución                                  | Ventas y caja        | Cajero                            | Debería       |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-22**  | Cerrar caja                                           | Ventas y caja        | Cajero                            | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-23**  | Consultar reportes de ventas y productos más vendidos | Reportes             | Propietario, Contador             | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-24**  | Consultar reportes de compras                         | Reportes             | Propietario, Contador             | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-25**  | Consultar reporte de inventario, rotación y pérdidas  | Reportes             | Propietario                       | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-26**  | Consultar cierres y diferencias de caja               | Reportes             | Propietario, Contador             | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-27**  | Consultar historial de operaciones                    | Auditoría            | Propietario, Administrador        | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-28**  | Exportar reportes                                     | Reportes             | Propietario, Contador             | Debería       |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-29**  | Respaldar y restaurar información                     | Respaldo             | Administrador                     | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-30**  | Cobrar con QR",                                       | Ventas y caja        | Cajero                            | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |
| **UC-31**  | Configurar medios de pago y cuenta QR                 | Productos y precios  | Administrador.                    | Debe          |
| ---        | ---                                                   | ---                  | ---                               | ---           |

**4\. Relaciones entre casos de uso**

El primer diagrama muestra los 31 casos de uso con su actor principal. «Usuario interno» representa a los cinco roles, que inician sesión con UC-01

El diagrama muestra el módulo de ventas y caja, donde se concentran las relaciones entre casos de uso. El resto de las relaciones se detallan en la lista.

![](images/image3.jpg)

![](images/image4.png)

ventas y caja · 7 casos de uso, 3 relaciones

• UC-18 Registrar venta incluye UC-07 Buscar productos y UC-19 Emitir comprobante de venta, y descuenta el stock (RN-04).

• UC-20 Cancelar venta pendiente extiende UC-18 y ocurre solo si el cliente desiste antes de confirmar.

• UC-21 Registrar devolución consulta una venta anterior (RN-09) y repone el stock.

• UC-22 Cerrar caja calcula la diferencia entre el efectivo esperado y el declarado, y requiere una caja abierta con UC-17.

• UC-12 Recibir mercadería parte de una orden registrada en UC-11 y actualiza el inventario.

• UC-15 Dar de baja producto vencido o dañado actualiza el inventario y alimenta el reporte de UC-25.

• UC-27 Consultar historial de operaciones muestra lo que registran los demás casos de uso (RU-SIS-03).

• UC-01 Iniciar sesión es precondición de todos los casos de uso internos.

**5\. Especificación detallada: identidad y acceso**

## **UC-01: Iniciar sesión**

| **Campo**                     | **Descripción**                                                                              |
| ----------------------------- | -------------------------------------------------------------------------------------------- |
| **Actor principal**           | Usuarios internos (propietario, administrador, encargado, cajero o contador)                 |
| ---                           | ---                                                                                          |
| **Actores secundarios**       | —                                                                                            |
| ---                           | ---                                                                                          |
| **Descripción**               | Permite ingresar al sistema con una cuenta individual y acceder solo a las funciones del rol |
| ---                           | ---                                                                                          |
| **Requerimientos de usuario** | RU-SIS-01, RU-SIS-02, RU-SIS-09, RU-PRO-11                                                   |
| ---                           | ---                                                                                          |
| **Reglas de negocio**         | RN-14, RN-19, RN-20                                                                          |
| ---                           | ---                                                                                          |
| **Precondiciones**            | El usuario tiene una cuenta registrada y activa                                              |
| ---                           | ---                                                                                          |
| **Postcondiciones**           | Se inicia una sesión con los permisos del rol del usuario                                    |
| ---                           | ---                                                                                          |
| **Frecuencia**                | Alta, al inicio de cada jornada                                                              |
| ---                           | ---                                                                                          |
| **Prioridad**                 | Debe                                                                                         |
| ---                           | ---                                                                                          |

**Flujo principal**

1. El usuario ingresa al sistema.
2. El sistema muestra el formulario de inicio de sesión.
3. El usuario escribe su nombre de usuario y su contraseña.
4. El sistema verifica las credenciales y que la cuenta esté activa.
5. El sistema identifica el rol del usuario y crea la sesión.
6. El sistema muestra el menú con las funciones de ese rol.

**Flujo alternativo A: contraseña incorrecta**

1. El sistema detecta que la contraseña no coincide.
2. El sistema muestra un mensaje de error claro.
3. El usuario puede volver a intentarlo.

**Flujo de excepción E1: usuario desactivado**

1. El sistema detecta que la cuenta está desactivada.
2. El sistema rechaza el acceso e indica que debe consultar al administrador.
3. El intento queda registrado en el historial de operaciones.

**Flujo alternativo B: acceso desde fuera de la tienda**

1. El sistema detecta que el acceso viene de fuera de la tienda.
2. El sistema pide un segundo factor de verificación, como un código de un solo uso.
3. El usuario ingresa el código y el sistema continúa desde el paso 5 del flujo principal.
4. La sesión expira tras un tiempo de inactividad y el usuario debe iniciar sesión de nuevo.

**Flujo de excepción E2: cuenta bloqueada por intentos fallidos**

1. El sistema detecta varios intentos fallidos seguidos.
2. El sistema bloquea la cuenta temporalmente y registra el hecho.
3. El usuario debe esperar o pedir el desbloqueo al administrador.

**Flujo de excepción E3: acceso no permitido desde fuera de la tienda**

1. El sistema detecta que un cajero intenta entrar desde fuera de la tienda (RN-19).
2. El sistema rechaza el acceso e indica que debe usar el equipo de la tienda.
3. El intento queda registrado en el historial de operaciones.

![](images/image5.png)

## **UC-02: Gestionar usuarios y roles**

| **Campo**                     | **Descripción**                                                                              |
| ----------------------------- | -------------------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                                |
| ---                           | ---                                                                                          |
| **Actores secundarios**       | Propietario                                                                                  |
| ---                           | ---                                                                                          |
| **Descripción**               | Permite crear, modificar, activar y desactivar cuentas de empleados y asignarles un rol      |
| ---                           | ---                                                                                          |
| **Requerimientos de usuario** | RU-ADM-09, RU-ADM-10,RU-ADM-11, RU-SIS-02                                                    |
| ---                           | ---                                                                                          |
| **Reglas de negocio**         | RN-18, RN-21, RN-22                                                                          |
| ---                           | ---                                                                                          |
| **Precondiciones**            | El administrador inició sesión (UC-01)                                                       |
| ---                           | ---                                                                                          |
| **Postcondiciones**           | La cuenta queda creada, actualizada, activada o desactivada, y la operación queda registrada |
| ---                           | ---                                                                                          |
| **Frecuencia**                | Baja                                                                                         |
| ---                           | ---                                                                                          |
| **Prioridad**                 | Debe                                                                                         |
| ---                           | ---                                                                                          |

**Flujo principal**

1. El administrador elige la opción Usuarios y roles.
2. El sistema muestra la lista de usuarios.
3. El administrador elige Nuevo usuario y registra sus datos.
4. El administrador asigna un rol.
5. El sistema valida los datos obligatorios y que el usuario no exista.
6. El sistema crea la cuenta y registra la operación.
7. El sistema muestra un mensaje de confirmación.

**Flujos alternativos**

• A1: el administrador modifica los datos o el rol de un usuario existente.

• A2: el administrador desactiva una cuenta; el historial del usuario se conserva.

• A3: el administrador reactiva una cuenta desactivada.

**Flujo de excepción E1: datos incompletos o usuario repetido**

1. El sistema detecta el problema.
2. El sistema indica qué campo corregir.
3. La cuenta no se crea hasta que los datos sean válidos.

![](images/image6.png)

**6\. Especificación detallada: productos y precios**

## UC-03: Registrar producto

| **Campo**                     | **Descripción**                                                               |
| ----------------------------- | ----------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                 |
| ---                           | ---                                                                           |
| **Actores secundarios**       | —                                                                             |
| ---                           | ---                                                                           |
| **Descripción**               | Permite dar de alta un producto con su información básica y sus precios       |
| ---                           | ---                                                                           |
| **Requerimientos de usuario** | RU-ADM-01, RU-ADM-02, RU-ADM-03, RU-ADM-04                                    |
| ---                           | ---                                                                           |
| **Reglas de negocio**         | RN-01, RN-06                                                                  |
| ---                           | ---                                                                           |
| **Precondiciones**            | El administrador inició sesión; existen la categoría y la unidad del producto |
| ---                           | ---                                                                           |
| **Postcondiciones**           | El producto queda registrado, activo y disponible para compras y ventas       |
| ---                           | ---                                                                           |
| **Frecuencia**                | Media                                                                         |
| ---                           | ---                                                                           |
| **Prioridad**                 | Debe                                                                          |
| ---                           | ---                                                                           |

**Flujo principal**

1. El administrador elige Productos y luego Nuevo producto.
2. El administrador registra código, nombre, categoría, marca, unidad, precio de compra y precio de venta.
3. El sistema valida los datos obligatorios y que el código no exista (RN-01).
4. El sistema guarda el producto y registra la operación.
5. El sistema muestra un mensaje de confirmación.

**Flujos alternativos**

• A1: el administrador asocia un código de barras al producto.

• A2: el administrador marca el producto como perecedero; el sistema exigirá lote y fecha de vencimiento al recibirlo (RN-06).

**Flujos de excepción**

• E1: el código ya existe; el sistema rechaza el registro y muestra el producto que lo usa.

• E2: la categoría, marca o unidad no existe; el administrador puede crearla con UC-05.

![](images/image7.png)

## **UC-04: Actualizar y desactivar producto**

| **Campo**                     | **Descripción**                                                                            |
| ----------------------------- | ------------------------------------------------------------------------------------------ |
| **Actor principal**           | Administrador                                                                              |
| ---                           | ---                                                                                        |
| **Actores secundarios**       | —                                                                                          |
| ---                           | ---                                                                                        |
| **Descripción**               | Permite modificar los datos y precios de un producto, o desactivarlo cuando ya no se vende |
| ---                           | ---                                                                                        |
| **Requerimientos de usuario** | RU-ADM-05, RU-ADM-07                                                                       |
| ---                           | ---                                                                                        |
| **Reglas de negocio**         | RN-07, RN-12, RN-13                                                                        |
| ---                           | ---                                                                                        |
| **Precondiciones**            | El administrador inició sesión; el producto existe                                         |
| ---                           | ---                                                                                        |
| **Postcondiciones**           | El producto queda actualizado o desactivado; cada cambio de precio queda en el historial   |
| ---                           | ---                                                                                        |
| **Frecuencia**                | Media                                                                                      |
| ---                           | ---                                                                                        |
| **Prioridad**                 | Debe                                                                                       |
| ---                           | ---                                                                                        |

**Flujo principal**

1. El administrador busca el producto con UC-07.
2. El administrador elige Editar y cambia datos o precios.
3. El sistema verifica que el usuario tenga permiso para modificar precios (RN-07).
4. El sistema guarda los cambios y registra precio anterior, precio nuevo, fecha y responsable.
5. El sistema muestra un mensaje de confirmación.

**Flujos alternativos**

• A1: el administrador desactiva el producto; deja de aparecer en nuevas ventas (RN-12) y su historial se conserva (RN-13).

• A2: el administrador reactiva un producto desactivado.

**Flujo de excepción E1: sin permiso**

1. El sistema detecta que el usuario no puede modificar los precios.
2. El sistema rechaza el cambio y registra el intento.

![](images/image8.png)

## **UC-05: Gestionar categorías, marcas y unidades**

| **Campo**                     | **Descripción**                                                                                     |
| ----------------------------- | --------------------------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                                       |
| ---                           | ---                                                                                                 |
| **Actores secundarios**       | —                                                                                                   |
| ---                           | ---                                                                                                 |
| **Descripción**               | Permite crear y modificar las categorías, marcas y unidades de medida para clasificar los productos |
| ---                           | ---                                                                                                 |
| **Requerimientos de usuario** | RU-ADM-04                                                                                           |
| ---                           | ---                                                                                                 |
| **Reglas de negocio**         | RN-13                                                                                               |
| ---                           | ---                                                                                                 |
| **Precondiciones**            | El administrador inició sesión                                                                      |
| ---                           | ---                                                                                                 |
| **Postcondiciones**           | El catálogo queda actualizado y disponible al registrar productos                                   |
| ---                           | ---                                                                                                 |
| **Frecuencia**                | Baja                                                                                                |
| ---                           | ---                                                                                                 |
| **Prioridad**                 | Debe                                                                                                |
| ---                           | ---                                                                                                 |

**Flujo principal**

1. El administrador elige Catálogos y el tipo: categoría, marca o unidad.
2. El sistema muestra los elementos existentes.
3. El administrador elige Nuevo y escribe el nombre.
4. El sistema valida que no exista otro igual.
5. El sistema guarda el elemento y confirma.

**Flujos alternativos**

• A1: el administrador cambia el nombre de un elemento existente.

• A2: el administrador desactiva un elemento; los productos que ya lo usan conservan su asignación.

**Flujo de excepción E1: nombre repetido**

1. El sistema detecta el duplicado.
2. El sistema rechaza el registro y pide otro nombre.

![](images/image9.png)

## **UC-06: Consultar historial de precios**

| **Campo**                     | **Descripción**                                                       |
| ----------------------------- | --------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                         |
| ---                           | ---                                                                   |
| **Actores secundarios**       | Propietario                                                           |
| ---                           | ---                                                                   |
| **Descripción**               | Permite ver cómo cambió el precio de compra y de venta de un producto |
| ---                           | ---                                                                   |
| **Requerimientos de usuario** | RU-ADM-06                                                             |
| ---                           | ---                                                                   |
| **Reglas de negocio**         | RN-07, RN-13                                                          |
| ---                           | ---                                                                   |
| **Precondiciones**            | El usuario inició sesión; el producto existe                          |
| ---                           | ---                                                                   |
| **Postcondiciones**           | El sistema muestra el historial sin modificarlo                       |
| ---                           | ---                                                                   |
| **Frecuencia**                | Baja                                                                  |
| ---                           | ---                                                                   |
| **Prioridad**                 | Debería                                                               |
| ---                           | ---                                                                   |

**Flujo principal**

1. El usuario busca el producto con UC-07.
2. El usuario elige Historial de precios.
3. El sistema muestra cada cambio con precio anterior, precio nuevo, fecha y responsable, del más reciente al más antiguo.

**Flujo alternativo A1: filtrar por fechas**

1. El usuario indica un rango de fechas.
2. El sistema muestra sólo los cambios de ese rango.

**Flujo de excepción E1: sin cambios**

1. El sistema detecta que el producto no tiene cambios de precio.
2. El sistema muestra el precio vigente y un aviso de que no hay historial.

![](images/image10.png)

## **UC-07: Buscar productos**

| **Campo**                     | **Descripción**                                                                            |
| ----------------------------- | ------------------------------------------------------------------------------------------ |
| **Actor principal**           | Administrador, Cajero                                                                      |
| ---                           | ---                                                                                        |
| **Actores secundarios**       | —                                                                                          |
| ---                           | ---                                                                                        |
| **Descripción**               | Permite encontrar rápidamente un producto por código, nombre, código de barras o categoría |
| ---                           | ---                                                                                        |
| **Requerimientos de usuario** | RU-ADM-08, RU-CAJ-02                                                                       |
| ---                           | ---                                                                                        |
| **Reglas de negocio**         | RN-02, RN-12                                                                               |
| ---                           | ---                                                                                        |
| **Precondiciones**            | El usuario inició sesión                                                                   |
| ---                           | ---                                                                                        |
| **Postcondiciones**           | El usuario obtiene el producto buscado con su precio y stock                               |
| ---                           | ---                                                                                        |
| **Frecuencia**                | Muy alta                                                                                   |
| ---                           | ---                                                                                        |
| **Prioridad**                 | Debe                                                                                       |
| ---                           | ---                                                                                        |

**Flujo principal**

1. El usuario escribe un código, un nombre o parte de él, o escanea el código de barras.
2. El sistema busca coincidencias entre los productos activos.
3. El sistema muestra los resultados con nombre, precio y stock disponible.
4. El usuario elige el producto.

**Flujo alternativo A1: filtrar por categoría**

1. El usuario elige una categoría.
2. El sistema limita los resultados a esa categoría.

**Flujos de excepción**

• E1: no hay coincidencias; el sistema muestra un aviso y permite buscar de nuevo.

• E2: el producto está desactivado; no aparece en la búsqueda de ventas (RN-12). El administrador sí puede verlo al buscar en Productos.

![](images/image11.png)

## **UC-08: Configurar stock mínimo**

| **Campo**                     | **Descripción**                                                                     |
| ----------------------------- | ----------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                       |
| ---                           | ---                                                                                 |
| **Actores secundarios**       | Encargado de almacén                                                                |
| ---                           | ---                                                                                 |
| **Descripción**               | Permite definir el stock mínimo de cada producto y el plazo de aviso de vencimiento |
| ---                           | ---                                                                                 |
| **Requerimientos de usuario** | RU-ADM-11, RU-PRO-05, RU-PRO-06                                                     |
| ---                           | ---                                                                                 |
| **Reglas de negocio**         | RN-15                                                                               |
| ---                           | ---                                                                                 |
| **Precondiciones**            | El administrador inició sesión; el producto existe                                  |
| ---                           | ---                                                                                 |
| **Postcondiciones**           | El producto queda con su stock mínimo; las alertas usan ese valor                   |
| ---                           | ---                                                                                 |
| **Frecuencia**                | Baja                                                                                |
| ---                           | ---                                                                                 |
| **Prioridad**                 | Debe                                                                                |
| ---                           | ---                                                                                 |

**Flujo principal**

1. El administrador busca el producto con UC-07.
2. El administrador escribe el stock mínimo.
3. El sistema valida que sea un número mayor o igual a cero.
4. El sistema guarda el valor y registra la operación

.

**Flujo alternativo A1: plazo de aviso de vencimiento**

1. El administrador define con cuántos días de anticipación se avisa de un vencimiento.
2. El sistema guarda el plazo y lo usa en UC-16.

**Flujo de excepción E1: valor inválido**

1. El sistema detecta un valor negativo o no numérico.
2. El sistema pide corregirlo y no guarda el cambio.

![](images/image12.png)

## **UC-09: Configurar promociones**

| **Campo**                     | **Descripción**                                                                                 |
| ----------------------------- | ----------------------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                                   |
| ---                           | ---                                                                                             |
| **Actores secundarios**       | —                                                                                               |
| ---                           | ---                                                                                             |
| **Descripción**               | Permite registrar descuentos con condiciones y fechas de vigencia para aplicarlos en las ventas |
| ---                           | ---                                                                                             |
| **Requerimientos de usuario** | RU-ADM-12                                                                                       |
| ---                           | ---                                                                                             |
| **Reglas de negocio**         | RN-08                                                                                           |
| ---                           | ---                                                                                             |
| **Precondiciones**            | El administrador inició sesión; los productos existen                                           |
| ---                           | ---                                                                                             |
| **Postcondiciones**           | La promoción queda registrada y se aplica en UC-18 mientras esté vigente                        |
| ---                           | ---                                                                                             |
| **Frecuencia**                | Baja                                                                                            |
| ---                           | ---                                                                                             |
| **Prioridad**                 | Podría                                                                                          |
| ---                           | ---                                                                                             |

**Flujo principal**

1. El administrador elige Promociones y luego Nueva promoción.
2. El administrador selecciona los productos y el tipo de descuento: porcentaje o monto.
3. El administrador indica fecha de inicio, fecha de fin y condiciones.
4. El sistema valida los datos y guarda la promoción.

**Flujo alternativo A1: terminar antes de tiempo**

1. El administrador desactiva la promoción.
2. El sistema deja de aplicarla desde ese momento.

**Flujo de excepción E1: fechas incoherentes**

1. El sistema detecta que la fecha de fin es anterior a la de inicio.
2. El sistema pide corregirlas.

**![](images/image13.png)**

## **UC-10: Registrar proveedor**

| **Campo**                     | **Descripción**                                                           |
| ----------------------------- | ------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                             |
| ---                           | ---                                                                       |
| **Actores secundarios**       | —                                                                         |
| ---                           | ---                                                                       |
| **Descripción**               | Permite registrar a los proveedores a los que la tienda compra mercadería |
| ---                           | ---                                                                       |
| **Requerimientos de usuario** | RU-AlM-01                                                                 |
| ---                           | ---                                                                       |
| **Reglas de negocio**         | RN-16                                                                     |
| ---                           | ---                                                                       |
| **Precondiciones**            | El usuario inició sesión                                                  |
| ---                           | ---                                                                       |
| **Postcondiciones**           | El proveedor queda registrado y disponible para las órdenes de compra     |
| ---                           | ---                                                                       |
| **Frecuencia**                | Baja                                                                      |
| ---                           | ---                                                                       |
| **Prioridad**                 | Debe                                                                      |
| ---                           | ---                                                                       |

**Flujo principal**

1. El encargado elige Proveedores y luego Nuevo proveedor.
2. El encargado registra nombre, documento, teléfono, correo y dirección.
3. El sistema valida los datos obligatorios y que el documento no esté registrado.
4. El sistema guarda el proveedor y confirma.

**Flujo alternativo A1: editar o desactivar**

1. El encargado busca un proveedor existente.
2. El encargado modifica sus datos o lo desactiva; sus compras anteriores se conservan.

**Flujo de excepción E1: proveedor repetido**

1. El sistema detecta que el documento ya existe.
2. El sistema muestra el proveedor registrado y no crea uno nuevo.

![](images/image14.png)

## **UC-11: Registrar orden de compra**

| **Campo**                     | **Descripción**                                                        |
| ----------------------------- | ---------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                          |
| ---                           | ---                                                                    |
| **Actores secundarios**       |                                                                        |
| ---                           | ---                                                                    |
| **Descripción**               | Permite pedir mercadería a un proveedor y seguir el estado de la orden |
| ---                           | ---                                                                    |
| **Requerimientos de usuario** | RU-AlM-02, RU-AlM-03                                                   |
| ---                           | ---                                                                    |
| **Reglas de negocio**         | RN-16                                                                  |
| ---                           | ---                                                                    |
| **Precondiciones**            | El usuario inició sesión; existe al menos un proveedor activo          |
| ---                           | ---                                                                    |
| **Postcondiciones**           | La orden queda registrada en estado pendiente                          |
| ---                           | ---                                                                    |
| **Frecuencia**                | Media                                                                  |
| ---                           | ---                                                                    |
| **Prioridad**                 | Debe                                                                   |
| ---                           | ---                                                                    |

**Flujo principal**

1. El encargado revisa los productos por reponer (UC-16) y elige Nueva orden de compra.
2. El encargado selecciona el proveedor.
3. El encargado agrega productos y cantidades.
4. El sistema verifica que haya proveedor y al menos un producto (RN-16).
5. El sistema guarda la orden en estado pendiente.

**Flujos alternativos**

• A1: el encargado modifica la orden mientras esté pendiente.

• A2: el encargado marca la orden como enviada cuando la transmite al proveedor.

• A3: el encargado anula la orden indicando el motivo; queda en estado anulada.

**Flujo de excepción E1: orden sin proveedor**

1. El sistema detecta que no se eligió proveedor.
2. El sistema no permite confirmar la orden hasta elegir uno.

![](images/image15.png)

## **UC-12: Recibir mercadería**

| **Campo**                     | **Descripción**                                                                           |
| ----------------------------- | ----------------------------------------------------------------------------------------- |
| **Actor principal**           | Encargado de almacen                                                                      |
| ---                           | ---                                                                                       |
| **Actores secundarios**       | —                                                                                         |
| ---                           | ---                                                                                       |
| **Descripción**               | Permite registrar la mercadería que llega, compararla con la orden y actualizar el stock  |
| ---                           | ---                                                                                       |
| **Requerimientos de usuario** | RU-AlM-04, RU-AlM-05, RU-AlM-06                                                           |
| ---                           | ---                                                                                       |
| **Reglas de negocio**         | RN-05, RN-06, RN-16                                                                       |
| ---                           | ---                                                                                       |
| **Precondiciones**            | El usuario inició sesión; existe una orden enviada, o el proveedor está registrado        |
| ---                           | ---                                                                                       |
| **Postcondiciones**           | El stock aumenta; se registra la entrada con lote y vencimiento; la orden pasa a recibida |
| ---                           | ---                                                                                       |
| **Frecuencia**                | Media                                                                                     |
| ---                           | ---                                                                                       |
| **Prioridad**                 | Debe                                                                                      |
| ---                           | ---                                                                                       |

**Flujo principal**

1. El encargado elige Recepción y selecciona la orden enviada.
2. El sistema muestra los productos y cantidades pedidos.
3. El encargado registra las cantidades recibidas.
4. Para cada producto perecedero, el encargado registra lote y fecha de vencimiento (RN-06).
5. El sistema compara lo recibido con lo pedido y muestra las diferencias (RN-16).
6. El encargado confirma la recepción.
7. El sistema aumenta el stock y registra cada entrada con cantidad, motivo, fecha y usuario (RN-05).
8. El sistema marca la orden como recibida.

**Flujos alternativos**

• A1: recepción parcial; la orden sigue enviada hasta completar lo pedido.

• A2: llega mercadería sin orden previa; el encargado registra la recepción indicando el proveedor.

**Flujos de excepción**

• E1: falta lote o vencimiento en un producto perecedero; el sistema no permite confirmar.

• E2: hay diferencias con la orden; el sistema las muestra y permite dejar una observación antes de confirmar.

![](images/image16.png)

## **UC-13: Consultar inventario**

| **Campo**                     | **Descripción**                                                                       |
| ----------------------------- | ------------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                         |
| ---                           | ---                                                                                   |
| **Actores secundarios**       | Encargado de almacén                                                                  |
| ---                           | ---                                                                                   |
| **Descripción**               | Permite ver el stock actual de cada producto, sus lotes y su historial de movimientos |
| ---                           | ---                                                                                   |
| **Requerimientos de usuario** | RU-AlM-07, RU-AlM-08                                                                  |
| ---                           | ---                                                                                   |
| **Reglas de negocio**         | RN-05, RN-13                                                                          |
| ---                           | ---                                                                                   |
| **Precondiciones**            | El usuario inició sesión                                                              |
| ---                           | ---                                                                                   |
| **Postcondiciones**           | El sistema muestra el inventario sin modificarlo                                      |
| ---                           | ---                                                                                   |
| **Frecuencia**                | Alta                                                                                  |
| ---                           | ---                                                                                   |
| **Prioridad**                 | Debe                                                                                  |
| ---                           | ---                                                                                   |

**Flujo principal**

1. El usuario elige Inventario.
2. El sistema muestra cada producto con su stock actual y su estado: disponible, bajo el mínimo o agotado.
3. El usuario busca o filtra por categoría o estado.

**Flujos alternativos**

• A1: el usuario abre un producto perecedero y ve sus lotes con fecha de vencimiento.

• A2: el usuario abre el historial de movimientos de un producto, con entradas, salidas, ajustes y ventas, cada uno con fecha, cantidad, motivo y usuario.

**Flujo de excepción E1: sin resultados**

1. El sistema no encuentra productos con ese filtro.
2. El sistema muestra un aviso y permite cambiar el filtro.

![](images/image17.png)

## **UC-14: Registrar movimiento o ajuste de inventario**

| **Campo**                     | **Descripción**                                                                                                                  |
| ----------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| **Actor principal**           | Encargado de Almacén,Administrador                                                                                               |
| ---                           | ---                                                                                                                              |
| **Actores secundarios**       | —                                                                                                                                |
| ---                           | ---                                                                                                                              |
| **Descripción**               | Permite registrar entradas y salidas que no vienen de una compra o venta, y ajustar el stock cuando el conteo físico no coincide |
| ---                           | ---                                                                                                                              |
| **Requerimientos de usuario** | RU-AlM-08, RU-AlM-09                                                                                                             |
| ---                           | ---                                                                                                                              |
| **Reglas de negocio**         | RN-05, RN-13                                                                                                                     |
| ---                           | ---                                                                                                                              |
| **Precondiciones**            | El usuario inició sesión; el producto existe                                                                                     |
| ---                           | ---                                                                                                                              |
| **Postcondiciones**           | El stock queda actualizado y el movimiento queda registrado con cantidad, motivo, fecha y usuario                                |
| ---                           | ---                                                                                                                              |
| **Frecuencia**                | Media                                                                                                                            |
| ---                           | ---                                                                                                                              |
| **Prioridad**                 | Debe                                                                                                                             |
| ---                           | ---                                                                                                                              |

**Flujo principal**

1. El encargado elige Movimientos y busca el producto con UC-07.
2. El encargado indica si es entrada o salida, la cantidad y el motivo.
3. El sistema valida que la salida no supere el stock disponible.
4. El sistema actualiza el stock y registra el movimiento (RN-05).

**Flujo alternativo A1: ajuste por conteo físico**

1. El encargado ingresa la cantidad contada de un producto.
2. El sistema calcula la diferencia con el stock registrado.
3. El encargado indica el motivo del ajuste.
4. El sistema aplica el ajuste y registra al responsable.

**Flujos de excepción**

• E1: la salida supera el stock; el sistema rechaza el movimiento.

• E2: falta el motivo; el sistema no permite guardar.

![](images/image18.png)

## **UC-15: Dar de baja producto vencido o dañado**

| **Campo**                     | **Descripción**                                                                     |
| ----------------------------- | ----------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                       |
| ---                           | ---                                                                                 |
| **Actores secundarios**       | Propietario                                                                         |
| ---                           | ---                                                                                 |
| **Descripción**               | Permite retirar del stock los productos vencidos o dañados y medir cuánto se pierde |
| ---                           | ---                                                                                 |
| **Requerimientos de usuario** | RU-PRO-07                                                                           |
| ---                           | ---                                                                                 |
| **Reglas de negocio**         | RN-05, RN-18                                                                        |
| ---                           | ---                                                                                 |
| **Precondiciones**            | El usuario inició sesión; el producto tiene stock                                   |
| ---                           | ---                                                                                 |
| **Postcondiciones**           | El stock disminuye y la baja queda registrada con su costo, motivo, fecha y usuario |
| ---                           | ---                                                                                 |
| **Frecuencia**                | Media                                                                               |
| ---                           | ---                                                                                 |
| **Prioridad**                 | Debe                                                                                |
| ---                           | ---                                                                                 |

**Flujo principal**

1. El encargado elige Bajas y selecciona el producto y, si es perecedero, el lote.
2. El encargado indica la cantidad y el motivo: vencido, dañado u otro.
3. El sistema valida que la cantidad no supere el stock del lote.
4. El sistema calcula el costo de la pérdida con el precio de compra.
5. El sistema descuenta el stock y registra la baja (RN-18).

**Flujo alternativo A1: baja desde una alerta**

1. El encargado abre una alerta de vencimiento (UC-16).
2. El sistema precarga el producto y el lote en la baja.
3. El encargado confirma la cantidad y el motivo.

**Flujo de excepción E1: cantidad mayor al stock**

1. El sistema detecta que la cantidad supera el stock del lote.
2. El sistema rechaza la baja y muestra el stock disponible.

![](images/image19.png)

## **UC-16: Consultar alertas de stock y vencimiento**

| **Campo**                     | **Descripción**                                                                          |
| ----------------------------- | ---------------------------------------------------------------------------------------- |
| **Actor principal**           | Encargado de Almacén                                                                     |
| ---                           | ---                                                                                      |
| **Actores secundarios**       | Propietario                                                                              |
| ---                           | ---                                                                                      |
| **Descripción**               | Muestra los productos con stock bajo o agotado y los que están por vencer o ya vencieron |
| ---                           | ---                                                                                      |
| **Requerimientos de usuario** | RU-AlM-02, RU-AlM-10, RU-AlM-11, RU-PRO-05, RU-PRO-06                                    |
| ---                           | ---                                                                                      |
| **Reglas de negocio**         | RN-06, RN-15                                                                             |
| ---                           | ---                                                                                      |
| **Precondiciones**            | El usuario inició sesión; hay stock mínimo y plazo de aviso configurados (UC-08)         |
| ---                           | ---                                                                                      |
| **Postcondiciones**           | El usuario conoce qué reponer y qué retirar                                              |
| ---                           | ---                                                                                      |
| **Frecuencia**                | Alta, al iniciar la jornada                                                              |
| ---                           | ---                                                                                      |
| **Prioridad**                 | Debe                                                                                     |
| ---                           | ---                                                                                      |

**Flujo principal**

1. El usuario inicia sesión o elige Alertas.
2. El sistema lista los productos cuyo stock es igual o menor al mínimo, o está agotado (RN-15).
3. El sistema lista los lotes que vencen dentro del plazo de aviso y los ya vencidos (RN-06).
4. El usuario revisa las alertas.

**Flujos alternativos**

• A1: desde una alerta de stock bajo, el usuario crea una orden de compra con UC-11.

• A2: desde una alerta de vencimiento, el usuario da de baja el producto con UC-15.

**Flujo de excepción E1: sin alertas**

1. El sistema no encuentra productos bajo el mínimo ni por vencer.
2. El sistema muestra un mensaje indicando que no hay alertas.

![](images/image20.png)

**8\. Especificación detallada: ventas y caja**

**UC-17: Abrir caja**

| **Campo**                     | **Descripción**                                                              |
| ----------------------------- | ---------------------------------------------------------------------------- |
| **Actor principal**           | Cajero                                                                       |
| ---                           | ---                                                                          |
| **Actores secundarios**       | Administrador                                                                |
| ---                           | ---                                                                          |
| **Descripción**               | Permite iniciar el turno registrando el efectivo inicial de la caja          |
| ---                           | ---                                                                          |
| **Requerimientos de usuario** | RU-CAJ-01                                                                    |
| ---                           | ---                                                                          |
| **Reglas de negocio**         | RN-11                                                                        |
| ---                           | ---                                                                          |
| **Precondiciones**            | El cajero inició sesión y no tiene otra caja abierta                         |
| ---                           | ---                                                                          |
| **Postcondiciones**           | La caja queda abierta a nombre del cajero y habilitada para registrar ventas |
| ---                           | ---                                                                          |
| **Frecuencia**                | Alta, una vez por turno                                                      |
| ---                           | ---                                                                          |
| **Prioridad**                 | Debe                                                                         |
| ---                           | ---                                                                          |

**Flujo principal**

1. El cajero elige Abrir caja.
2. El cajero ingresa el monto inicial en efectivo.
3. El sistema valida que el monto sea válido y que no haya otra caja abierta para ese cajero.
4. El sistema registra la apertura con cajero, fecha y hora.
5. El sistema habilita el registro de ventas.

**Flujos de excepción**

• E1: el cajero ya tiene una caja abierta; el sistema la muestra y no abre otra.

• E2: el monto es negativo o no numérico; el sistema pide corregirlo.

![](images/image21.png)

## **UC-18: Registrar venta**

| **Campo**                     | **Descripción**                                                                               |
| ----------------------------- | --------------------------------------------------------------------------------------------- |
| **Actor principal**           | Cajero                                                                                        |
| ---                           | ---                                                                                           |
| **Actores secundarios**       | Cliente, Administrador (autoriza descuentos especiales)                                       |
| ---                           | ---                                                                                           |
| **Descripción**               | Permite registrar los productos que lleva el cliente, calcular el total y el cambio, y cobrar |
| ---                           | ---                                                                                           |
| **Requerimientos de usuario** | RU-CAJ-02, RU-CAJ-03, RU-CAJ-04, RU-CAJ-05, RU-CAJ-06, RU-SIS-05, RU-SIS-08                   |
| ---                           | ---                                                                                           |
| **Reglas de negocio**         | RN-02, RN-03, RN-04, RN-08, RN-12                                                             |
| ---                           | ---                                                                                           |
| **Precondiciones**            | El cajero tiene una caja abierta (UC-17)                                                      |
| ---                           | ---                                                                                           |
| **Postcondiciones**           | La venta queda registrada, el stock disminuye y se emite el comprobante (UC-19)               |
| ---                           | ---                                                                                           |
| **Frecuencia**                | Muy alta                                                                                      |
| ---                           | ---                                                                                           |
| **Prioridad**                 | Debe                                                                                          |
| ---                           | ---                                                                                           |

**Flujo principal**

1. El cajero elige Nueva venta.
2. El cajero busca o escanea cada producto con UC-07.
3. El sistema verifica que el producto exista y esté activo (RN-02, RN-12) y que haya stock suficiente (RN-03).
4. El sistema agrega el producto al detalle con su precio y cantidad.
5. El sistema calcula el subtotal y el total a pagar.
6. El cajero elige la forma de pago e ingresa el importe recibido.
7. El sistema calcula el cambio a entregar.
8. El cajero confirma la venta.
9. El sistema registra la venta, descuenta el stock (RN-04) y emite el comprobante con UC-19.

**Flujos alternativos**

• A1: el cajero cambia la cantidad de un producto o lo quita del detalle antes de confirmar.

• A2: se aplica una promoción vigente; si el descuento es especial, el administrador debe autorizarlo (RN-08).

• A3: el pago es por QR, transferencia u otro medio autorizado; el cajero registra la referencia del pago y el sistema no calcula cambio.

![](images/image22.png)

**Flujo alternativo A4: sin conexión a internet**

1. El sistema detecta que no hay conexión con el servidor.
2. La caja sigue registrando ventas con la copia local de productos, precios y stock.
3. El sistema emite el comprobante y guarda las ventas pendientes de sincronizar.
4. Al volver la conexión, el sistema envía las ventas al servidor y actualiza el stock.
5. Si una venta sincronizada supera el stock central, el sistema la registra y avisa al encargado para que la revise.

**Flujos de excepción**

• E1: la cantidad pedida supera el stock; el sistema no permite agregarla y muestra la cantidad disponible (RN-03).

• E2: el producto no existe o está desactivado; el sistema avisa y no lo agrega (RN-02, RN-12).

• E3: el importe recibido es menor al total; el sistema no permite confirmar.

## **UC-19: Emitir comprobante de venta**

| **Campo**                     | **Descripción**                                                                        |
| ----------------------------- | -------------------------------------------------------------------------------------- |
| **Actor principal**           | Cajero                                                                                 |
| ---                           | ---                                                                                    |
| **Actores secundarios**       | Servicio de impresión, Cliente                                                         |
| ---                           | ---                                                                                    |
| **Descripción**               | Genera el comprobante con el detalle y el total de la venta para entregarlo al cliente |
| ---                           | ---                                                                                    |
| **Requerimientos de usuario** | RU-CAJ-07                                                                              |
| ---                           | ---                                                                                    |
| **Reglas de negocio**         | RN-13                                                                                  |
| ---                           | ---                                                                                    |
| **Precondiciones**            | La venta fue confirmada en UC-18                                                       |
| ---                           | ---                                                                                    |
| **Postcondiciones**           | El comprobante queda generado y asociado a la venta                                    |
| ---                           | ---                                                                                    |
| **Frecuencia**                | Muy alta                                                                               |
| ---                           | ---                                                                                    |
| **Prioridad**                 | Debe                                                                                   |
| ---                           | ---                                                                                    |

**Flujo principal**

1. El sistema genera el comprobante con número, fecha, productos, cantidades, precios, total, forma de pago y cajero.
2. El sistema envía el comprobante al servicio de impresión.
3. El servicio de impresión imprime el comprobante.
4. El cajero entrega el comprobante al cliente.

**Flujo alternativo A1: reimprimir**

1. El cajero busca una venta ya registrada.
2. El sistema vuelve a generar el mismo comprobante, sin alterar la venta.

**Flujo de excepción E1: impresora no disponible**

1. El sistema detecta que no puede imprimir.
2. El sistema muestra el comprobante en pantalla y deja la opción de reimprimir.
3. La venta permanece registrada.

## **UC-20: Cancelar venta pendiente**

| **Campo**                     | **Descripción**                                                              |
| ----------------------------- | ---------------------------------------------------------------------------- |
| **Actor principal**           | Cajero                                                                       |
| ---                           | ---                                                                          |
| **Actores secundarios**       | Cajero                                                                       |
| ---                           | ---                                                                          |
| **Descripción**               | Permite descartar una venta que aún no se confirmó porque el cliente desiste |
| ---                           | ---                                                                          |
| **Requerimientos de usuario** | RU-CAJ-08                                                                    |
| ---                           | ---                                                                          |
| **Reglas de negocio**         | RN-10                                                                        |
| ---                           | ---                                                                          |
| **Precondiciones**            | Hay una venta en curso sin confirmar                                         |
| ---                           | ---                                                                          |
| **Postcondiciones**           | La venta queda cancelada y el inventario no cambia                           |
| ---                           | ---                                                                          |
| **Frecuencia**                | Media                                                                        |
| ---                           | ---                                                                          |
| **Prioridad**                 | Debe                                                                         |
| ---                           | ---                                                                          |

**Flujo principal**

1. El cajero elige Cancelar venta.
2. El sistema pide el motivo de la cancelación (RN-10).
3. El cajero indica el motivo y confirma.
4. El sistema descarta el detalle sin descontar stock y registra la cancelación.

**Flujo de excepción E1: venta ya confirmada**

1. El sistema detecta que la venta ya fue confirmada.
2. El sistema no permite cancelarla y sugiere registrar una devolución con UC-21

.![](images/image23.png)

## **UC-21: Registrar devolución**

| **Campo**                     | **Descripción**                                                                             |
| ----------------------------- | ------------------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador (autoriza)                                                                    |
| ---                           | ---                                                                                         |
| **Actores secundarios**       | Cajero                                                                                      |
| ---                           | ---                                                                                         |
| **Descripción**               | Permite devolver productos de una venta ya confirmada y reponer el stock cuando corresponde |
| ---                           | ---                                                                                         |
| **Requerimientos de usuario** | RU-CAJ-09                                                                                   |
| ---                           | ---                                                                                         |
| **Reglas de negocio**         | RN-05, RN-09, RN-10, RN-18                                                                  |
| ---                           | ---                                                                                         |
| **Precondiciones**            | El cajero tiene una caja abierta; la venta original existe                                  |
| ---                           | ---                                                                                         |
| **Postcondiciones**           | La devolución queda asociada a la venta y se registra el monto devuelto                     |
| ---                           | ---                                                                                         |
| **Frecuencia**                | Baja                                                                                        |
| ---                           | ---                                                                                         |
| **Prioridad**                 | Debería                                                                                     |
| ---                           | ---                                                                                         |

**Flujo principal**

1. El cajero elige Devolución y busca la venta por el número del comprobante.
2. El sistema muestra el detalle de la venta.
3. El cajero selecciona los productos y cantidades a devolver e indica el motivo.
4. El sistema solicita la autorización del administrador.
5. El administrador autoriza la devolución.
6. El sistema registra la devolución asociada a la venta (RN-09), repone el stock y calcula el monto a devolver.

**Flujo alternativo A1: producto en mal estado**

1. El cajero indica que el producto devuelto está dañado o vencido.
2. El sistema no repone el stock y registra la pérdida como baja (RN-18).

**Flujos de excepción**

• E1: la venta no existe; el sistema no permite registrar la devolución (RN-09).

• E2: el administrador no autoriza; el sistema cancela la devolución y deja constancia.

![](images/image24.png)

## **UC-22: Cerrar caja**

| **Campo**                     | **Descripción**                                                                   |
| ----------------------------- | --------------------------------------------------------------------------------- |
| **Actor principal**           | Cajero                                                                            |
| ---                           | ---                                                                               |
| **Actores secundarios**       | Administrador                                                                     |
| ---                           | ---                                                                               |
| **Descripción**               | Permite cerrar el turno comparando el efectivo esperado con el efectivo contado   |
| ---                           | ---                                                                               |
| **Requerimientos de usuario** | RU-CAJ-10, RU-PRO-08                                                              |
| ---                           | ---                                                                               |
| **Reglas de negocio**         | RN-11                                                                             |
| ---                           | ---                                                                               |
| **Precondiciones**            | El cajero tiene una caja abierta y ninguna venta pendiente                        |
| ---                           | ---                                                                               |
| **Postcondiciones**           | La caja queda cerrada, con el cierre asociado al cajero y la diferencia calculada |
| ---                           | ---                                                                               |
| **Frecuencia**                | Alta, una vez por turno                                                           |
| ---                           | ---                                                                               |
| **Prioridad**                 | Debe                                                                              |
| ---                           | ---                                                                               |

**Flujo principal**

1. El cajero elige Cerrar caja.
2. El sistema muestra el efectivo esperado (monto inicial más ventas en efectivo menos devoluciones) y los totales por forma de pago.
3. El cajero cuenta el efectivo e ingresa el monto declarado.
4. El sistema calcula la diferencia entre el monto esperado y el declarado.
5. El cajero confirma el cierre.
6. El sistema registra el cierre a nombre del cajero (RN-11) y bloquea nuevas ventas en esa caja.

**Flujo alternativo A1: hay diferencia**

1. El sistema muestra la diferencia, sobrante o faltante.
2. El cajero registra una observación antes de confirmar.

**Flujos de excepción**

• E1: hay una venta pendiente; el sistema pide confirmar o cancelarla antes de cerrar.

• E2: no se ingresó el monto declarado; el sistema no permite confirmar.

![](images/image25.png)

## **UC-23: Consultar reportes de ventas y productos más vendidos**

| **Campo**                     | **Descripción**                                                    |
| ----------------------------- | ------------------------------------------------------------------ |
| **Actor principal**           | Propietario, Contador                                              |
| ---                           | ---                                                                |
| **Actores secundarios**       | —                                                                  |
| ---                           | ---                                                                |
| **Descripción**               | Muestra las ventas de un período y los productos que más se venden |
| ---                           | ---                                                                |
| **Requerimientos de usuario** | RU-PRO-01, RU-PRO-02, RU-CON-01, RU-CON-05                         |
| ---                           | ---                                                                |
| **Reglas de negocio**         | RN-17                                                              |
| ---                           | ---                                                                |
| **Precondiciones**            | El usuario inició sesión y tiene permiso de reportes               |
| ---                           | ---                                                                |
| **Postcondiciones**           | El sistema muestra el reporte sin modificar datos                  |
| ---                           | ---                                                                |
| **Frecuencia**                | Media                                                              |
| ---                           | ---                                                                |
| **Prioridad**                 | Debe                                                               |
| ---                           | ---                                                                |

**Flujo principal**

1. El usuario elige Reportes y luego Ventas.
2. El usuario selecciona el período: día, semana, mes o rango de fechas.
3. El sistema muestra el total vendido por fecha y por forma de pago.
4. El sistema muestra el listado de productos ordenado por cantidad vendida.
5. El reporte indica el período consultado y la fecha de generación (RN-17).

**Flujo alternativo A1: filtrar por categoría**

1. El usuario elige una categoría.
2. El sistema limita el reporte a los productos de esa categoría.

**Flujos de excepción**

• E1: no hay ventas en el período; el sistema muestra un aviso.

• E2: el rango de fechas es inválido; el sistema pide corregirlo.

![](images/image26.png)

## **UC-24: Consultar reportes de compras**

| **Campo**                     | **Descripción**                                                      |
| ----------------------------- | -------------------------------------------------------------------- |
| **Actor principal**           | Propietario, Contador                                                |
| ---                           | ---                                                                  |
| **Actores secundarios**       | Encargado de almacén                                                 |
| ---                           | ---                                                                  |
| **Descripción**               | Muestra las compras realizadas en un período y las de cada proveedor |
| ---                           | ---                                                                  |
| **Requerimientos de usuario** | RU-CON-02, RU-AlM-12                                                 |
| ---                           | ---                                                                  |
| **Reglas de negocio**         | RN-16, RN-17                                                         |
| ---                           | ---                                                                  |
| **Precondiciones**            | El usuario inició sesión y tiene permiso de reportes                 |
| ---                           | ---                                                                  |
| **Postcondiciones**           | El sistema muestra el reporte sin modificar datos                    |
| ---                           | ---                                                                  |
| **Frecuencia**                | Media                                                                |
| ---                           | ---                                                                  |
| **Prioridad**                 | Debe                                                                 |
| ---                           | ---                                                                  |

**Flujo principal**

1. El usuario elige Reportes y luego Compras.
2. El usuario selecciona el período.
3. El sistema muestra las compras con proveedor, fecha y total.
4. El reporte indica el período consultado y la fecha de generación (RN-17).

**Flujo alternativo A1: filtrar por proveedor**

1. El usuario elige un proveedor.
2. El sistema muestra solo las compras a ese proveedor.

**Flujo de excepción E1: sin compras**

1. El sistema no encuentra compras en el período.
2. El sistema muestra un aviso.

![](images/image27.png)

## **UC-25: Consultar reporte de inventario, rotación y pérdidas**

| **Campo**                     | **Descripción**                                                                                            |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------- |
| **Actor principal**           | Propietario                                                                                                |
| ---                           | ---                                                                                                        |
| **Actores secundarios**       | Contador                                                                                                   |
| ---                           | ---                                                                                                        |
| **Descripción**               | Muestra el valor de la mercadería, los productos que casi no se venden y lo perdido por vencimiento o daño |
| ---                           | ---                                                                                                        |
| **Requerimientos de usuario** | RU-PRO-03, RU-PRO-04, RU-PRO-07                                                                            |
| ---                           | ---                                                                                                        |
| **Reglas de negocio**         | RN-17, RN-18                                                                                               |
| ---                           | ---                                                                                                        |
| **Precondiciones**            | El usuario inició sesión y tiene permiso de reportes                                                       |
| ---                           | ---                                                                                                        |
| **Postcondiciones**           | El sistema muestra el reporte sin modificar datos                                                          |
| ---                           | ---                                                                                                        |
| **Frecuencia**                | Media                                                                                                      |
| ---                           | ---                                                                                                        |
| **Prioridad**                 | Debe                                                                                                       |
| ---                           | ---                                                                                                        |

**Flujo principal**

1. El propietario elige Reportes y luego Inventario.
2. El propietario selecciona el período.
3. El sistema muestra el valor total del inventario, calculado con el stock y el costo de cada producto.
4. El sistema lista los productos con pocas o ninguna venta en el período.
5. El sistema muestra las bajas por vencimiento o daño, con cantidad, costo y fecha, y el costo total perdido.
6. El reporte indica el período y la fecha de generación (RN-17).

**Flujo alternativo A1: filtrar bajas por motivo**

1. El propietario elige el motivo: vencido, dañado u otro.
2. El sistema muestra solo las bajas por ese motivo.

**Flujo de excepción E1: sin datos**

1. El sistema no encuentra movimientos en el período.
2. El sistema muestra el valor actual del inventario y avisa que no hay ventas ni bajas.

![](images/image28.png)

## **UC-26: Consultar cierres y diferencias de caja**

| **Campo**                     | **Descripción**                                                              |
| ----------------------------- | ---------------------------------------------------------------------------- |
| **Actor principal**           | Propietario, Contador                                                        |
| ---                           | ---                                                                          |
| **Actores secundarios**       | —                                                                            |
| ---                           | ---                                                                          |
| **Descripción**               | Muestra los cierres de caja de un período con sus diferencias y responsables |
| ---                           | ---                                                                          |
| **Requerimientos de usuario** | RU-PRO-08, RU-CON-03                                                         |
| ---                           | ---                                                                          |
| **Reglas de negocio**         | RN-11, RN-17                                                                 |
| ---                           | ---                                                                          |
| **Precondiciones**            | El usuario inició sesión y tiene permiso de reportes                         |
| ---                           | ---                                                                          |
| **Postcondiciones**           | El sistema muestra los cierres sin modificarlos                              |
| ---                           | ---                                                                          |
| **Frecuencia**                | Media                                                                        |
| ---                           | ---                                                                          |
| **Prioridad**                 | Debe                                                                         |
| ---                           | ---                                                                          |

**Flujo principal**

1. El usuario elige Reportes y luego Cierres de caja.
2. El usuario selecciona el período.
3. El sistema lista los cierres con cajero, fecha, monto esperado, monto declarado, diferencia y observación.
4. El reporte indica el período y la fecha de generación (RN-17).

**Flujo alternativo A1: ver detalle de un cierre**

1. El usuario abre un cierre.
2. El sistema muestra los totales por forma de pago y las devoluciones del turno.

**Flujo de excepción E1: sin cierres**

1. El sistema no encuentra cierres en el período.
2. El sistema muestra un aviso.

## **UC-27: Consultar historial de operaciones**

| **Campo**                     | **Descripción**                                                            |
| ----------------------------- | -------------------------------------------------------------------------- |
| **Actor principal**           | Propietario, Administrador                                                 |
| ---                           | ---                                                                        |
| **Actores secundarios**       | —                                                                          |
| ---                           | ---                                                                        |
| **Descripción**               | Permite saber quién hizo cada operación importante, cuándo y sobre qué     |
| ---                           | ---                                                                        |
| **Requerimientos de usuario** | RU-PRO-09, RU-SIS-03, RU-SIS-09                                            |
| ---                           | ---                                                                        |
| **Reglas de negocio**         | RN-05, RN-13                                                               |
| ---                           | ---                                                                        |
| **Precondiciones**            | El usuario inició sesión y tiene permiso de auditoría                      |
| ---                           | ---                                                                        |
| **Postcondiciones**           | El sistema muestra el historial; ningún registro se modifica ni se elimina |
| ---                           | ---                                                                        |
| **Frecuencia**                | Baja                                                                       |
| ---                           | ---                                                                        |
| **Prioridad**                 | Debe                                                                       |
| ---                           | ---                                                                        |

**Flujo principal**

1. El usuario elige Historial de operaciones.
2. El usuario filtra por usuario, rango de fechas o tipo de operación.
3. El sistema muestra cada operación con usuario, fecha, hora, tipo, detalle y el dispositivo o la dirección desde donde se hizo (RN-20).

**Flujo alternativo A1: filtrar por producto**

1. El usuario elige un producto.
2. El sistema muestra solo las operaciones que lo afectan, como cambios de precio, movimientos y ventas.

**Flujo de excepción E1: sin resultados**

1. El sistema no encuentra operaciones con esos filtros.
2. El sistema muestra un aviso y permite cambiar los filtros.

![](images/image29.png)

## **UC28: Exportar reportes**

| **Campo**                     | **Descripción**                                                |
| ----------------------------- | -------------------------------------------------------------- |
| **Actor principal**           | Propietario, Contador                                          |
| ---                           | ---                                                            |
| **Actores secundarios**       | —                                                              |
| ---                           | ---                                                            |
| **Descripción**               | Permite descargar un reporte para analizarlo fuera del sistema |
| ---                           | ---                                                            |
| **Requerimientos de usuario** | RU-PRO-10, RU-CON-04                                           |
| ---                           | ---                                                            |
| **Reglas de negocio**         | RN-17                                                          |
| ---                           | ---                                                            |
| **Precondiciones**            | UC-23, UC-26                                                   |
| ---                           | ---                                                            |
| **Postcondiciones**           | El usuario obtiene un archivo con el contenido del reporte     |
| ---                           | ---                                                            |
| **Frecuencia**                | Media                                                          |
| ---                           | ---                                                            |
| **Prioridad**                 | Debería                                                        |
| ---                           | ---                                                            |

**Flujo principal**

1. El usuario elige Exportar en el reporte que está viendo.
2. El usuario elige uno de los formatos definidos por la tienda.
3. El sistema genera el archivo con el período y la fecha de generación (RN-17).
4. El usuario descarga el archivo.

**Flujos de excepción**

• E1: el reporte no tiene datos; el sistema avisa y no genera el archivo.

• E2: falla la generación; el sistema muestra un mensaje y permite reintentar.

![](images/image30.png)

## **UC-29: Respaldar y restaurar información**

| **Campo**                     | **Descripción**                                                                             |
| ----------------------------- | ------------------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                               |
| ---                           | ---                                                                                         |
| **Actores secundarios**       | Propietario                                                                                 |
| ---                           | ---                                                                                         |
| **Descripción**               | Permite guardar copias de seguridad de la información y recuperarla ante una falla          |
| ---                           | ---                                                                                         |
| **Requerimientos de usuario** | RU-SIS-04                                                                                   |
| ---                           | ---                                                                                         |
| **Reglas de negocio**         | RN-13                                                                                       |
| ---                           | ---                                                                                         |
| **Precondiciones**            | El administrador inició sesión                                                              |
| ---                           | ---                                                                                         |
| **Postcondiciones**           | Queda una copia de seguridad con fecha y hora, o se restaura la información desde una copia |
| ---                           | ---                                                                                         |
| **Frecuencia**                | Baja                                                                                        |
| ---                           | ---                                                                                         |
| **Prioridad**                 | Debe                                                                                        |
| ---                           | ---                                                                                         |

**Flujo principal: respaldo**

1. El administrador elige Respaldo y luego Crear copia de seguridad.
2. El sistema genera la copia de toda la información del negocio.
3. El sistema guarda la copia con fecha y hora en un almacenamiento fuera de la tienda y registra la operación.
4. El sistema muestra un mensaje de confirmación.

**Flujos alternativos**

• A1: el sistema genera copias automáticas con la frecuencia que defina la tienda.

• A2: restaurar; el administrador elige una copia, el sistema advierte que reemplazará los datos actuales, el administrador confirma con verificación adicional (RN-19) y el sistema restaura y registra la operación.

**Flujos de excepción**

• E1: falla la copia; el sistema avisa y no deja registrada una copia incompleta.

• E2: la copia elegida está dañada; el sistema no restaura y mantiene los datos actuales.![](images/image31.png)

## **UC-30: Configurar medios de pago y cuenta QR**

| **Campo**                     | **Descripción**                                                                                                      |
| ----------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| **Actor principal**           | Administrador                                                                                                        |
| ---                           | ---                                                                                                                  |
| **Actores secundarios**       | Entidad financiera / pasarela de pagos QR                                                                            |
| ---                           | ---                                                                                                                  |
| **Descripción**               | Permite habilitar o deshabilitar los medios de pago de la tienda y conectar la cuenta del negocio para cobrar con QR |
| ---                           | ---                                                                                                                  |
| **Requerimientos de usuario** | RU-ADM-13, RU-SIS-10, RU-CAJ-06                                                                                      |
| ---                           | ---                                                                                                                  |
| **Reglas de negocio**         | RN-14, RN-25                                                                                                         |
| ---                           | ---                                                                                                                  |
| **Precondiciones**            | El administrador ha iniciado sesión, hay conexión a internet y el negocio tiene una cuenta en la entidad financiera  |
| ---                           | ---                                                                                                                  |
| **Postcondiciones**           | El cobro por QR queda habilitado o deshabilitado, y las credenciales quedan guardadas de forma cifrada               |
| ---                           | ---                                                                                                                  |
| **Frecuencia**                | Muy baja, al implantar el sistema o al cambiar de banco o de cuenta                                                  |
| ---                           | ---                                                                                                                  |
| **Prioridad**                 | Debe                                                                                                                 |
| ---                           | ---                                                                                                                  |

**Flujo principal: configurar el cobro por QR**

1\. El administrador entra a la configuración de medios de pago.

2\. El sistema muestra los medios de pago habilitados.

3\. El administrador elige configurar el cobro por QR.

4\. El sistema muestra el formulario de la cuenta QR.

5\. El administrador ingresa el banco o la pasarela, la cuenta del negocio y las credenciales de conexión.

6\. El sistema valida los datos y prueba la conexión con la entidad financiera.

7\. El sistema guarda las credenciales cifradas, habilita el QR como medio de pago y registra la operación.

8\. El sistema confirma que el QR está habilitado.

**Flujo alternativo A: habilitar o deshabilitar un medio de pago**

1\. El administrador activa o desactiva un medio de pago (efectivo, tarjeta, transferencia o QR).

2\. El sistema aplica el cambio: el cajero solo ve los medios habilitados.

**Flujo alternativo B: cambiar la cuenta o las credenciales**

1\. El administrador elige «Cambiar cuenta QR» e ingresa los datos nuevos.

2\. El sistema repite la validación y la prueba de conexión, y reemplaza las credenciales anteriores (RN-25).

**Flujo de excepción E1: datos incompletos**

1\. El sistema detecta que falta el banco, la cuenta o alguna credencial.

2\. El sistema muestra un mensaje que indica qué completar.

**Flujo de excepción E2: la entidad rechaza las credenciales o no responde**

1\. La entidad financiera rechaza las credenciales o no responde a la prueba.

2\. El sistema no habilita el QR y muestra el motivo.

3\. El administrador corrige los datos o lo intenta más tarde.

**Flujo de excepción E3: sin conexión a internet**

1\. El sistema detecta que no hay conexión.

2\. El sistema indica que el QR no se puede configurar sin internet y conserva los datos escritos.

## **UC-31 Configurar medios de pago y cuenta Qr**

**![](images/image32.png)6\. Modelado de datos**

El modelo tiene 31 tablas en cinco módulos y cubre los 31 casos de uso, incluido el cobro por QR. Se diseñó una sola vez y de él salen los dos diagramas y el script de SQL Server, así que los tres coinciden.

### **Modelo entidad-relación por módulos**

Cada diagrama lista todas las columnas, con su tipo, las claves primarias (PK) y las foráneas (FK). Las tablas grises son de otro módulo, mostradas solo como referencia. Las cardinalidades usan notación de pata de gallo.

![](images/image33.png)

![](images/image34.png)

**Modelo entidad relación compras e inventario**

![](images/image35.png)

![](images/image36.png)

**Modelo entidad relación ventas y caja**![](images/image37.png)

![](images/image38.png)

### **Tablas y casos de uso que cubren**

| Módulo                | Tablas                                                                                                             | Casos de uso                       |
| --------------------- | ------------------------------------------------------------------------------------------------------------------ | ---------------------------------- |
| Seguridad y auditoría | rol, usuario, acceso, auditoria, respaldo                                                                          | UC-01, UC-02, UC-27, UC-29         |
| ---                   | ---                                                                                                                | ---                                |
| Catálogo y precios    | categoria, marca, unidad_medida, producto, historial_precio, promocion, promocion_producto                         | UC-03 a UC-09                      |
| ---                   | ---                                                                                                                | ---                                |
| Compras               | proveedor, proveedor_producto, orden_compra, detalle_orden_compra, recepcion, detalle_recepcion                    | UC-10, UC-11, UC-12                |
| ---                   | ---                                                                                                                | ---                                |
| Inventario            | lote, movimiento_inventario, baja_producto                                                                         | UC-13, UC-14, UC-15, UC-16, UC-25  |
| ---                   | ---                                                                                                                | ---                                |
| Ventas y caja         | caja, turno_caja, medio_pago, cuenta_qr, venta, detalle_venta, pago_venta, pago_qr, devolucion, detalle_devolucion | UC-17 a UC-26, UC-28, UC-30, UC-31 |
| ---                   | ---                                                                                                                | ---                                |

### **Decisiones de diseño**

• **Dos ubicaciones de stock.** producto guarda stock_almacen y stock_estante. La recepción suma al almacén, la reposición pasa unidades al estante (RU-ALM-05) y la venta descuenta del estante.

• **Lotes.** La fecha de vencimiento está en lote, no en producto, para poder alertar por lote (UC-16) y descontar primero el que vence antes.

• **Historial inalterable.** movimiento_inventario y auditoria no se pueden modificar ni borrar (RN-18); un disparador lo impide.

• **Cobro por QR.** Una venta con QR queda pendiente y no descuenta stock hasta que pago_qr pase a ACREDITADO (RN-21). Si el monto no coincide queda OBSERVADO (RN-23) y si vence queda VENCIDO (RN-22). tipo_confirmacion distingue la confirmación automática de la manual.

• **Caja y cierre.** El monto esperado y la diferencia no se guardan: se calculan en la vista v_cierre_caja, para que no puedan quedar desactualizados.

• **Alertas y reportes.** Stock bajo, próximos a vencer, más vendidos, ventas por día, pérdidas y conciliación QR son vistas, no tablas.