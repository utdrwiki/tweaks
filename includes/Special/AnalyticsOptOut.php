<?php

namespace MediaWiki\Extension\UTDRTweaks\Special;

use MediaWiki\SpecialPage\FormSpecialPage;

class AnalyticsOptOut extends FormSpecialPage {
	public function __construct() {
		parent::__construct( 'AnalyticsOptOut' );
	}

	protected function getDisplayFormat(): string {
		return 'codex';
	}

	protected function preHtml(): string {
		return $this->msg( 'utdr-optout-message' )->parse();
	}

	protected function getFormFields(): array {
		return [
			'optout' => [
				'type' => 'check',
				'label-message' => 'utdr-optout',
				'name' => 'wpOptout',
				'id' => 'wpOptout',
			],
		];
	}

	/**
	 * Displays the opt-out form and loads its client-side submission module.
	 * @param string|null $par Subpage parameter
	 */
	public function execute( $par ): void {
		parent::execute( $par );
		$this->getOutput()->addModules( 'ext.utdrtweaks.optout.scripts' );
	}

	/**
	 * Submits the opt-out choice through the page's client-side script.
	 * @param array $data Form data
	 */
	public function onSubmit( array $data ): false {
		return false;
	}
}
