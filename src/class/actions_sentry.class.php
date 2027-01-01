<?php
/**
 * Created J/09/11/2023
 * Updated L/02/11/2026
 *
 * Copyright 2004-2005 | Rodolphe Quiedeville <rodolphe~quiedeville~org>
 * Copyright 2004-2015 | Laurent Destailleur <eldy~users.sourceforge~net>
 * Copyright 2015-2018 | Raphaël Doursenaud <rdoursenaud~gpcsolutions~fr>
 * Copyright 2022-2027 | Fabrice Creuzot (luigifab) <code~luigifab~fr>
 * Copyright 2022-2023 | Fabrice Creuzot <fabrice~cellublue~com>
 * https://github.com/luigifab/dolibarr-sentry
 *
 * This program is free software, you can redistribute it or modify
 * it under the terms of the GNU General Public License (GPL) as published
 * by the free software foundation, either version 3 of the license, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but without any warranty, without even the implied warranty of
 * merchantability or fitness for a particular purpose. See the
 * GNU General Public License (GPL) for more details.
 */

if (version_compare(DOL_VERSION, '19.0.0', '>=')) {
	require_once(DOL_DOCUMENT_ROOT.'/core/class/commonhookactions.class.php');
}
else if (!class_exists('CommonHookActions')) {
	class CommonHookActions {
		public $resprints; // compat
	}
}

if (!function_exists('getNonce')) {
	function getNonce() {
		return ''; // compat
	}
}

class ActionsSentry extends CommonHookActions {

	public $error = 0;
	public $errors = [];

	public function addHtmlHeader($parameters, &$object, &$action, $hookmanager) {

		global $conf, $user;
		if (!empty($conf->sentry->enabled)) {

			try {
				ob_start();
				require_once(__DIR__.'/head.phtml');
				$html = ob_get_clean();
			}
			catch (Throwable $t) {
				$html = '<script nonce="'.getNonce().'">alert("Sentry: '.addslashes($t->getMessage()).'");</script>'."\n";
			}

			$this->resprints = $html;
		}

		return 0;
	}

	protected function getUrl($file) {
		return dol_buildpath('custom/sentry/'.$file, 1).'?v=11280';
	}
}