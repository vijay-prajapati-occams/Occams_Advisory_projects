<?php

namespace App\Actions\Users;

/** A user change that the platform's safety rules do not allow. The message is safe to show to the admin. */
class UserRuleException extends \RuntimeException {}
