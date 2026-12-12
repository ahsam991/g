<?php

namespace App\Exceptions;

use RuntimeException;

/** Raised when a lead is converted a second time, for example by two requests at once. */
class LeadAlreadyConverted extends RuntimeException {}
