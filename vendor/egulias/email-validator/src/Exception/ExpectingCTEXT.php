<?php
/**
 * Egulias，EmailValidator，异常，期待 CTEXT
 */

namespace Egulias\EmailValidator\Exception;

class ExpectingCTEXT extends InvalidEmail
{
    const CODE = 139;
    const REASON = "Expecting CTEXT";
}
