<?php
/**
 * Hamcrest，类型，是否倍数
 */

namespace Hamcrest\Type;

/*
 Copyright (c) 2010 hamcrest.org
 */
use Hamcrest\Core\IsTypeOf;

/**
 * Tests whether the value is a float/double.
 * 测试值是否为float/double类型。
 *
 * PHP returns "double" for values of type "float".
 * 对于float类型的值，PHP返回double类型的值。
 */
class IsDouble extends IsTypeOf
{

    /**
     * Creates a new instance of IsDouble
	 * 创建一个新的IsDouble实例
     */
    public function __construct()
    {
        parent::__construct('double');
    }

    /**
     * Is the value a float/double?
	 * 值是float/double吗？
     *
     * @factory floatValue
     */
    public static function doubleValue()
    {
        return new self;
    }
}
