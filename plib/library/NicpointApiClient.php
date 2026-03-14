<?php
/**
 * Placeholder for NicpointApiClient to be implemented in Plesk
 */
namespace PleskExt\NicpointRegistrar;

class NicpointApiClient
{
    private $apiUrl;
    private $authUrl;

    public function __construct()
    {
        $testMode = \pm_Settings::get('test_mode');
        $this->apiUrl = $testMode ? 'https://apitest.nicpoint.ba' : 'https://api.nicpoint.ba';
        $this->authUrl = $testMode ? 'https://authtest.nicpoint.ba' : 'https://auth.nicpoint.ba';
    }

    // Implementation will follow the structure used in WHMCS module
}
