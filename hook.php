<?php
/**
 * Search option hook for Computer Summary.
 *
 * The expression is static plugin-authored SQL. GLPI replaces TABLE with
 * the quoted table alias/name for the current search query.
 */

function plugin_computersummary_getAddSearchOptionsNew($itemtype)
{
    if ($itemtype !== 'Computer') {
        return [];
    }

    // Keep this in a plugin-specific high range; verify against other enabled
    // plugins if another plugin reports a duplicate Search Option ID.
    $option_id = 9001;

    $computation = "CONCAT_WS(CHAR(10),\n";
    $computation .= "  NULLIF((SELECT cm.name FROM glpi_computermodels cm WHERE cm.id = TABLE.computermodels_id), ''),\n";
    $computation .= "  NULLIF((SELECT CONCAT('CPU: ', GROUP_CONCAT(CONCAT(dp.designation, IF(ip.frequency > 0, CONCAT(' @ ', FORMAT(ip.frequency / 1000, 2), 'GHz'), '')) SEPARATOR '; '))\n";
    $computation .= "    FROM glpi_items_deviceprocessors ip\n";
    $computation .= "    INNER JOIN glpi_deviceprocessors dp ON dp.id = ip.deviceprocessors_id\n";
    $computation .= "    WHERE ip.items_id = TABLE.id AND ip.itemtype = 'Computer' AND ip.is_deleted = 0), ''),\n";
    $computation .= "  NULLIF((SELECT CONCAT('RAM: ',\n";
    $computation .= "      CASE WHEN SUM(im.size) >= 1024 THEN CONCAT(FORMAT(SUM(im.size) / 1024, IF(MOD(SUM(im.size), 1024) = 0, 0, 1)), 'GB') ELSE CONCAT(SUM(im.size), 'MB') END,\n";
    $computation .= "      ' (',\n";
    $computation .= "      CASE WHEN MIN(im.size) = MAX(im.size) THEN CONCAT(COUNT(*), ' x ', CASE WHEN MIN(im.size) >= 1024 THEN CONCAT(FORMAT(MIN(im.size) / 1024, IF(MOD(MIN(im.size), 1024) = 0, 0, 1)), 'GB') ELSE CONCAT(MIN(im.size), 'MB') END)\n";
    $computation .= "           ELSE GROUP_CONCAT(DISTINCT CASE WHEN im.size >= 1024 THEN CONCAT(FORMAT(im.size / 1024, IF(MOD(im.size, 1024) = 0, 0, 1)), 'GB') ELSE CONCAT(im.size, 'MB') END ORDER BY im.size SEPARATOR '+') END,\n";
    $computation .= "      IF(COUNT(DISTINCT dm.frequence) = 1 AND MAX(dm.frequence) > 0, CONCAT(', ', MAX(dm.frequence), 'MHz'), ''),\n";
    $computation .= "      IF(COUNT(DISTINCT mt.name) = 1 AND MAX(mt.name) <> '', CONCAT(', ', MAX(mt.name)), ''), ')'\n";
    $computation .= "    ) FROM glpi_items_devicememories im\n";
    $computation .= "    INNER JOIN glpi_devicememories dm ON dm.id = im.devicememories_id\n";
    $computation .= "    LEFT JOIN glpi_devicememorytypes mt ON mt.id = dm.devicememorytypes_id\n";
    $computation .= "    WHERE im.items_id = TABLE.id AND im.itemtype = 'Computer' AND im.is_deleted = 0), ''),\n";
    $computation .= "  NULLIF((SELECT CONCAT('HDD: ', GROUP_CONCAT(CONCAT(dh.designation, ' - ', ih.capacity, ' MiB') SEPARATOR '; '))\n";
    $computation .= "    FROM glpi_items_deviceharddrives ih\n";
    $computation .= "    INNER JOIN glpi_deviceharddrives dh ON dh.id = ih.deviceharddrives_id\n";
    $computation .= "    WHERE ih.items_id = TABLE.id AND ih.itemtype = 'Computer' AND ih.is_deleted = 0\n";
    $computation .= "      AND UPPER(CONCAT(dh.designation, ' ', COALESCE(dh.comment, ''))) NOT REGEXP 'SSD|NVME|SOLID[ -]?STATE'), ''),\n";
    $computation .= "  NULLIF((SELECT CONCAT('SSD: ', GROUP_CONCAT(CONCAT(dh.designation, ' - ', ih.capacity, ' MiB') SEPARATOR '; '))\n";
    $computation .= "    FROM glpi_items_deviceharddrives ih\n";
    $computation .= "    INNER JOIN glpi_deviceharddrives dh ON dh.id = ih.deviceharddrives_id\n";
    $computation .= "    WHERE ih.items_id = TABLE.id AND ih.itemtype = 'Computer' AND ih.is_deleted = 0\n";
    $computation .= "      AND UPPER(CONCAT(dh.designation, ' ', COALESCE(dh.comment, ''))) REGEXP 'SSD|NVME|SOLID[ -]?STATE'), '')\n";
    $computation .= ")";

    return [[
        'id'           => $option_id,
        'table'        => 'glpi_computers',
        'field'        => 'id',
        'name'         => 'Cấu hình phần cứng',
        'datatype'     => 'text',
        'computation'  => $computation,
        'massiveaction'=> false,
        'nosearch'     => true,
        'nodisplay'    => false,
    ]];
}
