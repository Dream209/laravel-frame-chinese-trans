<?php
/**
 * Egulias，EmailValidator，异常，无 DNS记录
 */

namespace Egulias\EmailValidator\Exception;

class NoDNSRecord extends InvalidEmail
{
    const CODE = 5;
    const REASON = 'No MX or A DSN record was found for this email';
}
