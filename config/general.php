<?php
/**
 * General Configuration
 *
 * All of your system's general configuration settings go in here. You can see a
 * list of the available settings in vendor/craftcms/cms/src/config/GeneralConfig.php.
 *
 * @see \craft\config\GeneralConfig
 */

use craft\helpers\App;

return [
    // Global settings
    '*' => [
        // back-end
        'allowAdminChanges' => false,
        'allowUpdates' => false,
        'usePathInfo' => true,
        'enableGql' => false,

        // user sessions
        'phpSessionName' => App::env('CRAFT_APP_ID') . 'CraftSessionId',
        'csrfTokenName' => App::env('CRAFT_APP_ID') . '_CSRF',
        'rememberedUserSessionDuration' => 'P2W', // with "Keep me signed in"
        'userSessionDuration' => 'PT3H', // inactivity timeout
        'requireMatchingUserAgentForSession' => true,
        'elevatedSessionDuration' => 'PT5M', // re-auth window for sensitive CP actions

        // login hardening (brute-force protection)
        'maxInvalidLogins' => 3, // lock account after this many failed attempts…
        'invalidLoginWindowDuration' => 'PT1H', // …within this window
        'cooldownDuration' => 'PT15M', // how long a locked account stays locked
        'preventUserEnumeration' => true, // don't reveal whether a username/email exists
        'storeUserIps' => true, // record last login IP for auditing attempts

        // control panel
        'cpTrigger' => 'edit',
        'timezone' => 'Asia/Kolkata',
        'defaultWeekStartDay' => '1',
        'defaultCpLanguage' => 'en-GB',
        'defaultCpLocale' => 'en-IN',
        'baseCpUrl' => App::env('PRIMARY_SITE_URL'),
        'defaultSearchTermOptions' => [
            'subLeft' => true,
            'subRight' => true,
        ],

        // front-end
        'omitScriptNameInUrls' => true,
        'disallowRobots' => true,
        'sendPoweredByHeader' => false,
        'loginPath' => false,
        'logoutPath' => false,
        'convertFilenamesToAscii' => true,
        'defaultImageQuality' => 80,
        'defaultTemplateExtensions' => ['twig'],
        'errorTemplatePrefix' => '_errors/',
        'pageTrigger' => 'page/',

        // content
        'maxRevisions' => 50,
        'maxUploadFileSize' => '100M',

        // performance
        'cacheDuration' => 'P1Y', // 1 year

        'aliases' => [
            '@web' => App::env('PRIMARY_SITE_URL'),
            '@webroot' => dirname(__DIR__) . '/web',
            '@assetBaseUrl' => App::env('CDN_BASE_URL') ?: '@web',
            '@assetBasePath' => App::env('CDN_BASE_PATH') ?: '@webroot',
            '@contentBasePath' =>
                App::env('CONTENT_BASE_PATH') ?: '@root/content',
            '@icons' => '@webroot/img/icons',
        ],
    ],

    // Dev environment
    'dev' => [
        'devMode' => true,
        'cacheDuration' => 'P5M', // 5 minutes
        'enableTemplateCaching' => false,
        'requireMatchingUserAgentForSession' => false,
        'rememberedUserSessionDuration' => 'P1M',
        'userSessionDuration' => 'P1M',
        'disable2fa' => true,
        'allowAdminChanges' => true,
        'allowUpdates' => true,
        'maxBackups' => false,
    ],

    // Staging environment
    'staging' => [
        'devMode' => false,
        'disable2fa' => true,
        'disabledPlugins' => ['cp-field-inspect'],
    ],

    // Production environment
    'production' => [
        'devMode' => false,
        'disallowRobots' => false,
        'disabledPlugins' => ['cp-field-inspect', 'environment-label'],
        'runQueueAutomatically' => false,
        'ipHeaders' => [], // ignore IP spoofing via headers (needs set_real_ip_from via CF)
    ],
];
