<?php
/**
 * Egulias，EmailValidator，异常，期待 ATEXT
 */

namespace Egulias\EmailValidator\Exception;

class ExpectingATEXT extends InvalidEmail
{
    const CODE = 137;
    const REASON = "Expecting ATEXT";
}
