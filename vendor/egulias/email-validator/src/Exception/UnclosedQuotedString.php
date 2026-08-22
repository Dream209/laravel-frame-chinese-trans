<?php
/**
 * Egulias，EmailValidator，异常，未关闭引号字符串
 */

namespace Egulias\EmailValidator\Exception;

class UnclosedQuotedString extends InvalidEmail
{
    const CODE = 145;
    const REASON = "Unclosed quoted string";
}
