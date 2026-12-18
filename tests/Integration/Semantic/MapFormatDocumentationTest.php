<?php

declare( strict_types = 1 );

namespace Maps\Tests\Integration\Semantic;

use Maps\Tests\Util\TestFactory;
use PHPUnit\Framework\TestCase;

/**
 * @covers \Maps\MapsParamDefinition
 * @covers \Maps\MapsSetup
 */
class MapFormatDocumentationTest extends TestCase {

	protected function setUp(): void {
		if ( !defined( 'SMW_VERSION' ) ) {
			$this->markTestSkipped( 'SMW is not available' );
		}
	}

	public function testSmwdocNamesTheTypesOfMapsParameters(): void {
		$html = TestFactory::newInstance()->parse( '{{#smwdoc: googlemaps3 |language=en }}' );

		$this->assertStringContainsString( 'List of lines', $html );
		$this->assertStringContainsString( 'Web Map Service overlay', $html );
		$this->assertStringNotContainsString( 'validator-type-maps', $html );
	}

}
