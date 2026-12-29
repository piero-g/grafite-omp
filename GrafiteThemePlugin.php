<?php

/**
 * @file GrafiteThemePlugin.php
 *
 * Copyright (c) 2014-2024 Simon Fraser University Library
 * Copyright (c) 2003-2024 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class GrafiteThemePlugin
 * @brief Grafite theme
 */
namespace APP\plugins\themes\grafite;

use PKP\plugins\ThemePlugin;

class GrafiteThemePlugin extends ThemePlugin {
	/**
	 * Initialize the theme's styles, scripts and hooks. This is only run for
	 * the currently active theme.
	 *
	 * @return null
	 */
	public function init() {
		$this->setParent('defaultthemeplugin');

		/* load additional options */
		// edit primary color
		$this->addOption('primaryColour', 'FieldColor', [
			'label' => __('plugins.themes.grafite.option.primaryColour.label'),
			'description' => __('plugins.themes.grafite.option.primaryColour.description'),
			'default' => '#006798',
		]);

		// add headings color
		$this->addOption('headingColour', 'FieldColor', [
			'label' => __('plugins.themes.grafite.option.headingColour.label'),
			'description' => __('plugins.themes.grafite.option.headingColour.description'),
			'default' => '#212121',
		]);

		// edit main Font Size
		$this->addOption('mainFontSize', 'FieldSelect', [ // alt: FieldOptions (with `'type' => 'radio'`)
			'label' => __('plugins.themes.grafite.option.mainFontSize.label'),
			'description' => __('plugins.themes.grafite.option.mainFontSize.description'),
			'options' => [
				[
					'value' => '12px',
					'label' => '12 pixel',
				],
				[
					'value' => '13px',
					'label' => '13 pixel',
				],
				[
					'value' => '14px',
					'label' => '14 pixel (default)',
				],
				[
					'value' => '15px',
					'label' => '15 pixel',
				],
				[
					'value' => '16px',
					'label' => '16 pixel',
				],
				[
					'value' => '17px',
					'label' => '17 pixel',
				],
				[
					'value' => '18px',
					'label' => '18 pixel',
				],
			],
			'default' => '14px',
		]);

		/* add new variables from options */
		$newLessVariables = '';

		if ($fontBase = $this->getOption('mainFontSize')) {
				$newLessVariables .= "\n@rem: " . $fontBase . ";";
		}

		// Update colour based on theme option
		if (($primaryColour = $this->getOption('primaryColour')) !== '#006798') {
				if (!preg_match('/^#[0-9a-fA-F]{1,6}$/', $primaryColour)) $primaryColour = '#006798'; // pkp/pkp-lib#11974
				$newLessVariables[] .= "\n@primary:" . $primaryColour . ";";
		}

		if (($headingColour = $this->getOption('headingColour')) !== '#212121') {
				if (!preg_match('/^#[0-9a-fA-F]{1,6}$/', $headingColour)) $headingColour = '#212121'; // pkp/pkp-lib#11974
				$newLessVariables[] .= "\n@heading-color:" . $headingColour . ";";
		}

		/* load additional style */
		$this->modifyStyle('stylesheet', [
			'addLess' => ['styles/grafite.less'],
			'addLessVariables' => $newLessVariables,
		]);

		/* load additional js */
		$this->addScript('grafite', 'js/main.js');

		/* load style in HTML galleys */
		//$this->addStyle('htmlGalley', 'styles/htmlgalley.less', ['contexts' => 'htmlGalley']);

		/* load additional style in backend */
		$this->addStyle('backend', 'styles/backend.less', ['contexts' => 'backend']);
		/* load warning script in backend */
		//$this->addScript('backend', 'js/warning.js', ['contexts' => 'backend']);
	}

	/**
	 * Get the display name of this plugin
	 * @return string
	 */
	function getDisplayName() {
		return __('plugins.themes.grafite.name');
	}

	/**
	 * Get the description of this plugin
	 * @return string
	 */
	function getDescription() {
		return __('plugins.themes.grafite.description');
	}
}

if (!PKP_STRICT_MODE) {
	class_alias('\APP\plugins\themes\grafite\GrafiteThemePlugin', '\GrafiteThemePlugin');
}
