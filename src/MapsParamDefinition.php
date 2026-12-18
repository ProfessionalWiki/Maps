<?php

declare( strict_types = 1 );

namespace Maps;

use ParamProcessor\ParamDefinition;

/**
 * Maps prefixes the messages naming the types it registers with "maps-", while ParamProcessor names them after the
 * Validator extension, which no longer ships them.
 */
class MapsParamDefinition extends ParamDefinition {

	public function getTypeMessage(): string {
		return 'maps-' . parent::getTypeMessage();
	}

}
