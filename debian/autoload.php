<?php

/**
 * Debian autoloader for abraflexi-changes-processor
 */

require_once '/usr/share/php/Ease/autoload.php';
require_once '/usr/share/php/EaseHtml/autoload.php';
require_once '/usr/share/php/AbraFlexi/autoload.php';
require_once '/usr/share/php/AbraFlexiBricks/autoload.php';
require_once '/usr/share/php/EaseFluentPDO/autoload.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'AbraFlexi\\Processor\\';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $file = '/usr/lib/abraflexi-changes-processor/Processor/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
