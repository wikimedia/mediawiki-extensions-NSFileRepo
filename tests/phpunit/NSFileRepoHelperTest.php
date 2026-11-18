<?php

namespace MediaWiki\Extension\NSFileRepo\Tests;

use MediaWiki\Extension\NSFileRepo\NSFileRepoHelper;
use MediaWiki\MainConfigNames;
use MediaWikiIntegrationTestCase;

/**
 * @covers \MediaWiki\Extension\NSFileRepo\NSFileRepoHelper
 */
class NSFileRepoHelperTest extends MediaWikiIntegrationTestCase {

	private const NS_ID = 12412;

	protected function setUp(): void {
		parent::setUp();
		$this->overrideConfigValue( MainConfigNames::ExtraNamespaces, [
			self::NS_ID => 'NSFRHelperDummy',
			self::NS_ID + 1 => 'NSFRHelperDummy_talk',
		] );
	}

	public static function provideGetTitleFromPath(): array {
		return [
			'hashed' => [ '/12412/7/78/Some_File.png', 12412, 'Some_File.png' ],
			'hashed thumb' => [ '/thumb/12412/7/78/Some_File.png/30px-Some_File.png', 12412, 'Some_File.png' ],
			'hashed archive' => [ '/archive/12412/7/78/2020!Some_File.png', 12412, '2020!Some_File.png' ],
			'unhashed' => [ '/12412/Some_File.png', 12412, 'Some_File.png' ],
			'hashed main ns, digit dir' => [ '/3/30/Some_File.png', 0, 'Some_File.png' ],
			'hashed main ns thumb' => [ '/thumb/7/78/Some_File.png/30px-Some_File.png', 0, 'Some_File.png' ],
			'hashed main ns, letter dir' => [ '/c/cc/Some_File.png', 0, 'Some_File.png' ],
			'unhashed thumb' => [ '/thumb/12412/Some_File.png/30px-Some_File.png', 12412, 'Some_File.png' ],
			'unhashed archive' => [ '/archive/12412/2020!Some_File.png', 12412, '2020!Some_File.png' ],
			'unhashed deleted' => [ '/deleted/12412/Some_File.png', 12412, 'Some_File.png' ],
			'unhashed main ns' => [ '/Some_File.png', 0, 'Some_File.png' ],
		];
	}

	/**
	 * @dataProvider provideGetTitleFromPath
	 */
	public function testGetTitleFromPath( string $path, int $expectedNs, string $expectedDbKey ): void {
		$nsFileRepoHelper = new NSFileRepoHelper();
		$title = $nsFileRepoHelper->getTitleFromPath( $path );
		$this->assertNotNull( $title );
		$this->assertSame( $expectedNs, $title->getNamespace() );
		$this->assertSame( $expectedDbKey, $title->getDBkey() );
	}
}
