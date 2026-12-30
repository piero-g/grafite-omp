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

	// default values: must match the values used by the parent theme and grafite.less
	private const DEFAULT_BASE_COLOUR = '#1E6292';
	private const DEFAULT_PRIMARY_COLOUR = '#006798';
	private const DEFAULT_PRIMARY_LIFT_COLOUR = '#008acb';
	private const DEFAULT_HEADING_COLOUR = '#212121';
	private const DEFAULT_FONT_SIZE = '14px';

	/**
	 * Initialize the theme's styles, scripts and hooks. This is only run for
	 * the currently active theme.
	 *
	 * @return null
	 */
	public function init() {
		$this->setParent('defaultthemeplugin');

		// Re-register the header colour to relabel it and group it with the other colours
		$this->removeOption('baseColour');
		$this->addOption('baseColour', 'FieldColor', [
			'label' => __('plugins.themes.grafite.option.baseColour.label'),
			'description' => __('plugins.themes.grafite.option.baseColour.description'),
			'default' => self::DEFAULT_BASE_COLOUR,
		]);

		/* load additional options */
		// edit primary color
		$this->addOption('primaryColour', 'FieldColor', [
			'label' => __('plugins.themes.grafite.option.primaryColour.label'),
			'description' => __('plugins.themes.grafite.option.primaryColour.description'),
			'default' => self::DEFAULT_PRIMARY_COLOUR,
		]);

		// optional additional colors (primary-lift + heading)
		$this->addOption('useAdditonalColours', 'FieldOptions', [
			'label' => __('plugins.themes.grafite.option.useAdditonalColours.label'),
			'options' => [
					[
							'value' => true,
							'label' => __('plugins.themes.grafite.option.useAdditonalColours.description'),
					],
			],
			'default' => false,
		]);
		// set primary-lift
		$this->addOption('primaryLiftColour', 'FieldColor', [
			'label' => __('plugins.themes.grafite.option.primaryLiftColour.label'),
			'description' => __('plugins.themes.grafite.option.primaryLiftColour.description'),
			'default' => self::DEFAULT_PRIMARY_LIFT_COLOUR,
			'showWhen' => 'useAdditonalColours',
		]);

		// add heading color
		$this->addOption('headingColour', 'FieldColor', [
			'label' => __('plugins.themes.grafite.option.headingColour.label'),
			'description' => __('plugins.themes.grafite.option.headingColour.description'),
			'default' => self::DEFAULT_HEADING_COLOUR,
			'showWhen' => 'useAdditonalColours',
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
			'default' => self::DEFAULT_FONT_SIZE,
		]);

		/* add new variables from options */
		$newLessVariables = '';

		if ($fontBase = $this->getOption('mainFontSize')) {
				$newLessVariables .= "\n@rem: " . $fontBase . ";";
		}

		// Update colour based on theme option
		// to override DefaultThemePlugin.php
		$baseColour = $this->getOption('baseColour');
		if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/iD', $baseColour)) $baseColour = self::DEFAULT_BASE_COLOUR; // pkp/pkp-lib#11974

		$newLessVariables .= "\n@bg-base:" . $baseColour . ";";
		
		// we need to deal with both cases
		if ($this->isColourDark($baseColour)) {
			// Dark header: light text and border
			$newLessVariables .= "\n@text-bg-base:#fff;";
			$newLessVariables .= "\n@bg-base-border-color:rgba(255,255,255,0.1);";
		} else {
			// Light header: dark text and border
			$newLessVariables .= "\n@text-bg-base:rgba(0,0,0,0.84);";
			$newLessVariables .= "\n@bg-base-border-color:rgba(0,0,0,0.2);";
		}

		if (($primaryColour = $this->getOption('primaryColour')) !== self::DEFAULT_PRIMARY_COLOUR) {
			if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/iD', $primaryColour)) $primaryColour = self::DEFAULT_PRIMARY_COLOUR;
			$newLessVariables .= "\n@primary: " . $primaryColour . ";";
		}

		// Always pass the custom hover colour, even when it equals the default
		if ($this->getOption('useAdditonalColours')) {
			if (($primaryLift = $this->getOption('primaryLiftColour')) !== self::DEFAULT_PRIMARY_LIFT_COLOUR) {
				if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/iD', $primaryLift)) $primaryLift = self::DEFAULT_PRIMARY_LIFT_COLOUR;
			}
			$newLessVariables .= "\n@primary-lift: " . $primaryLift . ";";

			if (($headingColour = $this->getOption('headingColour')) !== self::DEFAULT_HEADING_COLOUR) {
				if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/iD', $headingColour)) $headingColour = self::DEFAULT_HEADING_COLOUR;
			}
			$newLessVariables .= "\n@heading-color: " . $headingColour . ";";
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
