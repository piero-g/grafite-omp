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

		/* load additional style */
		$this->modifyStyle('stylesheet', ['addLess' => ['styles/almadlidentity.less']]);

		/* load additional js */
		$this->addScript('almadldefault', 'js/expand.js');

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
}
