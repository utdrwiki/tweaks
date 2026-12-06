<?php
namespace MediaWiki\Extension\UTDRTweaks;

use MediaWiki\Auth\AuthManager;
use MediaWiki\Cache\Hook\HtmlCacheUpdaterAppendUrlsHook;
use MediaWiki\Config\Config;
use MediaWiki\Html\Html;
use MediaWiki\MainConfigNames;
use MediaWiki\Skin\Hook\SidebarBeforeOutputHook;
use MediaWiki\Skin\Hook\SkinAddFooterLinksHook;
use MediaWiki\Skin\Skin;
use MediaWiki\SpecialPage\Hook\AuthChangeFormFieldsHook;
use MediaWiki\Title\Title;

class Hooks implements
	AuthChangeFormFieldsHook,
	HtmlCacheUpdaterAppendUrlsHook,
	SidebarBeforeOutputHook,
	SkinAddFooterLinksHook
{
	public function __construct( private readonly Config $config ) {
	}

	/**
	 * Adds a checkbox to the user registration form to accept the Terms of Service.
	 * @param \MediaWiki\Auth\AuthenticationRequest[] $requests
	 * @param array $fieldInfo
	 * @param array &$formDescriptor
	 * @param string $action
	 * @return void
	 */
	public function onAuthChangeFormFields( $requests, $fieldInfo, &$formDescriptor, $action ): void {
		if ( $action !== AuthManager::ACTION_CREATE ) {
			return;
		}
		$formDescriptor['tos'] = [
			'type' => 'check',
			'label-message' => 'utdr-accept-tos',
			'name' => 'wpTos',
			'id' => 'wpTos',
			'required' => true,
		];
	}

	/**
	 * Purges the recent changes URLs used by the sidebar gadget on the CDN.
	 * @param Title $title
	 * @param int $mode
	 * @param array &$urls
	 */
	public function onHtmlCacheUpdaterAppendUrls( $title, $mode, &$urls ): void {
		if ( $title->getNamespace() === NS_MAIN && $mode === 0 ) {
			$server = $this->config->get( MainConfigNames::Server );
			$scriptPath = $this->config->get( MainConfigNames::ScriptPath );
			$urls[] = "$server$scriptPath/api.php?action=query&format=json&list=recentchanges"
				. "&rcprop=title%7Cids%7Cuser%7Cuserid%7Ctimestamp&rclimit=50&rcshow=!bot"
				. "&rctype=new%7Cedit&rcnamespace=0";
			$urls[] = "$server$scriptPath/api.php?action=query&format=json&generator=recentchanges"
				. "&grcnamespace=0&grclimit=50&grcshow=!bot&prop=pageimages%7Cinfo"
				. "&inprop=displaytitle";
		}
	}

	/**
	 * Removes Bucket's sidebar link.
	 * @param Skin $skin
	 * @param array &$sidebar
	 */
	public function onSidebarBeforeOutput( $skin, &$sidebar ): void {
		$sidebar['TOOLBOX'] = array_filter(
			$sidebar['TOOLBOX'],
			static fn ( $item ) => !isset( $item['id'] ) || $item['id'] !== 'n-bucket'
		);
	}

	/**
	 * Replaces the footer links with Terms of Service and Privacy Policy links.
	 * @param Skin $skin
	 * @param string $key
	 * @param array &$footerlinks
	 */
	public function onSkinAddFooterLinks( Skin $skin, string $key, array &$footerlinks ): void {
		if ( $key === 'places' ) {
			$footerlinks = [
				'terms-of-service' => Html::element( 'a', [
					'href' => 'https://undertale.wiki/w/Undertale_Wiki:Terms_of_Service',
				], $skin->msg( 'utdr-terms-of-service' )->text() ),
				'privacy-policy' => Html::element( 'a', [
					'href' => 'https://undertale.wiki/w/Undertale_Wiki:Privacy_Policy',
				], $skin->msg( 'utdr-privacy-policy' )->text() ),
			];
		}
	}
}
