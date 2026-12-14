# Computer Summary

GLPI plugin that adds one **Hardware configuration** Search Option to the **Computers** search/list view. It reads the current model, CPU, RAM modules and storage devices directly from GLPI inventory tables. It does not alter GLPI core files or OCS Inventory NG.

## Target

- GLPI 10.0.x (developed against 10.0.28)
- PHP 7.4+
- MariaDB/MySQL tables from a standard GLPI installation

## Display

The Search Option produces a multiline summary:

- Computer model
- CPU designation and frequency (MHz converted to GHz)
- RAM module count, size, frequency and memory type when present
- HDD and SSD capacity in MiB

Storage classification is intentionally conservative: names/comments containing `SSD`, `NVME`, or `SOLID STATE` are shown as SSD; other drive records are shown as HDD. This is a label heuristic, not a hardware-interface detection.

## Install

1. Copy the `computersummary` directory into `<GLPI_ROOT>/plugins/`.
2. In GLPI, open **Setup → Plugins** and install/enable **Computer Summary**.
3. Open **Assets → Computers** and add **Hardware configuration** through the search/list display preferences.

No database migration is required.

## Notes and limitations

- The option is registered only for the `Computer` item type.
- The option ID is `9001`. GLPI plugins share the Search Option ID namespace for an item type; if another enabled plugin uses the same ID, change this ID and retest.
- SQL uses correlated subqueries to avoid multiplying Computer rows when a computer has multiple components.
- The summary is computed when the Computers search is rendered. On large inventories, measure list-load time before enabling it by default for all users.
- Memory type is read from the memory catalogue; it is omitted when the inventory has no type.
- HDD/SSD classification relies on the catalogue designation/comment. If the model name does not identify SSD/NVMe, it will be classified as HDD until the catalogue record is corrected.

## License

GPL-3.0-or-later. See `LICENSE`.
