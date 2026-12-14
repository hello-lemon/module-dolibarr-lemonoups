<?php
/* Copyright (C) 2026 Lemon <hello@hellolemon.fr>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * Terme additionnel (GPL v3, article 7 b) : voir NOTICE.md.
 */

/**
 *  \file       htdocs/lemonoups/core/lib/lemonoups.lib.php
 *  \ingroup    lemonoups
 *  \brief      Fonctions utilitaires du module LemonOups.
 */

/**
 *  Vérifie si une version plus récente du module est publiée sur hellolemon.fr.
 *
 *  Lit le fichier texte déclaré dans url_last_version du descripteur : il ne
 *  contient que le numéro de la dernière version. C'est le seul moyen pour une
 *  instance d'apprendre qu'une mise à jour existe : ni Dolibarr ni le DoliStore
 *  ne préviennent d'eux-mêmes. Le cœur lit la même adresse pour le badge de la
 *  liste des modules, mais seulement si CHECKLASTVERSION_EXTERNALMODULE est
 *  activé ; ce bandeau la lit sans condition.
 *
 *  Le résultat est mis en cache 24 h, échec compris : sans ça, un hellolemon.fr
 *  injoignable ferait attendre la page de configuration à chaque ouverture.
 *
 *  @param  DoliDB  $db              Handle BDD
 *  @param  string  $currentVersion  Version installée (ex: "2.1.0")
 *  @param  string  $versionUrl      URL du fichier de version (descripteur)
 *  @return array|null               ['version' => 'x.y.z', 'url' => '...'] ou null
 */
function lemonoups_check_latest_release($db, $currentVersion, $versionUrl = '')
{
	// Page produit : c'est là que le client retrouve le ZIP et les notes de version.
	$productUrl = 'https://hellolemon.fr/modules-dolibarr/lemonoups/';

	if (empty($versionUrl)) {
		return null;
	}

	$now = time();
	$cacheRaw = getDolGlobalString('LEMONOUPS_UPDATE_CHECK_CACHE', '');
	$cache = !empty($cacheRaw) ? json_decode($cacheRaw, true) : null;

	if (is_array($cache) && isset($cache['ts']) && ($now - (int) $cache['ts']) < 86400) {
		$latest = $cache['version'] ?? null;
	} else {
		$latest = null;

		require_once DOL_DOCUMENT_ROOT.'/core/lib/geturl.lib.php';
		$res = getURLContent($versionUrl, 'GET', '', 1, array(), array('https'), 0);

		// Le code HTTP est vérifié en plus de l'erreur curl : une page d'erreur
		// est une réponse valide pour curl, et son contenu n'est pas un numéro
		// de version.
		if (empty($res['curl_error_no']) && (int) ($res['http_code'] ?? 0) === 200 && !empty($res['content'])) {
			// Même nettoyage défensif que le cœur (DolibarrModules::checkForUpdate) :
			// seulement des caractères de numéro de version, longueur bornée.
			$candidate = preg_replace('/[^a-zA-Z0-9_\.\-]+/', '', $res['content']);
			if ($candidate !== '' && strlen($candidate) < 30) {
				$latest = $candidate;
			}
		}

		// Écrit dans tous les cas, y compris quand $latest est resté null.
		dolibarr_set_const($db, 'LEMONOUPS_UPDATE_CHECK_CACHE', json_encode(array(
			'ts'      => $now,
			'version' => $latest,
		)), 'chaine', 0, '', 0);
	}

	if (!empty($latest) && version_compare($latest, $currentVersion, '>')) {
		return array('version' => $latest, 'url' => $productUrl);
	}

	return null;
}
