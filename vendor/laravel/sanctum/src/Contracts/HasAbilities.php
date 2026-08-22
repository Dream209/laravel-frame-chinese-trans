<?php
/**
 * Laravel，Sanctum，契约，有能力
 */

namespace Laravel\Sanctum\Contracts;

interface HasAbilities
{
    /**
     * Determine if the token has a given ability.
	 * 确定令牌是否具有给定的能力
     *
     * @param  string  $ability
     * @return bool
     */
    public function can($ability);

    /**
     * Determine if the token is missing a given ability.
	 * 确定令牌是否缺少给定的能力
     *
     * @param  string  $ability
     * @return bool
     */
    public function cant($ability);
}
