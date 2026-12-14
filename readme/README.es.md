Módulo de integración ANYMARKET y Magento 2.x.x
===========================================
---
Versión actual del módulo: **3.5.2**
---

**Notas de la versión 3.5.2**

*Cambiado*
- Refuerzo de autorización en las rutas del módulo (`/V1/anymarket/*`), que pasan a exigir el permiso `Anymarket_Anymarket::api`.
- Los métodos de envío y pago del conector pasan a ser usados solo por la integración. Las configuraciones "Anymarket Shipping" y "Anymarket Payment" dejan de aparecer en el admin; los valores ya guardados se mantienen.

*Cambio incompatible*
- Las integraciones que usan usuario y contraseña de admin, en lugar de token de Integration, dejan de recibir el envío y el pago del conector. Migre a token de Integration antes de actualizar.
- Las integraciones con lista fija de permisos deben marcar `Anymarket_Anymarket::api` antes de actualizar. Las integraciones con "Resource Access = All" no necesitan ninguna acción.

---

**Versiones Magento 2**
========================
| Versión |                Estado                 | Detalles                                                                                                                                                                                                  |
|:-------:|:-------------------------------------:|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
|  2.3.5  |               Validado                | Validado, flujos de backoffice y canal de ventas liberados al 100% para la integración;                                                                                                                   |
|  2.4.3  |  Validado <br/>(1 problema encontrado) | Validado, flujo de backoffice liberado para la integración, flujo del canal de ventas liberado con la siguiente salvedad:<br/> - Configuración del alcance del precio que debe hacerse por Store View;      |
|  2.4.5  |  Validado <br/>(1 problema encontrado) | Validado, flujo de backoffice liberado para la integración, flujo del canal de ventas liberado con la siguiente salvedad:<br/> - Configuración del alcance del precio que debe hacerse por Store View;      |
|  2.4.6  |  Validado <br/>(1 problema encontrado) | Validado, flujo de backoffice liberado para la integración, flujo del canal de ventas liberado con la siguiente salvedad:<br/> - Configuración del alcance del precio que debe hacerse por Store View;      |

> **IMPORTANTE**
> - Antes de realizar cualquier actualización de la versión de Magento, debe comunicarse con el equipo de soporte (**suporte@anymarket.com.br**) para que
  podamos acompañar el proceso y garantizar el correcto funcionamiento de la integración;
>
> Si no sigue estas pautas, su integración **puede no funcionar correctamente**.
> **No se perderán los datos de la versión anterior.**

Descripción
---------
¡Hola! Con el módulo de integración [ANYMARKET] instalado y configurado será posible la integración automática de:
- Productos
- Pedidos
- Inventario (con soporte para múltiples inventarios)

Instalación
----------
**Esté atento a los consejos que le ayudarán a instalar el módulo con éxito**

- Haga una copia de seguridad (backup) completa de Magento;
- Asegúrese de que no haya otros módulos [ANYMARKET] instalados en su sistema;
- Descargue el repositorio como un archivo zip o haga un fork del proyecto;
- Realice la instalación en su servidor mediante composer;
- Las demás configuraciones están disponibles en nuestro material de [entrenamiento];

Requerimientos mínimos
------------------
- [Magento] 2.x.x (como se describe en las versiones de la tabla anterior)
- El servidor debe tener una capacidad de procesamiento que no se vea afectada por otras integraciones ni por el sitio web. Nuestra integración funciona con
  las siguientes configuraciones:
    - Cantidad de solicitudes por segundo (predeterminado): 15 llamadas por segundo;
    - Tiempo de espera (timeout) estándar de 20.000 ms; pasado ese tiempo, la operación se cancela, lo que puede causar errores de actualización entre las plataformas;

Desarrolladores
----
- Si necesita información sobre la API de [ANYMARKET], acceda a: http://developers.anymarket.com.br/;
- Este módulo fue desarrollado según la especificación de la documentación de [Magento 2]; por lo tanto, no hacemos personalizaciones en la API que no estén
  disponibles en la documentación de Magento;

Licencia
-------
Este código fuente está licenciado bajo los términos de la **Mozilla Public License, versión 2.0**.
Si no puede encontrar una copia distribuida con los archivos, puede obtener una en: https://mozilla.org/MPL/2.0/.

Más información o alianzas
--------
Si tiene alguna duda, estamos a su disposición para ayudarle en lo que necesite: http://www.anymarket.com.br/ o en nuestro [blog].

Contribuciones
-------------
Si ha encontrado o corregido un bug, o tiene una funcionalidad en mente que desee compartir con el equipo de [ANYMARKET], le estaremos muy agradecidos y le sugerimos
los siguientes pasos:

* Haga un fork.
* Agregue su funcionalidad o la corrección del bug.
* Envíe un pull request en [GitHub].

Magento Service 1.x.x
-------------
Si su Magento está en la versión 1.x.x, realice la instalación del módulo disponible en [ANYMARKET Magento1].


[Magento]: https://www.magentocommerce.com/
[Magento 2]: https://devdocs.magento.com/
[entrenamiento]: https://treinamento.anymarket.com.br/
[ANYMARKET]: http://www.anymarket.com.br
[GitHub]: https://github.com/AnyMarket/magento2
[blog]: http://marketplace.anymarket.com.br/
[ANYMARKET Magento1]: https://github.com/AnyMarket/magentoService
