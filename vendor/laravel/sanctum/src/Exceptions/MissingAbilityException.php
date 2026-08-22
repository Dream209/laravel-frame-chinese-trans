<?php
/**
 * Laravel，Sanctum，异常，缺失能力异常
 */

namespace Laravel\Sanctum\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Arr;

class MissingAbilityException extends AuthorizationException
{
    /**
     * The abilities that the user did not have.
	 * 用户不具备的能力
     *
     * @var array
     */
    protected $abilities;

    /**
     * Create a new missing scope exception.
	 * 创建一个新的缺失作用域异常
     *
     * @param  array|string  $abilities
     * @param  string  $message
     * @return void
     */
    public function __construct($abilities = [], $message = 'Invalid ability provided.')
    {
        parent::__construct($message);

        $this->abilities = Arr::wrap($abilities);
    }

    /**
     * Get the abilities that the user did not have.
	 * 获得用户不具备的能力
     *
     * @return array
     */
    public function abilities()
    {
        return $this->abilities;
    }
}
