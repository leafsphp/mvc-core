<?php

namespace Leaf;

/**
 * Leaf MVC Core
 * ----------
 * Base class for configuring core methods
 */
class Core
{
    protected static $paths;

    protected static $mode = 'web';

    /**
     * Return application paths
     * @return array
     */
    public static function paths(): array
    {
        return static::$paths;
    }

    /**
     * Setup MVC application based on config
     */
    public static function loadApplicationConfig()
    {
        static::loadConfig();

        \Leaf\Database::initDb();

        if (storage()->exists(LibPath())) {
            static::loadLibs();
        }

        if (php_sapi_name() !== 'cli') {
            if (class_exists('Leaf\Vite')) {
                \Leaf\Vite::config('assets', PublicPath('build'));
                \Leaf\Vite::config('build', 'public/build');
                \Leaf\Vite::config('hotFile', 'public/hot');
            }

            if (storage()->exists('app/index.php')) {
                require 'app/index.php';
            }
        }
    }

    /**
     * Load all config files defined in the config folder
     */
    protected static function loadConfig()
    {
        static::$paths = PathsConfig();

        $config = [
            'app' => [
                'app.down' => _env('APP_DOWN', false),
                'debug' => _env('APP_DEBUG', true),
                'log.dir' => 'storage/logs/',
                'log.enabled' => _env('APP_LOG_ENABLED', true),
                'log.file' => 'app.log',
                'log.open' => false,
                'log.writer' => null,
                'mode' => _env('APP_ENV', 'development'),
                'views.path' => ViewsPath(null, false),
                'views.cachePath' => StoragePath('framework/views')
            ],
            'database' => [
                'default' => _env('DB_CONNECTION', 'mysql'),
                'connections' => [
                    'sqlite' => [
                        'driver' => 'sqlite',
                        'url' => _env('DATABASE_URL'),
                        'database' => _env('DB_DATABASE', AppPaths('databaseStorage') . '/database.sqlite'),
                        'prefix' => '',
                        'foreign_key_constraints' => _env('DB_FOREIGN_KEYS', true),
                    ],
                    'mysql' => [
                        'driver' => 'mysql',
                        'url' => _env('DATABASE_URL'),
                        'host' => _env('DB_HOST', '127.0.0.1'),
                        'port' => _env('DB_PORT', '3306'),
                        'database' => _env('DB_DATABASE', 'forge'),
                        'username' => _env('DB_USERNAME', 'forge'),
                        'password' => _env('DB_PASSWORD', ''),
                        'unix_socket' => _env('DB_SOCKET', ''),
                        'charset' => _env('DB_CHARSET', 'utf8mb4'),
                        'collation' => _env('DB_COLLATION', 'utf8mb4_unicode_ci'),
                        'prefix' => '',
                        'prefix_indexes' => true,
                        'strict' => true,
                        'engine' => null,
                        'options' => extension_loaded('pdo_mysql') ? array_filter([
                            (\PHP_VERSION_ID >= 80400 ? \Pdo\Mysql::ATTR_SSL_CA : \PDO::MYSQL_ATTR_SSL_CA) => _env('MYSQL_ATTR_SSL_CA'),
                        ]) : [],
                    ],
                    'pgsql' => [
                        'driver' => 'pgsql',
                        'url' => _env('DATABASE_URL'),
                        'host' => _env('DB_HOST', '127.0.0.1'),
                        'port' => _env('DB_PORT', '5432'),
                        'database' => _env('DB_DATABASE', 'forge'),
                        'username' => _env('DB_USERNAME', 'forge'),
                        'password' => _env('DB_PASSWORD', ''),
                        'charset' => _env('DB_CHARSET', 'utf8'),
                        'prefix' => '',
                        'prefix_indexes' => true,
                        'schema' => 'public',
                        'sslmode' => 'prefer',
                    ],
                    'sqlsrv' => [
                        'driver' => 'sqlsrv',
                        'url' => _env('DATABASE_URL'),
                        'host' => _env('DB_HOST', 'localhost'),
                        'port' => _env('DB_PORT', '1433'),
                        'database' => _env('DB_DATABASE', 'forge'),
                        'username' => _env('DB_USERNAME', 'forge'),
                        'password' => _env('DB_PASSWORD', ''),
                        'charset' => _env('DB_CHARSET', 'utf8'),
                        'prefix' => '',
                        'prefix_indexes' => true,
                    ],
                ],
            ],
            'view' => [
                'viewEngine' => \Leaf\Blade::class,
                'config' => function ($engine, $viewConfig) {
                    $engine->configure($viewConfig['views'], $viewConfig['cache']);
                },
                'render' => null,
                'extend' => null,
            ],
        ];

        if (storage()->exists($configPath = static::$paths['config'])) {
            foreach (glob("$configPath/*.php") as $configFile) {
                $config[basename($configFile, '.php')] = require $configFile;
            }
        }

        if (class_exists('Leaf\Log')) {
            $config['app'] = array_merge($config['app'] ?? [], [
                'log.open' => true,
                'log.level' => Log::DEBUG,
            ]);
        }

        app()->config($config['app']);

        if (class_exists('Leaf\Redis')) {
            $config['redis'] = array_merge([
                'port' => _env('REDIS_PORT', 6379),
                'scheme' => 'tcp',
                'password' => _env('REDIS_PASSWORD', null),
                'host' => _env('REDIS_HOST', '127.0.0.1'),
                'session' => _env('REDIS_SESSION', false),
                'session.savePath' => null,
                'session.saveOptions' => [],
                'connection.timeout' => 0.0,
                'connection.reserved' => null,
                'connection.retryInterval' => 0,
                'connection.readTimeout' => 0.0,
            ], $config['redis'] ?? []);

            redis()->connect($config['redis']);
        }

        if (class_exists('Leaf\Lingo')) {
            $config['lingo'] = array_merge([
                'locales.default' => _env('APP_LOCALE', 'en'),
                'locales.path' => _env('LOCALES_PATH', AppPaths('locales')),
                'locales.strategy' => _env('LOCALES_STRATEGY', 'router'),
                'locales.cacheKey' => _env('LOCALES_CACHE_KEY', '__lingo.locale__'),
                'locales.customStrategy' => null,
            ], $config['lingo'] ?? []);

            lingo()->create($config['lingo']);
        }

        // view engines are template dependencies, not core ones — API apps
        // (or consoles booting without blade installed) skip views gracefully
        if ($config['view']['viewEngine'] && class_exists($config['view']['viewEngine'])) {
            Config::attachView($config['view']['viewEngine'], 'template');

            if ($config['view']['config']) {
                call_user_func_array($config['view']['config'], [
                    app()->template(),
                    [
                        'views' => $config['app']['views.path'],
                        'cache' => $config['app']['views.cachePath'],
                    ]
                ]);
            } elseif (method_exists(app()->template(), 'configure')) {
                app()->template()->configure([
                    'views' => $config['app']['views.path'],
                    'cache' => $config['app']['views.cachePath'],
                ]);
            }

            if (is_callable($config['view']['extend'])) {
                call_user_func($config['view']['extend'], app()->template());
            }
        }

        if (class_exists('Leaf\Auth')) {
            $config['auth'] = array_merge([
                'db.table' => _env('AUTH_DB_TABLE', 'users'),
                'id.key' => _env('AUTH_DB_ID', 'id'),
                'timestamps' => _env('AUTH_TIMESTAMPS', true),
                'timestamps.format' => _env('AUTH_TIMESTAMPS_FORMAT', 'YYYY-MM-DD HH:mm:ss'),
                'unique' => ['email'],
                'hidden' => ['field.id', 'field.password'],
                'session' => _env('AUTH_SESSION', true),
                'session.lifetime' => 60 * 60 * 24,
                'session.cookie' => ['secure' => false, 'httponly' => true, 'samesite' => 'lax'],
                'token.lifetime' => 60 * 60 * 24 * 365,
                'token.secret' => _env('AUTH_TOKEN_SECRET', _env('APP_KEY', 'base64:5+MvnTq3h89dgFy28oI3OVdojigEGFnyTznObOmfT0A=')),
                'messages.loginParamsError' => 'Incorrect credentials!',
                'messages.loginPasswordError' => 'Password is incorrect!',
                'password.key' => 'password',
                'password.encode' => function ($password) {
                    return \Leaf\Helpers\Password::hash($password);
                },
                'password.verify' => function ($password, $hashedPassword) {
                    return \Leaf\Helpers\Password::verify($password, $hashedPassword);
                },
            ], $config['auth'] ?? []);

            auth()->config($config['auth']);
        }

        if (class_exists('Leaf\Http\Cors')) {
            $config['cors'] = array_merge([
                'origin' => _env('CORS_ALLOWED_ORIGINS', '*'),
                'methods' => _env('CORS_ALLOWED_METHODS', 'GET,HEAD,PUT,PATCH,POST,DELETE'),
                'allowedHeaders' => _env('CORS_ALLOWED_HEADERS', '*'),
                'exposedHeaders' => _env('CORS_EXPOSED_HEADERS', ''),
                'credentials' => false,
                'maxAge' => null,
                'preflightContinue' => false,
                'optionsSuccessStatus' => 204,
            ], $config['cors'] ?? []);

            if (php_sapi_name() !== 'cli') {
                app()->cors($config['cors']);
            }
        }

        if (class_exists('Leaf\Anchor\CSRF')) {
            $config['csrf'] = array_merge([
                // no secret here on purpose: the csrf module derives a
                // per-app secret from APP_KEY when none is configured,
                // and mixes in a context string rather than using the
                // raw key that auth tokens already depend on
                'secretKey' => 'X-Leaf-CSRF-Token',
                'except' => [],
                'methods' => ['POST', 'PUT', 'PATCH', 'DELETE'],
                'messages.tokenNotFound' => 'Token not found.',
                'messages.tokenInvalid' => 'Invalid token.',
                'onError' => null,
            ], $config['csrf'] ?? []);

            $csrfEnabled = (
                $config['csrf'] &&
                ($config['auth']['session'] ?? false)
            );

            if (($config['csrf']['enabled'] ?? null) !== null) {
                $csrfEnabled = $config['csrf']['enabled'];
            }

            if ($csrfEnabled && php_sapi_name() !== 'cli') {
                app()->csrf($config['csrf']);
            }
        }

        if (class_exists('Leaf\Mail')) {
            $config['mail'] = array_merge([
                'host' => _env('MAIL_HOST', 'smtp.mailtrap.io'),
                'port' => _env('MAIL_PORT', 2525),
                'keepAlive' => true,
                'debug' => _env('MAIL_DEBUG', 'SERVER'),
                'security' => _env('MAIL_ENCRYPTION', 'STARTTLS'),
                'auth' => [
                    'username' => _env('MAIL_USERNAME'),
                    'password' => _env('MAIL_PASSWORD'),
                ],
                'defaults' => [
                    'senderName' => _env('MAIL_SENDER_NAME'),
                    'senderEmail' => _env('MAIL_SENDER_EMAIL'),
                    'replyToName' => _env('MAIL_REPLY_TO_NAME'),
                    'replyToEmail' => _env('MAIL_REPLY_TO_EMAIL'),
                ],
            ], $config['mail'] ?? []);

            mailer()->connect($config['mail']);
        }

        if (class_exists('Leaf\Queue')) {
            $config['queue'] = array_merge([
                'default' => _env('QUEUE_CONNECTION', 'database'),
                'connections' => [
                    'redis' => [
                        'driver' => 'redis',
                        'connection' => _env('REDIS_QUEUE_CONNECTION', 'default'),
                        'table' => _env('REDIS_QUEUE', 'leaf_php_jobs'),
                        'schedules.table' => _env('REDIS_QUEUE_SCHEDULES_TABLE', 'leaf_php_schedules'),
                    ],
                    'database' => [
                        'driver' => 'database',
                        'connection' => _env('DB_QUEUE_CONNECTION', 'default'),
                        'table' => _env('DB_QUEUE_TABLE', 'leaf_php_jobs'),
                        'schedules.table' => _env('DB_QUEUE_SCHEDULES_TABLE', 'leaf_php_schedules'),
                    ],
                ],
            ], $config['queue'] ?? []);
        }

        // the installed provider is the default, so an app with one
        // provider needs no BILLING_PROVIDER
        $billingProviders = array_keys(array_filter([
            'stripe' => class_exists('Leaf\Billing\Stripe'),
            'paystack' => class_exists('Leaf\Billing\PayStack'),
            'paddle' => class_exists('Leaf\Billing\Paddle'),
            'seev' => class_exists('Leaf\Billing\Seev'),
        ]));

        if ($billingProviders || class_exists('Leaf\Billing\LemonSqueezy')) {
            $config['billing'] = array_merge([
                'default' => _env('BILLING_PROVIDER', $billingProviders[0] ?? 'stripe'),
                'connections' => [
                    'stripe' => [
                        'driver' => 'stripe',
                        'secrets.apiKey' => _env('STRIPE_API_KEY'),
                        'secrets.publishableKey' => _env('STRIPE_PUBLISHABLE_KEY'),
                        'secrets.webhook' => _env('STRIPE_WEBHOOK_SECRET'),
                        'version' => _env('STRIPE_API_VERSION', '2023-10-16'),
                        'currency' => [
                            'name' => _env('STRIPE_CURRENCY', 'usd'),
                            'symbol' => _env('STRIPE_CURRENCY_SYMBOL', '$'),
                            'display' => _env('STRIPE_CURRENCY_DISPLAY', 'USD'),
                            'locale' => _env('STRIPE_CURRENCY_LOCALE', 'en_US'),
                        ],
                    ],
                    'paystack' => [
                        'driver' => 'paystack',
                        'secrets.apiKey' => _env('PAYSTACK_API_KEY'),
                        'secrets.publishableKey' => _env('PAYSTACK_PUBLISHABLE_KEY'),
                        'secrets.webhook' => _env('PAYSTACK_WEBHOOK_SECRET'),
                        'version' => _env('PAYSTACK_API_VERSION', null),
                        'currency' => [
                            'name' => _env('PAYSTACK_CURRENCY', 'ngn'),
                            'symbol' => _env('PAYSTACK_CURRENCY_SYMBOL', '₦'),
                            'display' => _env('PAYSTACK_CURRENCY_DISPLAY', 'NGN'),
                            'locale' => _env('PAYSTACK_CURRENCY_LOCALE', 'en_US'),
                        ],
                    ],
                    'paddle' => [
                        'driver' => 'paddle',
                        'secrets.apiKey' => _env('PADDLE_API_KEY'),
                        'secrets.clientToken' => _env('PADDLE_CLIENT_TOKEN'),
                        'secrets.webhook' => _env('PADDLE_WEBHOOK_SECRET'),
                        'version' => _env('PADDLE_API_VERSION', 1),
                        'currency' => [
                            'name' => _env('PADDLE_CURRENCY', 'usd'),
                            'symbol' => _env('PADDLE_CURRENCY_SYMBOL', '$'),
                            'display' => _env('PADDLE_CURRENCY_DISPLAY', 'USD'),
                            'locale' => _env('PADDLE_CURRENCY_LOCALE', 'en_US'),
                        ],
                    ],
                    'seev' => [
                        'driver' => 'seev',
                        'secrets.secretKey' => _env('SEEV_SECRET_KEY'),
                        'secrets.webhook' => _env('SEEV_WEBHOOK_SECRET'),
                        'organization' => _env('SEEV_ORGANIZATION_ID'),
                        'currency' => [
                            'name' => 'ghs',
                            'symbol' => _env('SEEV_CURRENCY_SYMBOL', 'GH₵'),
                            'display' => _env('SEEV_CURRENCY_DISPLAY', 'GHS'),
                            'locale' => _env('SEEV_CURRENCY_LOCALE', 'en_GH'),
                        ],
                    ],
                ],
                'urls' => [
                    'success' => _env('BILLING_SUCCESS_URL', '/billing/callback'),
                    'cancel' => _env('BILLING_CANCEL_URL', '/billing/callback'),
                    'checkout' => _env('BILLING_CHECKOUT_URL', '/billing/checkout'),
                ],
                'tiers' => []
            ], $config['billing'] ?? []);

            billing($config['billing']);
        }

        if (class_exists('Leaf\FS\Bucket')) {
            $config['storage'] = array_merge([
                'default' => _env('FS_CONNECTION', 's3'),
                'connections' => [
                    's3' => [
                        'driver' => 's3',
                        'key' => _env('AWS_ACCESS_KEY_ID'),
                        'secret' => _env('AWS_SECRET_ACCESS_KEY'),
                        'region' => _env('AWS_DEFAULT_REGION'),
                        'bucket' => _env('AWS_BUCKET'),
                        'url' => _env('AWS_URL'),
                        'use_path_style_endpoint' => _env('AWS_USE_PATH_STYLE_ENDPOINT', false),
                        'endpoint' => _env('AWS_ENDPOINT'),
                    ],
                ],
                'links' => [
                    PublicPath('storage') => StoragePath('app/public'),
                ],
            ], $config['mail'] ?? []);

            storage()->connections(
                $config['storage']['connections'],
                $config['storage']['default']
            );
        }

        Config::set('mvc.config', $config);
    }

    /**
     * Load user defined libs
     */
    public static function loadLibs()
    {
        $libPath = static::$paths['lib'];
        $libFiles = glob("$libPath/*.php");

        foreach ($libFiles as $libFile) {
            require $libFile;
        }
    }

    /**
     * Set mode for Leaf MVC: API or Web
     */
    public static function mode(?string $mode = null)
    {
        if ($mode === null) {
            return static::$mode;
        }

        static::$mode = $mode;
    }

    /**
     * Load Aloe console and user defined commands
     */
    public static function loadConsole($externalCommands = [])
    {
        try {
            static::loadApplicationConfig();

            \Leaf\Database::connect();

            $console = sprout()->createApp([
                'name' => '<comment> _                __   __  ____     ______
| |    ___  __ _ / _| |  \/  \ \   / / ___|
| |   / _ \/ _` | |_  | |\/| |\ \ / / |
| |__|  __/ (_| |  _| | |  | | \ V /| |___
|_____\___|\__,_|_|   |_|  |_|  \_/  \____| by Leaf PHP</comment>',
                'version' => 'v5.0',
            ]);

            $console->register([
                // Random Commands
                \Leaf\Commands\AppDownCommand::class,
                \Leaf\Commands\AppUpCommand::class,
                \Leaf\Commands\InteractCommand::class,
                \Leaf\Commands\ServeCommand::class,
                \Leaf\Commands\InstallCommand::class,
                \Leaf\Commands\ContextCommand::class,
                \Leaf\Commands\GuardCommand::class,

                // Aloe Commands
                \Leaf\Commands\DevToolsCommand::class,
                \Leaf\Commands\KeyGenerateCommand::class,

                // config commands
                \Leaf\Commands\ConfigLibCommand::class,
                \Leaf\Commands\ConfigPublishCommand::class,

                // Env Commands
                \Leaf\Commands\EnvGenerateCommand::class,
                \Leaf\Commands\EnvSetCommand::class,

                // Delete Commands
                \Leaf\Commands\DeleteControllerCommand::class,

                // Generate Commands
                \Leaf\Commands\GenerateControllerCommand::class,
                \Leaf\Commands\GenerateHelperCommand::class,
                \Leaf\Commands\GenerateMailerCommand::class,
                \Leaf\Commands\GenerateMiddlewareCommand::class,
                \Leaf\Commands\GenerateTemplateCommand::class,
                \Leaf\Commands\GenerateRouteCommand::class,

                // View commands
                \Leaf\Commands\ViewBuildCommand::class,
                \Leaf\Commands\ViewDevCommand::class,
                \Leaf\Commands\ViewInstallCommand::class,

                // Symbolic link command
                \Leaf\Commands\LinkCommand::class,

                // Scaffold Commands
                \Leaf\Commands\ScaffoldAuthCommand::class,
                \Leaf\Commands\ScaffoldMailCommand::class,
                \Leaf\Commands\ScaffoldLandingPageCommand::class,
                \Leaf\Commands\ScaffoldWaitlistCommand::class,
                \Leaf\Commands\ScaffoldShadcnCommand::class,
                \Leaf\Commands\ScaffoldAiCommand::class,
                \Leaf\Commands\ScaffoldBlogCommand::class,
                \Leaf\Commands\ScaffoldContactCommand::class,
                \Leaf\Commands\ScaffoldLegalCommand::class,
            ]);

            if (\Leaf\FS\Directory::exists(static::$paths['commands'])) {
                $consolePath = static::$paths['commands'];
                $consoleFiles = glob("$consolePath/*.php");

                foreach ($consoleFiles as $consoleFile) {
                    $commandName = basename($consoleFile, '.php');

                    $console->register(
                        "App\\Console\\$commandName",
                    );
                }
            }

            if (class_exists('\Leaf\Queue')) {
                $externalCommands[] = \Leaf\Queue::commands();
            }

            if (class_exists('\Leaf\Billing')) {
                $externalCommands[] = \Leaf\Billing::commands();
            }

            if (class_exists('\Leaf\Sprout\Seedling')) {
                $externalCommands[] = \Leaf\Sprout\Seedling::commands();
            }

            if (class_exists('\Leaf\Schema')) {
                $externalCommands[] = \Leaf\Commands\DatabaseCommands::commands();
            }

            if (class_exists('\Leaf\Shop\Core')) {
                $externalCommands[] = \Leaf\Shop\Core::commands();
            }

            foreach ($externalCommands as $command) {
                $console->register($command);
            }

            $console->on('command.notFound', function ($event) {
                $commandName = $event->getData()['commandName'] ?? '';
                $globalCommands = ['create', 'uninstall', 'up', 'deploy', 'update', 'test'];

                echo "Command not found: $commandName\n";

                if (in_array($commandName, $globalCommands, true)) {
                    echo "\n`$commandName` is a global Leaf CLI command, not a project command.\n";
                    echo "Try:  leaf $commandName (without the `php` prefix)\n";
                    echo "No global CLI? Install it with: composer global require leafs/cli\n";
                }

                $event->setExitCode(1);
            });

            exit((int) ($console->run(false) ?? 0));
        } catch (\Throwable $th) {
            echo "\n------------------------\n\nLeaf MVC ";
            echo \Leaf\Crash\Report::from($th)->toText();

            exit(1);
        }
    }

    /**
     * Load and force-load application env into app context
     * @param string|null $directory Application root directory, the current directory if not given
     * @return void
     */
    public static function loadApplicationEnv(?string $directory = null)
    {
        $directory ??= getcwd();

        \Dotenv\Dotenv::createUnsafeImmutable($directory)->safeLoad();

        if (($_ENV['APP_ENV'] ?? getenv('APP_ENV')) !== 'production') {
            foreach ($_ENV as $key => $value) {
                putenv(assignment: $key);
                unset($_ENV[$key], $_SERVER[$key]);
            }

            \Dotenv\Dotenv::createUnsafeImmutable($directory)->load();
        }
    }

    /**
     * Load all application routes and run the application
     * @return void
     */
    public static function runApplication()
    {
        // trick process into setting Leaf up for errors, sessions, etc
        app();

        try {
            static::loadApplicationConfig();

            // in debug mode, stop on app code that rebuilds what Leaf ships
            // (raw PDO, hand-rolled cookies and sessions, request superglobals)
            \Leaf\Guard::enforce((string) realpath(dirname(static::$paths['controllers'])));

            $routePath = static::$paths['routes'];
            $routeFiles = glob("$routePath/*.php");

            app()->setNamespace('\App\Controllers');

            require "$routePath/index.php";

            foreach ($routeFiles as $routeFile) {
                if (basename($routeFile) === 'index.php') {
                    continue;
                }

                if (strpos(basename($routeFile), '_') !== 0) {
                    continue;
                }

                require $routeFile;
            }

            if (class_exists('\Craftly\Core')) {
                \Craftly\Core::setup();
            }

            if (class_exists('\Leaf\Shop\Core')) {
                \Leaf\Shop\Core::setup();
            }

            if (class_exists('\Leaf\Sitemap')) {
                sitemap()->init();
            }

            app()->run();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
