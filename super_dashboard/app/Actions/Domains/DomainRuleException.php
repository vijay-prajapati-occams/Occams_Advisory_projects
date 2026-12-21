<?php

namespace App\Actions\Domains;

/** A domain change that the platform's safety rules do not allow. The message is safe to show to the admin. */
class DomainRuleException extends \RuntimeException {}
