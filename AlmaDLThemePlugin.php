<?php

/**
 * @file AlmaDLThemePlugin.php
 *
 * Copyright (c) 2014-2024 Simon Fraser University Library
 * Copyright (c) 2003-2024 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class AlmaDLThemePlugin
 * @brief AlmaDL Default theme
 */
namespace APP\plugins\themes\almadlDefault;

use PKP\plugins\ThemePlugin;

class AlmaDLThemePlugin extends ThemePlugin {
	/**
	 * Initialize the theme's styles, scripts and hooks. This is only run for
	 * the currently active theme.
	 *
	 * @return null
	 */
	public function init() {
		$this->setParent('defaultthemeplugin');

		/* load additional options */
		// edit main Font Size
		$this->addOption('mainFontSize', 'FieldSelect', [ // alt: FieldOptions (with `'type' => 'radio'`)
			'label' => __('plugins.themes.almadldefault.option.mainFontSize.label'),
			'description' => __('plugins.themes.almadldefault.option.mainFontSize.description'),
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

		/* load additional style */
		$this->modifyStyle('stylesheet', ['addLess' => ['styles/almadlidentity.less']]);

		/* load LESS variables (including the ones from defaultTheme options) */
		// Update colour based on theme option
		if ($this->getOption('baseColour') !== '#1E6292') {
			$additionalLessVariables[] = '@bg-base:' . $this->getOption('baseColour') . ';';
			if (!$this->isColourDark($this->getOption('baseColour'))) {
				$additionalLessVariables[] = '@text-bg-base:rgba(0,0,0,0.84);';
				$additionalLessVariables[] = '@bg-base-border-color:rgba(0,0,0,0.2);';
			}
		}
		// use selected Main Font Size
		$additionalLessVariables[] = '@font-base:' . $this->getOption('mainFontSize') . ';';

		// use selected typography option (from defaultTheme)
		if ($this->getOption('typography') === 'notoSerif') {
			$additionalLessVariables[] = '@font: "Noto Serif", -apple-system, BlinkMacSystemFont, "Segoe UI", "Roboto", "Oxygen-Sans", "Ubuntu", "Cantarell", "Helvetica Neue", sans-serif;';
		} elseif (strpos($this->getOption('typography'), 'notoSerif') !== false) {
			if ($this->getOption('typography') == 'notoSerif_notoSans') {
				$additionalLessVariables[] = '@font-heading: "Noto Serif", serif;';
			} elseif ($this->getOption('typography') == 'notoSans_notoSerif') {
				$additionalLessVariables[] = '@font: "Noto Serif", serif;@font-heading: "Noto Sans", serif;';
			}
		} elseif ($this->getOption('typography') == 'lato') {
			$additionalLessVariables[] = '@font: Lato, sans-serif;';
		} elseif ($this->getOption('typography') == 'lora') {
			$additionalLessVariables[] = '@font: Lora, serif;';
		} elseif ($this->getOption('typography') == 'lora_openSans') {
			$additionalLessVariables[] = '@font: "Open Sans", sans-serif;@font-heading: Lora, serif;';
		}
		// Pass additional LESS variables based on options
		if (!empty($additionalLessVariables)) {
			$this->modifyStyle('stylesheet', ['addLessVariables' => join($additionalLessVariables)]);
		}

		/* load additional js */
		$this->addScript('almadldefault', 'js/expand.js');

		/* load style in HTML galleys */
		$this->addStyle('htmlGalley', 'styles/htmlgalley.less', ['contexts' => 'htmlGalley']);

		/* load additional style in backend */
		//$this->modifyStyle('pkpLib', array('addLess' => array('styles/backend.less'))); this won't work, apparently
		$this->addStyle('backend', 'styles/backend.less', ['contexts' => 'backend']);
		/* load warning script in backend */
		//$this->addScript('backend', 'js/warning.js', ['contexts' => 'backend']);
	}

	/**
	 * Get the display name of this plugin
	 * @return string
	 */
	function getDisplayName() {
		return __('plugins.themes.almadldefault.name');
	}

	/**
	 * Get the description of this plugin
	 * @return string
	 */
	function getDescription() {
		return __('plugins.themes.almadldefault.description');
	}
}

if (!PKP_STRICT_MODE) {
	class_alias('\APP\plugins\themes\almadlDefault\AlmaDLThemePlugin', '\AlmaDLThemePlugin');
]
