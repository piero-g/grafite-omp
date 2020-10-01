<?php

/**
 * @file plugins/themes/almadlDefault/AlmaDLThemePlugin.inc.php
 *
 * Copyright (c) 2014-2016 Simon Fraser University Library
 * Copyright (c) 2003-2016 John Willinsky
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @class AlmaDLThemePlugin
 * @ingroup plugins_themes_almadldefault
 *
 * @brief AlmaDL Default theme
 */
import('lib.pkp.classes.plugins.ThemePlugin');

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
		$this->modifyStyle('stylesheet', array('addLess' => array('styles/almadlidentity.less')));

		/* load additional js */
		$this->addScript('almadldefault', 'js/expand.js');

		/* load style in HTML galleys */
		$this->addStyle('htmlGalley', 'styles/htmlgalley.less', array('contexts' => 'htmlGalley'));

		/* load additional style in backend */
		//$this->modifyStyle('pkpLib', array('addLess' => array('styles/backend.less'))); this won't work, apparently
		$this->addStyle('backend', 'styles/backend.less', array('contexts' => 'backend'));
		/* load warning script in backend */
		$this->addScript('backend', 'js/warning.js', array('contexts' => 'backend'));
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

?>
