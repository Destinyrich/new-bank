<?php

namespace App\Services;

/** A user-facing business-rule failure (shown as an error message, not a 500). */
class BankException extends \RuntimeException
{
}
