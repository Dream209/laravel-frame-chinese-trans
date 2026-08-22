<?php
/**
 * Laravel，Sanctum，Sanctum
 */

use Laravel\Sanctum\Sanctum;

return [

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains	有状态的域
    |--------------------------------------------------------------------------
    |
    | Requests from the following domains / hosts will receive stateful API
    | authentication cookies. Typically, these should include your local
    | and production domains which access your API via a frontend SPA.
	| 来自以下域名/主机的请求将收到有状态的 API 认证 Cookie。
	| 通常，这些应包括通过前端单页应用访问您API的本地和生产域名。
    |
    */

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort()
    ))),

    /*
    |--------------------------------------------------------------------------
    | Sanctum Guards	密室警卫
    |--------------------------------------------------------------------------
    |
    | This array contains the authentication guards that will be checked when
    | Sanctum is trying to authenticate a request. If none of these guards
    | are able to authenticate the request, Sanctum will use the bearer
    | token that's present on an incoming request for authentication.
	| 该数组包含在 Sanctum 尝试对请求进行身份验证时将被检查的身份验证守卫。
	| 如果这些守卫都无法验证请求，Sanctum 将使用传入请求中包含的承载令牌进行身份验证。
    |
    */

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Expiration Minutes	过期分钟
    |--------------------------------------------------------------------------
    |
    | This value controls the number of minutes until an issued token will be
    | considered expired. If this value is null, personal access tokens do
    | not expire. This won't tweak the lifetime of first-party sessions.
	| 该值控制了已发放令牌在被视为过期前的分钟数。
	| 如果此值为 null，则个人访问令牌不会过期。这不会影响第一方会话的生命周期。
    |
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Sanctum Middleware	密室的中间件
    |--------------------------------------------------------------------------
    |
    | When authenticating your first-party SPA with Sanctum you may need to
    | customize some of the middleware Sanctum uses while processing the
    | request. You may change the middleware listed below as required.
	| 在使用 Sanctum 认证您的第一方 SPA 时，您可能需要自定义 Sanctum 在处理请求过程中使用的部分中间件。
	| 您可以根据需要修改下方列出的中间件。
    |
    */

    'middleware' => [
        'verify_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
        'encrypt_cookies' => App\Http\Middleware\EncryptCookies::class,
    ],

];
