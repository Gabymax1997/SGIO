<?php

use App\Http\Controllers\EnvioController;
use Illuminate\Support\Facades\Validator;

test('nro comprobante acepta ceros a la izquierda', function () {
    $validator = Validator::make(
        ['nro_comprobante' => '000001'],
        ['nro_comprobante' => EnvioController::comprobanteRules()]
    );

    expect($validator->passes())->toBeTrue();
    expect($validator->validated()['nro_comprobante'])->toBe('000001');
});
