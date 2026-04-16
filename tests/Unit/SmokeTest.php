<?php

use App\Observability\LogBuffer;

it('LogBuffer class exists', function () {
    expect(class_exists(LogBuffer::class))->toBeTrue();
});

