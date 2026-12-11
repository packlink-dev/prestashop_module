# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/).

## [3.9.0](https://github.com/packlink-dev/prestashop_module/compare/v3.8.8...v3.9.0)
### Changed
- "Register me" now opens the Packlink PRO registration page for the selected country, in the admin's language, in a new tab, since Packlink accounts can only be created on Packlink PRO (MFA) (upgrades the packlink/integration-core shared library to 4.6.0)
### Removed
- The embedded registration form and its admin controller

## [3.8.8](https://github.com/packlink-dev/prestashop_module/compare/v3.8.7...v3.8.8)
### Fixed
- Packlink shipping statuses mapped to "None" no longer set the order status to an empty (0) state; the order keeps its current status
- Order status updates no longer fail on PHP 8+ when the order status mapping has never been saved

## [3.8.7](https://github.com/packlink-dev/prestashop_module/compare/v3.8.6...v3.8.7)
### Changed
- Added compatibility with PrestaShop 9.2

## [3.8.6](https://github.com/packlink-dev/prestashop_module/compare/v3.8.5...v3.8.6)
### Changed
- Rebrand the module to the new Packlink PRO logo and Figtree font, with black delivery type icons and a black drop-off map pin at checkout (upgrades the packlink/integration-core shared library to 4.4.3)

## [3.8.5](https://github.com/packlink-dev/prestashop_module/compare/v3.8.4...v3.8.5)
### Fixed
- Packlink shipping costs are now converted from the service currency to the cart currency, so carts in a non-default currency no longer show the raw service price (e.g. 3.28 EUR displayed as 3 RSD)
- The free shipping threshold is now converted to the cart currency before it is compared with the cart total
### Changed
- System info now lists all enabled shop currencies instead of only the default one

## [3.8.4](https://github.com/packlink-dev/prestashop_module/compare/v3.8.3...v3.8.4)
### Changed
- Queued task items are now always read with PrestaShop's SQL query cache disabled, so the task runner can no longer miss newly queued tasks when a shared cache backend (e.g. Memcached) is enabled

## [3.8.3](https://github.com/packlink-dev/prestashop_module/compare/v3.8.2...v3.8.3)
### Changed
- Packlink entity rows are now read with PrestaShop's SQL query cache disabled, so a stale cached result can no longer leave the task runner unable to release its lock and shipment drafts stuck at "Draft is currently being created"

## [3.8.2](https://github.com/packlink-dev/prestashop_module/compare/v3.8.1...v3.8.2)
### Changed
- Added compatibility with presta 9.1.5

## [3.8.1](https://github.com/packlink-dev/prestashop_module/compare/v3.8.0...v3.8.1)
### Changed
- Removed the escaping bypass from the checkout templates so all Packlink-rendered checkout values are escaped by Smarty
- Packlink AJAX JSON responses are now sent with no-cache headers so they are never served from a cache

## [3.8.0](https://github.com/packlink-dev/prestashop_module/compare/v3.7.1...v3.8.0)
### Added
- Added DDP (Delivered Duty Paid) support: duties-charging services appear as a second selectable carrier whose price includes the composed duty amount with the merchant's per-service adjustment applied
- Added the `Delivery Duty Paid` split line on the shipping step, order summary and order confirmation, with paths for PS 1.6 and 1.7+/9.x
- Added the `DDP cost` line to the Packlink order panel
- Added an upgrade step that creates DDP carriers for services whose effective behaviour already charges duties

### Changed
- The DDP selection and charged amount are persisted per cart and handed to the shipment draft; the order-validation request reuses the render-time duty quote instead of re-quoting

## [3.7.1](https://github.com/packlink-dev/prestashop_module/compare/v3.7.0...v3.7.1)
### Changed
- Added zip code for Croatia

## [3.7.0](https://github.com/packlink-dev/prestashop_module/compare/v3.6.2...v3.7.0)
### Added
- Added customs support for international shipments: HS code and country of origin per product, customer tax ID data, and a customs data mapping screen in the module configuration
- Added automatic customs invoice generation and synchronization for international drafts

### Changed
- Migrated the module to integration core V2

## [3.6.2](https://github.com/packlink-dev/prestashop_module/compare/v3.6.1...v3.6.2)
### Changed
- Updated integration core to 3.9.2, which replaces the hardcoded browser user agent with a descriptive integration user agent (`Packlink-PrestaShop/3.6.2`)

## [3.6.1](https://github.com/packlink-dev/prestashop_module/compare/v3.6.0...v3.6.1)
### Changed
- Added Brazil postal code transformer

## [3.5.4](https://github.com/packlink-dev/prestashop_module/compare/v3.5.3...v3.5.4)
### Changed
- Added compatibility with presta 9.1.4
- Added zip codes for BR, AR and AL

## [3.5.3](https://github.com/packlink-dev/prestashop_module/compare/v3.5.2...v3.5.3)
### Changed
- Added compatibility with presta 9.1.3 and php 8.5

## [3.5.2](https://github.com/packlink-dev/prestashop_module/compare/v3.5.1...v3.5.2)
### Changed
- Checkout bug fixes
- Hummingbird v2.0 theme compatibility
- Offline payments performance patch
- DOM text reinterpreted as HTML fix

## [3.5.1](https://github.com/packlink-dev/prestashop_module/compare/v3.5.0...v3.5.1)
### Changed
- Fix bulk print label action

## [3.5.0](https://github.com/packlink-dev/prestashop_module/compare/v3.4.3...v3.5.0)
### Added
- Integration registration on Packlink account 

## [3.4.3](https://github.com/packlink-dev/prestashop_module/compare/v3.4.2...v3.4.3)
### Changed
- Fixed an issue where an incorrect service ID was sent to the Packlink API
- Fix postal code for AE

## [3.4.2](https://github.com/packlink-dev/prestashop_module/compare/v3.4.1...v3.4.2)
### Added
- Transformations for Greek and Latvian postal codes
### Changed
- Disabling Packlink carriers when plugin disabled

## [3.4.1](https://github.com/packlink-dev/prestashop_module/compare/v3.4.0...v3.4.1)
### Added
- Add support for cash on delivery presta 1.6 and 9
### Changed
- Fix mixed content warning on orders page

## [3.4.0](https://github.com/packlink-dev/prestashop_module/compare/v3.3.6...v3.4.0)
### Added
- Support for Presta 9
- Cash on delivery configuration
### Changed
- Fix fetching drop off locations for Mondial services

## [3.3.6](https://github.com/packlink-dev/prestashop_module/compare/v3.3.5...v3.3.6)
### Changed
- Remove the custom section from the configuration

## [3.3.5](https://github.com/packlink-dev/prestashop_module/compare/v3.3.4...v3.3.5)
### Changed
- Remove the custom section from the configuration

## [3.3.4](https://github.com/packlink-dev/prestashop_module/compare/v3.3.3...v3.3.4)
### Changed
- Fix issue with not displaying shipping services
- Update core to the latest version 3.6.5

## [3.3.3](https://github.com/packlink-dev/prestashop_module/compare/v3.3.2...v3.3.3)
### Changed
- Fix logo URL bug

## [3.3.2](https://github.com/packlink-dev/prestashop_module/compare/v3.3.1...v3.3.2)
### Changed
- Updated to the latest Core version 3.5.2

## [3.3.1](https://github.com/packlink-dev/prestashop_module/compare/v3.3.0...v3.3.1)
### Changed
- Add security improvements
- Updated to the latest Core version 3.5.1

## [v3.3.0](https://github.com/packlink-dev/prestashop_module/compare/v3.2.23...v3.3.0) - 2025-03-27
### Added
- Support for the special services
- Manual refresh for shipping services
### Changed
- Updated to the latest Core version 3.5.0
- 
## [3.2.23](https://github.com/packlink-dev/prestashop_module/compare/v3.2.22...v3.2.23)
### Changed
- Restored shop context and Shop ID in install() to fix ps_mbo incompatibility.

## [3.2.22](https://github.com/packlink-dev/prestashop_module/compare/v3.2.21...v3.2.22)
### Changed
- Fix double change of order status when webhook is received

## [3.2.21](https://github.com/packlink-dev/prestashop_module/compare/v3.2.20...v3.2.21)
### Changed
- Updated to Core version 3.4.8

## [3.2.20](https://github.com/packlink-dev/prestashop_module/compare/v3.2.19...v3.2.20)
### Changed
- Added webhook registration in debug controller
- Added check if menu item already exists before adding it

## [3.2.19](https://github.com/packlink-dev/prestashop_module/compare/v3.2.18...v3.2.19)
### Changed
- Updated to Core version 3.3.21

## [3.2.18](https://github.com/packlink-dev/prestashop_module/compare/v3.2.17...v3.2.18)
### Changed
- Change to Core version 3.3.20

## [3.2.17](https://github.com/packlink-dev/prestashop_module/compare/v3.2.16...v3.2.17)
### Changed
- Register htmlspecialchars_decode modifier using Smarty::registerPlugin
- Do not register hooks that are not used

## [3.2.16](https://github.com/packlink-dev/prestashop_module/compare/v3.2.15...v3.2.16)
### Added
- Change to Core version 3.3.18
- Adjust the code to pass the PrestaShop validator

## [3.2.15](https://github.com/packlink-dev/prestashop_module/compare/v3.2.14...v3.2.15)
### Changed
- Do not send json encoded values as smarty variables

## [3.2.14](https://github.com/packlink-dev/prestashop_module/compare/v3.2.13...v3.2.14)
### Changed
- Update link to order draft on Packlink

## [3.2.13](https://github.com/packlink-dev/prestashop_module/compare/v3.2.12...v3.2.13)
# Changed
- Fix view on Packlink link

## [3.2.12](https://github.com/packlink-dev/prestashop_module/compare/v3.2.11...v3.2.12)
# Changed
- Fix issue with not being able to send order with Packlink on version < 1.7.0.0

## [3.2.11](https://github.com/packlink-dev/prestashop_module/compare/v3.2.10...v3.2.11)
# Changed
- Fix the issue with __serialize and __unserialize methods not being implemented in UpgradeShopOrderDetailsTask.php.

## [3.2.10](https://github.com/packlink-dev/prestashop_module/compare/v3.2.9...v3.2.10)
# Changed
- Added the mechanism for deleting unnecessary database data hourly

## [3.2.9](https://github.com/packlink-dev/prestashop_module/compare/v3.2.8...v3.2.9)
# Added
- Added compatibility with PrestaShop 8.
- Updated to Core version 3.3.13.
- Added get/set methods for async process timeout and task runner wake up delay in the debug controller.

## [3.2.8](https://github.com/packlink-dev/prestashop_module/compare/v3.2.7...v3.2.8)
# Changed
- Updated to Core version 3.3.12.
- Changed translations on checkout for choosing a pickup point.

## [3.2.7](https://github.com/packlink-dev/prestashop_module/compare/v3.2.6...v3.2.7)
# Added
- Updated to Core version 3.3.11.

## [3.2.6](https://github.com/packlink-dev/prestashop_module/compare/v3.2.5...v3.2.6)
# Changed
- Fixed the release package.

## [3.2.5](https://github.com/packlink-dev/prestashop_module/compare/v3.2.4...v3.2.5)
# Changed
- Updated to Core version 3.3.10.

## [3.2.4](https://github.com/packlink-dev/prestashop_module/compare/v3.2.3...v3.2.4)
# Added
- Added carrier logos for Colis Prive and Shop2Shop shipping services.

## [3.2.3](https://github.com/packlink-dev/prestashop_module/compare/v3.2.2...v3.2.3)
# Changed
- Updated to the latest Core changes regarding changing the value of the marketing calls flag.
- Updated storefront styles and scripts to accommodate changes in latest PrestaShop versions.

## [3.2.2](https://github.com/packlink-dev/prestashop_module/compare/v3.2.1...v3.2.2)
### Changed
- Updated the mechanism for fetching controller URLs on the frontend views.

## [3.2.1](https://github.com/packlink-dev/prestashop_module/compare/v3.2.0...v3.2.1)
### Changed
- Updated to the new shipping statuses and sending custom shipment reference to the Packlink API.

## [3.2.0](https://github.com/packlink-dev/prestashop_module/compare/v3.1.3...v3.2.0)
### Changed
- Updated to the module white-label changes.
- Updated to the multi-currency changes.

## [3.1.3](https://github.com/packlink-dev/prestashop_module/compare/v3.1.2...v3.1.3)
### Changed
- Fix shipping labels printing in PrestaShop 1.6.

## [3.1.2](https://github.com/packlink-dev/prestashop_module/compare/v3.1.1...v3.1.2)
### Changed
- Changed the extended template for hidden fields on the order overview page.
### Added
- Added tax configuration to services.

## [3.1.1](https://github.com/packlink-dev/prestashop_module/compare/v3.1.0...v3.1.1)
### Added
- Added a migration script that converts all string values within the default parcel to number.

## [3.1.0](https://github.com/packlink-dev/prestashop_module/compare/v3.0.4...v3.1.0)
### Added
- Added compatibility with PrestaShop version 1.7.7.
- Added postal code transformer service that transforms postal code into supported postal code format for GB, NL, US and PT countries.
- Added new warehouse countries.

## [v3.0.4](https://github.com/packlink-dev/prestashop_module/compare/v3.0.2...v3.0.4) - 2020-11-10
### Changed
- Update to the latest core version 3.0.6.
- Fix issue with image URL in update script for version 2.3.0.

## [v3.0.2](https://github.com/packlink-dev/prestashop_module/compare/v3.0.1...v3.0.2) - 2020-10-21
### Changed
- Update to the latest core version 3.0.4.

## [v3.0.1](https://github.com/packlink-dev/prestashop_module/compare/v3.0.0...v3.0.1) - 2020-10-08
### Changed
- Fix packlink-build script.
- Fix drop-off button style on PrestaShop 1.6.

## [v3.0.0](https://github.com/packlink-dev/prestashop_module/compare/v2.2.7...v3.0.0) - 2020-09-10
### Changed
- New design and new pricing policy.

## [v2.2.7](https://github.com/packlink-dev/prestashop_module/compare/v2.2.6...v2.2.7) - 2020-08-26
### Changed
- Fix issue with order update in PS 1.6 when advanced stock management is enabled.

## [v2.2.6](https://github.com/packlink-dev/prestashop_module/compare/v2.2.5...v2.2.6) - 2020-08-25
### Changed
- Fixed issue with migration script.

## [v2.2.5](https://github.com/packlink-dev/prestashop_module/compare/v2.2.4...v2.2.5) - 2020-07-14
### Changed
- Fixed issue with the variant weight handling.

## [v2.2.4](https://github.com/packlink-dev/prestashop_module/compare/v2.2.3...v2.2.4) - 2020-06-29
### Added
- Added Hungary to the list of supported countries.

### Changed
- Fixed drop-off address creation.

## [v2.2.3](https://github.com/packlink-dev/prestashop_module/compare/v2.2.2...v2.2.3) - 2020-06-11
### Added
- Added "Send with Packlink" button on order overview page.

## [v2.2.2](https://github.com/packlink-dev/prestashop_module/compare/v2.2.1...v2.2.2) - 2020-06-02
### Added
- Compatibility with one page checkout plugin.

## [v2.2.1](https://github.com/packlink-dev/prestashop_module/compare/v2.2.0...v2.2.1) - 2020-04-29
### Changed
- Fixed bug in selecting carrier services
- Updated to the latest Core

## [v2.2.0](https://github.com/packlink-dev/prestashop_module/compare/v2.1.5...v2.2.0) - 2020-04-03
### Changed
- Updated to the Packlink Integrations Core v2.0.0 (system improvements and code optimization).

### Added
- Added task cleanup.
- Packlink now supports more countries.

## [v2.1.5](https://github.com/packlink-dev/prestashop_module/compare/v2.1.4...v2.1.5) - 2020-01-10
### Changed
- Fix minor bugs and warnings

## [v2.1.4](https://github.com/packlink-dev/prestashop_module/compare/v2.1.3...v2.1.4) - 2020-01-10
### Changed
- Fix displaying selected tax class in shipping service configuration.
- Fix duplicated entity error in PrestaShop log.

## [v2.1.3](https://github.com/packlink-dev/prestashop_module/compare/v2.1.2...v2.1.3) - 2019-11-28
### Changed
- Skip handling drop-off location for non-packlink services.
- Fix language selection in the checkout process
- Update to the latest core v1.5.1

## [v2.1.2](https://github.com/packlink-dev/prestashop_module/compare/v2.1.1...v2.1.2) - 2019-11-18
### Added
- Drop-off selection on order confirm page.

### Changed
- Removed array_column usages from code.
- Fixed bugs in BaseRepository discovered by the new test suite.
- Shipping cost calculator now takes in consideration specific shipping costs set on product level.
- The lowest boundary in fixed price policies (by weight and by price) can be higher than zero.
This allows users to disable a shipping method for orders below the set limit.

## [v2.1.1](https://github.com/packlink-dev/prestashop_module/compare/v2.1.0...v2.1.1) - 2019-10-28
### Changed
- Fixed class auto-loader.

## [v2.1.0](https://github.com/packlink-dev/prestashop_module/compare/v2.0.4...v2.1.0) - 2019-10-15
### Added
- Auto-test and auto-configuration features.

### Changed
- Update to latest core v1.4.*
- Fixed sending full address
- Fixed using first and last name for drop-off address from shipping address instead of the customer.
- Fixed a case when old reference exists and order page was throwing order not found exception.

## [v2.0.4](https://github.com/packlink-dev/prestashop_module/compare/v2.0.3...v2.0.4) - 2019-07-11
### Changed
- Update to latest core v1.3.0
- Fixed override mechanism and disabled adding overrides when it already exist by other module.
- Added handing of free shipping preferences.

## [v2.0.3](https://github.com/packlink-dev/prestashop_module/compare/v2.0.2...v2.0.3) - 2019-07-01
First marketplace release of the new version.

### Changed
- Update to latest core v1.2.2

## [v2.0.2](https://github.com/packlink-dev/prestashop_module/compare/v2.0.1...v2.0.2) - 2019-06-01
### Changed
- Updated to the latest core changes
- Module now supports sending analytics events
- Fix the upgrade process for overrides. Module now handles properly overridden
PrestaShop files - if other module did the override before Packlink module, it will
be handled gracefully - Packlink overrides will not be installed. Before this update,
PrestaShop was giving an error message and module could not be activated.
- Moved code for package shipping cost calculation to a separate class `PackageCostCalculator`
- Removed licence header from all files. This is now maintained in the deploy process.
- Fixed bug in adding bulk print action.

## [v2.0.1](https://github.com/packlink-dev/prestashop_module/compare/v2.0.0...v2.0.1) - 2019-05-29
### Changed
- Updated to the latest core changes
- Shipment labels are now fetched from Packlink only when order does not have labels set
and shipment status is in one of:
    * READY_TO_PRINT
    * READY_FOR_COLLECTION
    * IN_TRANSIT
    * DELIVERED

## [v2.0.0](https://github.com/packlink-dev/prestashop_module/tree/v2.0.0) - 2019-03-11
- First stable release of the new module
