<?php
/**
 * Laravel，Sanctum，异常，缺失范围异常
 */

namespace Laravel\Sanctum\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Arr;

class MissingScopeException extends AuthorizationException
{
    /**
     * The scopes that the user did not have.
	 * 用户没有的作用域
     *
     * @var array
     */
    protected $scopes;

    /**
     * Create a new missing scope exception.
	 * 创建一个新的缺失作用域异常
     *
     * @param  array|string  $scopes
     * @param  string  $message
     * @return void
     */
    public function __construct($scopes = [], $message = 'Invalid scope(s) provided.')
    {
        parent::__construct($message);

        $this->scopes = Arr::wrap($scopes);
    }

    /**
     * Get the scopes that the user did not have.
	 * 获取用户没有的作用域
     *
     * @return array
     */
    public function scopes()
    {
        return $this->scopes;
    }
}
