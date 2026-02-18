<?php

use Core\Validator;

it('validates a string', function () {
    expect(Validator::string('foo', 1, 10))->toBeTrue()
        ->and(Validator::string('', 1, 10))->toBeFalse()
        ->and(Validator::string('foofdfdfdf', 1, 10))->toBeTrue();
});
