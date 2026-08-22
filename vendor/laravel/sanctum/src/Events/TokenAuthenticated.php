<?php
/**
 * Laravel，Sanctum，事件，令牌验证
 */

namespace Laravel\Sanctum\Events;

class TokenAuthenticated
{
    /**
     * The personal access token that was authenticated.
	 * 经过身份验证的个人访问令牌
     *
     * @var \Laravel\Sanctum\PersonalAccessToken
     */
    public $token;

    /**
     * Create a new event instance.
	 * 创建一个新的事件实例
     *
     * @param  \Laravel\Sanctum\PersonalAccessToken  $token
     * @return void
     */
    public function __construct($token)
    {
        $this->token = $token;
    }
}
