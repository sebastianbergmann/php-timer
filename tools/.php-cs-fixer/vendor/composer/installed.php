<?php return array(
    'root' => array(
        'name' => '__root__',
        'pretty_version' => '8.0.x-dev',
        'version' => '8.0.9999999.9999999-dev',
        'reference' => 'abc2755d6ba4d61b44af8167ce1ef60a8864c111',
        'type' => 'library',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        '__root__' => array(
            'pretty_version' => '8.0.x-dev',
            'version' => '8.0.9999999.9999999-dev',
            'reference' => 'abc2755d6ba4d61b44af8167ce1ef60a8864c111',
            'type' => 'library',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'friendsofphp/php-cs-fixer' => array(
            'dev_requirement' => true,
            'replaced' => array(
                0 => 'v3.96.3',
            ),
        ),
        'php-cs-fixer/shim' => array(
            'pretty_version' => 'v3.96.3',
            'version' => '3.96.3.0',
            'reference' => '62ab62588dfb36531b546047bcc62179bf158d82',
            'type' => 'application',
            'install_path' => __DIR__ . '/../php-cs-fixer/shim',
            'aliases' => array(),
            'dev_requirement' => true,
        ),
    ),
);
