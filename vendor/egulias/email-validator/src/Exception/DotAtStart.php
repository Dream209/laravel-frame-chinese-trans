<?php
/**
 * Egulias，EmailValidator，异常，连续的点
 */

namespace Egulias\EmailValidator\Exception;

class DotAtStart extends InvalidEmail
{
    const CODE = 141;
    const REASON = "Found DOT at start";
}
