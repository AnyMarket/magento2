ANYMARKET and Magento 2.x.x - Integration Module
===========================================
---
Current module version: **3.5.2**
---

**Release notes 3.5.2**

*Changed*
- Authorization hardening on the module routes (`/V1/anymarket/*`), which now require the `Anymarket_Anymarket::api` permission.
- The connector's shipping and payment methods are used only by the integration. The "Anymarket Shipping" and "Anymarket Payment" settings are no longer shown in the admin; values already saved are kept.

*Breaking*
- Integrations that use an admin username and password, instead of an Integration token, no longer receive the connector's shipping and payment. Migrate to an Integration token before updating.
- Integrations with a fixed list of permissions must tick `Anymarket_Anymarket::api` before updating. Integrations with "Resource Access = All" need no action.

---

**Magento 2 - versions**
========================
| Version |             Status              | Details                                                                                                                                                                           |
|:-------:|:-------------------------------:|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
|  2.3.5  |            Validated            | Validated, backoffice and sales channel flows fully released for integration;                                                                                                     |
|  2.4.3  | Validated <br/>(1 issue found)  | Validated, backoffice flow released for integration, sales channel flow released with the following caveat:<br/> - Price scope configuration that must be done per Store View;   |
|  2.4.5  | Validated <br/>(1 issue found)  | Validated, backoffice flow released for integration, sales channel flow released with the following caveat:<br/> - Price scope configuration that must be done per Store View;   |
|  2.4.6  | Validated <br/>(1 issue found)  | Validated, backoffice flow released for integration, sales channel flow released with the following caveat:<br/> - Price scope configuration that must be done per Store View;   |

> **IMPORTANT**
> - Our support team (**suporte@anymarket.com.br**) must be contacted before any Magento version update, so that we can follow the update and guarantee that
  the integration keeps working properly;
>
> If these instructions are not followed, your integration **might not work properly**.
> **No data from the previous version will be lost.**

Description
---------
Hi! With the [ANYMARKET] integration module installed and configured, the following automatic integrations will be possible:
- Products
- Orders
- Stock (supports multiple stocks)

Installation
----------
**Pay attention to the tips that will help you install the module successfully**

- Perform a full Magento backup;
- Make sure there are no other [ANYMARKET] modules installed on your system;
- Download the repository as a zip file or fork the project;
- Install the module on your server using composer;
- Other settings are available in our [training] material;

Minimum requirements
------------------
- [Magento] 2.x.x (as described in the versions in the table above)
- The server must have enough processing capacity so that it is not affected by the website and other integrations. Our integration works with the
  following settings:
  - Number of requests per second (default): 15 requests per second;
  - Default timeout of 20,000 ms; after that the operation is cancelled, which might cause update failures between the platforms;

Developers
----
- If you need information about the [ANYMARKET] API, go to http://developers.anymarket.com.br/;
- This module was developed according to the [Magento 2] documentation; therefore, we do not make API customizations that are not available in the
  Magento documentation;

License
-------
This source code is licensed under the terms of the **Mozilla Public License, v. 2.0**.
If a copy of the MPL was not distributed with the files, you can obtain one at https://mozilla.org/MPL/2.0/.

More info or partnerships
--------
If you have any questions, we are happy to help you at http://www.anymarket.com.br/ or on our [blog].

Contributions
-------------
If you have found or fixed a bug, or have a feature in mind that you would like to share with the [ANYMARKET] team, we would be very grateful, and we suggest the following steps:

* Create a fork.
* Add your feature or bug fix.
* Submit a pull request on [GitHub].

Magento Service 1.x.x
-------------
If your Magento version is 1.x.x, install the module available at [ANYMARKET Magento1].

[Magento]: https://www.magentocommerce.com/
[Magento 2]: https://devdocs.magento.com/
[training]: https://treinamento.anymarket.com.br/
[ANYMARKET]: http://www.anymarket.com.br
[GitHub]: https://github.com/AnyMarket/magento2
[blog]: http://marketplace.anymarket.com.br/
[ANYMARKET Magento1]: https://github.com/AnyMarket/magentoService
