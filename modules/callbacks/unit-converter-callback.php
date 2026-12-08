<?php

use DynamicElementorExtension\Modules\Callbacks\UnitConverter;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** JetEngine persists this literal global function name in existing listings. */
function unit_converter( ...$args ) {
    return UnitConverter::unit_converter( ...$args );
}
