<?php
/* Copyright (C) 2004-2017 Laurent Destailleur  <eldy@users.sourceforge.net>
 * Copyright (C) 2020 SuperAdmin
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

/**
 * \file    h2g2/admin/news.php
 * \ingroup h2g2
 * \brief   News page of module H2G2.
 */

// Load Dolibarr environment
$res = 0;
// Try main.inc.php into web root known defined into CONTEXT_DOCUMENT_ROOT (not always defined)
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) { $res = @include $_SERVER["CONTEXT_DOCUMENT_ROOT"] . "/main.inc.php";
}
// Try main.inc.php into web root detected using web root calculated from SCRIPT_FILENAME
$tmp = empty($_SERVER['SCRIPT_FILENAME']) ? '' : $_SERVER['SCRIPT_FILENAME'];
$tmp2 = realpath(__FILE__);
$i = strlen($tmp) - 1;
$j = strlen($tmp2) - 1;
while ($i > 0 && $j > 0 && isset($tmp[$i]) && isset($tmp2[$j]) && $tmp[$i] == $tmp2[$j]) {
	$i--;
	$j--;
}
if (!$res && $i > 0 && file_exists(substr($tmp, 0, ($i + 1)) . "/main.inc.php")) { $res = @include substr($tmp, 0, ($i + 1)) . "/main.inc.php";
}
if (!$res && $i > 0 && file_exists(dirname(substr($tmp, 0, ($i + 1))) . "/main.inc.php")) { $res = @include dirname(substr($tmp, 0, ($i + 1))) . "/main.inc.php";
}
// Try main.inc.php using relative path
if (!$res && file_exists("../../main.inc.php")) { $res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) { $res = @include "../../../main.inc.php";
}
if (!$res) { die("Include of main fails");
}

// Libraries
require_once DOL_DOCUMENT_ROOT . '/core/lib/admin.lib.php';
require_once DOL_DOCUMENT_ROOT . '/core/lib/functions2.lib.php';
require_once '../lib/h2g2.lib.php';
require_once DOL_DOCUMENT_ROOT . '/core/class/doleditor.class.php';
require_once DOL_DOCUMENT_ROOT.'/comm/action/class/actioncomm.class.php';

// Translations
$langs->loadLangs(array("errors", "admin", "h2g2@h2g2"));

// Access control
if (!$user->admin) { accessforbidden();
}

// Parameters
$action = GETPOST('action', 'alpha');
$backtopage = GETPOST('backtopage', 'alpha');

$arrayofparameters = array(
	'Nouveauté' => array('type' => 'text', 'enabled' => 1, 'title' => '', 'content' => '')
);

/*
 * Actions
 */

if ($action == 'confirmedit') {
	// Remove " character added by json_encode on the beginning and end of the strings
	$title = substr(json_encode(GETPOST('title', 'none')), 1, -1);
	$content = substr(json_encode(html_entity_decode(GETPOST('content', 'none'))), 1, -1);

	$actioncomm = new ActionComm($db);

	$actioncomm->userownerid = $user->id;
	$actioncomm->label = $title;
	$actioncomm->note = $content;
	$actioncomm->type_code = 448310;

	$res = $actioncomm->create($user);

	// Request to set all users news viewed at 0
	$sql = "UPDATE " . MAIN_DB_PREFIX . "user_extrafields SET news_viewed = 0";
	$sql .= " WHERE news_viewed = 1";
	$sql .= " AND !isnull (news_viewed)";
	$resql_users = $db->query($sql, 0, 'ddl');

	if ($res > 0 && $resql_users) {
		setEventMessage($langs->trans('H2G2NewsAdded'), 'mesgs');
		header("Location: " . $_SERVER["PHP_SELF"]);
		exit;
	} else {
		setEventMessage($langs->trans('H2G2NewsNotAdded'), 'errors');
		header("Location: " . $_SERVER["PHP_SELF"]);
		exit;
	}
}

/*
 * View
 */

$form = new Form($db);

$page_name = "H2G2NewsTab";
llxHeader('', $langs->trans($page_name));

// Subheader
$linkback = '<a href="' . ($backtopage ? $backtopage : DOL_URL_ROOT . '/admin/modules.php?restore_lastsearch_values=1') . '">' . $langs->trans("BackToModuleList") . '</a>';

print load_fiche_titre($langs->trans($page_name), $linkback, 'object_h2g2@h2g2');

// Configuration header
$head = h2g2AdminPrepareHead();
dol_fiche_head($head, 'news', '', 0, 'h2g2@h2g2');

dol_include_once('/h2g2/core/modules/modH2G2.class.php');
$tmpmodule = new modH2G2($db);

// Setup page goes here
echo '<span class="opacitymedium">' . $langs->trans("H2G2SetupPage") . '</span><br><br>';

print '<form method="POST" action="' . $_SERVER["PHP_SELF"] . '?action=confirmedit">';
print '<input type="hidden" name="token" value="' . newToken() . '">';
print '<input type="hidden" name="action" value="update">';

print '<table class="noborder centpercent">';
print '<tr class="liste_titre"><td class="titlefield">' . $langs->trans("Parameter") . '</td><td>' . $langs->trans("H2G2NewsTitle") . '</td><td>' . $langs->trans("H2G2NewsContent") . '</td></tr>';

foreach ($arrayofparameters as $key => $val) {
	print '<tr class="oddeven"><td>';
	print $form->textwithpicto($langs->trans($key), '');
	print '</td>';
	print '<td>';
	// input text
	print '<input type="text" name="title" maxlength="128" class="flat" size="14">';
	print '</td><td>';
	$doleditor = new DolEditor('content', '', '', '142', 'dolibarr_notes', 'In', false, true, true, ROWS_4, '90%');
	$doleditor->Create();
	print '</td></tr>';
}
print '</table>';

print '<br><div class="center">';
print '<input class="button button-save" type="submit" value="' . $langs->trans("Save") . '">';
print '</div>';

print '</form>';
print '<br>';

// [#41] Link to check events of news
print '<tr class="oddeven">';
print '<td><a href="' . DOL_URL_ROOT . '/comm/action/list.php?contextpage=actioncommlist&search_actioncode=c42_news">' . $langs->trans("H2G2NewsEvents");
print "</tr>";

// Page end
dol_fiche_end();
llxFooter();
$db->close();
