<?php

return [
    'default' => 'default',

    'documentations' => [
        'default' => [
            'api' => [
                'title' => env('APP_NAME', 'Laravel API') . ' - Docs', // ← changed
            ],

            'routes' => [
                // URL UI Swagger
                'api' => 'api/documentation', // ← make sure konsisten dengan web.php redirect /docs jika mau
            ],

            'paths' => [
                // Aset UI
                'use_absolute_path'     => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),
                'swagger_ui_assets_path'=> env('L5_SWAGGER_UI_ASSETS_PATH', 'vendor/swagger-api/swagger-ui/dist/'),

                // Nama file dokumen
                'docs_json' => 'api-docs.json',
                'docs_yaml' => 'api-docs.yaml',

                // UI pakai json/yaml
                'format_to_use_for_docs' => env('L5_FORMAT_TO_USE_FOR_DOCS', 'json'),

                // Folder yang discan anotasi OpenAPI
                'annotations' => [
                    base_path('app'),     // ← changed: scan app/*
                    base_path('routes'),  // ← changed: scan routes/* (boleh ditambah jika kamu anotasi di routes)
                ],
            ],
        ],
    ],

    'defaults' => [
        'routes' => [
            // endpoint JSON hasil scan
            'docs'            => 'docs',
            'oauth2_callback' => 'api/oauth2-callback',

            // Middleware untuk akses UI/asset/docs
            'middleware' => [
                'api'             => ['block.swagger'],
                'asset'           => ['block.swagger'],
                'docs'            => ['block.swagger'],
                'oauth2_callback' => ['block.swagger'],
            ],

            'group_options' => [],
        ],

        'paths' => [
            // Lokasi simpan hasil scan
            'docs'  => storage_path('api-docs'),
            'views' => base_path('resources/views/vendor/l5-swagger'),

            // Base path API (prefix semua path di dokumen)
            'base'  => env('L5_SWAGGER_BASE_PATH', '/api'), // ← changed: set default /api
            'excludes' => [],
        ],

        'scanOptions' => [
            'default_processors_configuration' => [
                // kosongkan kecuali kamu butuh processor custom
            ],
            'analyser' => null,
            'analysis' => null,
            'processors' => [
                // contoh: new \App\SwaggerProcessors\SchemaQueryParameter(),
            ],
            'pattern' => null,
            'exclude' => [
                // bisa exclude folder test atau vendor bila perlu
                // base_path('vendor'),
            ],
            'open_api_spec_version' => env('L5_SWAGGER_OPEN_API_SPEC_VERSION', \L5Swagger\Generator::OPEN_API_DEFAULT_SPEC_VERSION),
        ],

        // ===== Security (Sanctum Bearer) =====
        'securityDefinitions' => [
            'securitySchemes' => [
                // Definisikan skema Bearer untuk Sanctum
                'sanctum' => [ // ← changed: aktifkan sanctum
                    'type'        => 'apiKey',
                    'description' => 'Masukkan token dengan format: Bearer <token>',
                    'name'        => 'Authorization', // header
                    'in'          => 'header',
                ],
            ],
            'security' => [
                // Terapkan default security untuk semua endpoint (bisa override di anotasi)
                [
                    'sanctum' => [], // ← changed
                ],
            ],
        ],

        // Generate ulang otomatis saat DEV
        'generate_always'     => env('L5_SWAGGER_GENERATE_ALWAYS', false), // ← set true di DEV, false di PROD
        'generate_yaml_copy'  => env('L5_SWAGGER_GENERATE_YAML_COPY', false),

        // Proxy/validator/opsi UI
        'proxy'         => false,
        'additional_config_url' => null,
        'operations_sort'       => env('L5_SWAGGER_OPERATIONS_SORT', null),
        'validator_url'         => null,

        'ui' => [
            'display' => [
                'dark_mode'    => env('L5_SWAGGER_UI_DARK_MODE', false),
                'doc_expansion'=> env('L5_SWAGGER_UI_DOC_EXPANSION', 'none'), // list|full|none
                'filter'       => env('L5_SWAGGER_UI_FILTERS', true),
            ],
            'authorization' => [
                'persist_authorization' => env('L5_SWAGGER_UI_PERSIST_AUTHORIZATION', false),
                'oauth2' => [
                    'use_pkce_with_authorization_code_grant' => false,
                ],
            ],
        ],

        'constants' => [
            'L5_SWAGGER_CONST_HOST' => env('L5_SWAGGER_CONST_HOST', config('app.url', 'http://localhost')),
        ],
    ],
];
