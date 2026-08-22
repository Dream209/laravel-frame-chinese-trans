<?php
/**
 * Facade，flare
 */

return [
    /*
    |
    |--------------------------------------------------------------------------
    | Flare API key		闪光API键
    |--------------------------------------------------------------------------
    |
    | Specify Flare's API key below to enable error reporting to the service.
	| 请指定在下面的Flare的API键,以使错误报告到服务。
    |
    | More info: https://flareapp.io/docs/general/projects
    |
    */

    'key' => env('FLARE_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Reporting Options		报告选项
    |--------------------------------------------------------------------------
    |
    | These options determine which information will be transmitted to Flare.
	| 这些选项决定了哪些信息将传送到闪光。
    |
    */

    'reporting' => [
        'anonymize_ips' => true,
        'collect_git_information' => false,
        'report_queries' => true,
        'maximum_number_of_collected_queries' => 200,
        'report_query_bindings' => true,
        'report_view_data' => true,
        'grouping_type' => null,
        'report_logs' => true,
        'maximum_number_of_collected_logs' => 200,
        'censor_request_body_fields' => ['password'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reporting Log statements		报告日志语句
    |--------------------------------------------------------------------------
    |
    | If this setting is `false` log statements won't be sent as events to Flare,
    | no matter which error level you specified in the Flare log channel.
	| 如果此设置是“假”日志语句,则不会被发送为事件,无论在耀斑日志通道中指定的错误级别。
    |
    */

    'send_logs_as_events' => true,

    /*
    |--------------------------------------------------------------------------
    | Censor request body fields	审查请求主体文件
    |--------------------------------------------------------------------------
    |
    | These fields will be censored from your request when sent to Flare.
	| 这些字段将在发送时从您的请求中审查
    |
    */

    'censor_request_body_fields' => ['password'],
];
