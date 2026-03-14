<?php
/**
 * Plesk Extension Post-Install Script
 */
pm_Log::info('NICPOINT.BA Registrar extension has been installed successfully.');

// Initialization logic here (e.g., creating custom buttons)
$customButtons = [
    [
        'place' => 'admin_home_server_management',
        'title' => 'NICPOINT Settings',
        'description' => 'Configure NICPOINT API credentials',
        'link' => '/settings',
        'icon' => pm_Context::getBaseUrl() . '/images/icon_16.png',
    ],
];

foreach ($customButtons as $button) {
    // Logic to register buttons via Plesk API if needed
}
