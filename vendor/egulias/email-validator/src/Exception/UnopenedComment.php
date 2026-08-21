<?php
/**
 * Egulias，EmailValidator，异常，未开封的评论
 */

namespace Egulias\EmailValidator\Exception;

class UnopenedComment extends InvalidEmail
{
    const CODE = 152;
    const REASON = "No opening comment token found";
}
