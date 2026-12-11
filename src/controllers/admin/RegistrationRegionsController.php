<?php

use Packlink\BusinessLogic\Configuration;
use Packlink\PrestaShop\Classes\Utility\PacklinkPrestaShopUtility;
use Packlink\BusinessLogic\Controllers\RegistrationLinkController as BaseRegistrationLinkController;
use Packlink\BusinessLogic\Controllers\RegistrationRegionsController as BaseRegistrationRegionsController;

/** @noinspection PhpIncludeInspection */
require_once rtrim(_PS_MODULE_DIR_, '/') . '/packlink/vendor/autoload.php';

/**
 * Class RegistrationRegionsController
 */
class RegistrationRegionsController extends PacklinkBaseController
{
    /**
     * Returns regions available for Packlink account registration.
     */
    public function displayAjaxGetRegions()
    {
        $controller = new BaseRegistrationRegionsController();

        PacklinkPrestaShopUtility::dieDtoEntities($controller->getRegions());
    }

    /**
     * Returns registration countries with their Packlink PRO registration URLs in the admin's language.
     */
    public function displayAjaxGetRegistrationLinks()
    {
        Configuration::setUICountryCode($this->context->language->iso_code);
        $controller = new BaseRegistrationLinkController();

        PacklinkPrestaShopUtility::dieJson($controller->getRegistrationLinks());
    }
}
