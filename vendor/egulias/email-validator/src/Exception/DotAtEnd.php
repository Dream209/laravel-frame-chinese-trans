<?php
/**
 * Egulias，EmailValidator，异常，结束的点
 */

namespace Egulias\EmailValidator\Exception;

class DotAtEnd extends InvalidEmail
{
    const CODE = 142;
    const REASON = "Dot at the end";
}
