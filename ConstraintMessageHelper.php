<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

class ConstraintMessageHelper
{
    const TYPE_SHOULD_BE_OF = 'This value should be of type ';
    const CHOICE_VALUES = 'This value should be of values: ';

    const EXPRESSION_NOT_BE_BLANK = 'This value should not be blank.';
    const EXPRESSION_SHOULD_BE_OF_TYPE = ' should be of type ';
    const EXPRESSION_SHOULD_BE_OF = ' should be of ';

    const DATE_TIME_DEFAULT_INPUT_DATE = 'This value is not a valid date.';

    const REGEX_PHONE = 'This value must be in format +7xxxxxxxxxx.';
    const REGEX_CYRILLIC = 'This value must be in cyrillic format.';
}
