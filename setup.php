<?php
/**
 * Plugin initialization for Computer Summary.
 */

function plugin_init_computersummary()
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['computersummary'] = true;
}

function plugin_version_computersummary()
{
    return [
        'name'         => 'Computer Summary',
        'version'      => '1.0.1',
        'author'       => 'TS24',
        'license'      => 'GPLv3+',
        'requirements' => [
            'glpi' => [
                'min' => '10.0.0',
                'max' => '10.0.99',
            ],
        ],
    ];
}

function plugin_computersummary_check_prerequisites()
{
    if (version_compare(GLPI_VERSION, '10.0.0', '<') || version_compare(GLPI_VERSION, '10.1.0', '>=')) {
        echo 'This plugin requires GLPI 10.0.x.';
        return false;
    }

    return true;
}

function plugin_computersummary_check_config($verbose = false)
{
    return true;
}

/**
 * No installation schema is required: the plugin only registers a
 * computed Search Option and reads existing GLPI inventory tables.
 */
function plugin_computersummary_install()
{
    return true;
}

/**
 * No plugin-owned tables or configuration are created.
 */
function plugin_computersummary_uninstall()
{
    return true;
}
