<?php
/* <one line to give the program's name and a brief idea of what it does.>
 * Copyright (C) <year>  <name of author>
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
 * \file    admin/setup.php
 * \ingroup mymodule
 * \brief   Example module setup page.
 *
 * Put detailed description here.
 */

// Load Dolibarr environment
if (false === (@include '../../main.inc.php')) {  // From htdocs directory
	require '../../../main.inc.php'; // From "custom" directory
}

global $db, $langs, $user;

// Libraries
require_once DOL_DOCUMENT_ROOT . "/core/lib/admin.lib.php";
require_once DOL_DOCUMENT_ROOT . '/core/class/html.formother.class.php';
dol_include_once('/staff/class/timesheet.class.php');
dol_include_once('/staff/lib/staff.lib.php');

// Translations
$langs->load("admin");
$langs->load("errors");
$langs->load("staff@staff");

// Access control
if (! $user->admin) {
	accessforbidden();
}

// Parameters
$action = GETPOST('action', 'alpha');
$value = GETPOST('value','alpha');

/*
 * Actions
 */

if ($action == 'set')
{
        $error = 0;
        
        $prefix = GETPOST('PLANNED_SHIFT_REF_PREFIX');
        if (empty($prefix))
        {
            setEventMessages($langs->trans("ErrorFieldRequired", $langs->trans("PlannedShiftRefPrefix")), null, 'errors');
            $error++;
        }
        
        $timesheet_color = GETPOST('TIMESHEET_BACK_COLOR');
        if (empty($timesheet_color))
        {
            setEventMessages($langs->trans("ErrorFieldRequired", $langs->trans("TimesheetColor")), null, 'errors');
            $error++;
        }
        
        $plannedshift_color = GETPOST('PLANNED_SHIFT_BACK_COLOR');
        if (empty($plannedshift_color))
        {
            setEventMessages($langs->trans("ErrorFieldRequired", $langs->trans("PlannedShiftColor")), null, 'errors');
            $error++;
        }
        
        $hour_suffix = GETPOST('TOTAL_HOURS_HOUR_SUFFIX');
        if (empty($hour_suffix))
        {
            setEventMessages($langs->trans("ErrorFieldRequired", $langs->trans("HourSuffix")), null, 'errors');
            $error++;
        }
        
        $min_suffix = GETPOST('TOTAL_HOURS_MIN_SUFFIX');
        if (empty($min_suffix))
        {
            setEventMessages($langs->trans("ErrorFieldRequired", $langs->trans("MinSuffix")), null, 'errors');
            $error++;
        }
        
        $shifts_number = GETPOST('PS_FORM_SHIFTS_NUMBER');
        if (empty($shifts_number))
        {
            setEventMessages($langs->trans("ErrorFieldRequired", $langs->trans("PsSubmitFormShiftsNumber")), null, 'errors');
            $error++;
        }
        
        if (! $error)
        {
            $res = dolibarr_set_const($db, 'TIMESHEET_DEFAULT_VIEW', GETPOST('TIMESHEET_DEFAULT_VIEW'), 'chaine', 0, '', $conf->entity);

            if (! $res > 0) $error++;

            $res = dolibarr_set_const($db, 'PLANNED_SHIFT_REF_PREFIX', $prefix, 'chaine', 0, '', $conf->entity);

            if (! $res > 0) $error++;

            $res = dolibarr_set_const($db, 'TIMESHEET_BACK_COLOR', $timesheet_color, 'chaine', 0, '', $conf->entity);

            if (! $res > 0) $error++;

            $res = dolibarr_set_const($db, 'PLANNED_SHIFT_BACK_COLOR', $plannedshift_color, 'chaine', 0, '', $conf->entity);

            if (! $res > 0) $error++;
            
            $res = dolibarr_set_const($db, 'TOTAL_HOURS_HOUR_SUFFIX', $hour_suffix, 'chaine', 0, '', $conf->entity);

            if (! $res > 0) $error++;
            
            $res = dolibarr_set_const($db, 'TOTAL_HOURS_MIN_SUFFIX', $min_suffix, 'chaine', 0, '', $conf->entity);

            if (! $res > 0) $error++;
            
            $res = dolibarr_set_const($db, 'PS_FORM_SHIFTS_NUMBER', $shifts_number, 'chaine', 0, '', $conf->entity);

            if (! $res > 0) $error++;

            if (! $error)
            {
                setEventMessages($langs->trans("SetupSaved"), null, 'mesgs');
            }
            else
            {
                setEventMessages($langs->trans("Error"), null, 'errors');
            }
        }
}

else if ($action == 'updateMask')
{
	$maskconst=GETPOST('maskconsttimesheet','alpha');
	$mask=GETPOST('masktimesheet','alpha');

	if ($maskconst) $res = dolibarr_set_const($db,$maskconst,$mask,'chaine',0,'',$conf->entity);

	if (! $res > 0) $error++;

 	if (! $error)
        {
            setEventMessages($langs->trans("SetupSaved"), null, 'mesgs');
        }
        else
        {
            setEventMessages($langs->trans("Error"), null, 'errors');
        }
}

else if ($action == 'setmod')
{
	// TODO Verifier si module numerotation choisi peut etre active
	// par appel methode canBeActivated

	dolibarr_set_const($db, "TIMESHEET_ADDON",$value,'chaine',0,'',$conf->entity);
}

// Add afternoon time on timesheet creation
else if ($action == 'set_TIMESHEET_ADD_AFTERNOON_TIME_ON_CREATION')
{
        dolibarr_set_const($db, "TIMESHEET_ADD_AFTERNOON_TIME_ON_CREATION",$value,'chaine',0,'',$conf->entity);
}

// Enable timesheet quick shortcut
else if ($action == 'set_ENABLE_TIMESHEET_QUICK_SHORTCUT')
{
        dolibarr_set_const($db, "ENABLE_TIMESHEET_QUICK_SHORTCUT",$value,'chaine',0,'',$conf->entity);
}

// Hide sub menu by default
else if ($action == 'set_HIDE_SUBMENU_BY_DEFAULT')
{
        dolibarr_set_const($db, "HIDE_SUBMENU_BY_DEFAULT",$value,'chaine',0,'',$conf->entity);
}

// Use multi colors
else if ($action == 'set_TIMESHEET_USE_MULTI_COLORS')
{
        dolibarr_set_const($db, "TIMESHEET_USE_MULTI_COLORS",$value,'chaine',0,'',$conf->entity);
}

// Show DAY OFF
else if ($action == 'set_STAFF_SHOW_DAY_OFF')
{
        dolibarr_set_const($db, "STAFF_SHOW_DAY_OFF",$value,'chaine',0,'',$conf->entity);
}

// Show Planned shift instructions
else if ($action == 'set_SHOW_PLANNED_SHIFT_INSTRUCTIONS')
{
        dolibarr_set_const($db, "SHOW_PLANNED_SHIFT_INSTRUCTIONS",$value,'chaine',0,'',$conf->entity);
}

// Show more details
else if ($action == 'set_TIMESHEET_SHOW_MORE_DETAILS')
{
        dolibarr_set_const($db, "TIMESHEET_SHOW_MORE_DETAILS",$value,'chaine',0,'',$conf->entity);
}

// Reset Timesheets on payment delete
else if ($action == 'set_STAFF_RESET_TIMESHEETS_ON_PAYMENT_DELETE')
{
        dolibarr_set_const($db, "STAFF_RESET_TIMESHEETS_ON_PAYMENT_DELETE",$value,'chaine',0,'',$conf->entity);
}


/*
 * View
 */
$page_name = "StaffSetup";

$moreheadcss = "<style>
                    .disabled {
                        cursor: not-allowed !important;
                        opacity: 0.4;
                        filter: alpha(opacity=40);
                        box-shadow: none;
                        -webkit-box-shadow: none;
                        -moz-box-shadow: none;
                    }
                    .nopointerevents {
                        pointer-events: none;
                    }
                </style>";

llxHeader($moreheadcss, $langs->trans($page_name));

// Subheader
$linkback = '<a href="' . DOL_URL_ROOT . '/admin/modules.php">'
	. $langs->trans("BackToModuleList") . '</a>';
print load_fiche_titre($langs->trans($page_name), $linkback,'title_setup');

// Configuration header
$head = StaffAdminPrepareHead();
dol_fiche_head(
	$head,
	'timesheet_settings',
	$langs->trans("Module512000Name"),
	0,
	'staff@staff'
);

$form=new Form($db);

$dirmodels=array_merge(array('/'),(array) $conf->modules_parts['models']);

/*
 * Timesheets Numbering models
 */

print load_fiche_titre($langs->trans("TimesheetsNumberingModels"));

print '<table class="noborder" width="100%">';
print '<tr class="liste_titre">';
print '<td>'.$langs->trans("Name").'</td>';
print '<td>'.$langs->trans("Description").'</td>';
print '<td class="nowrap">'.$langs->trans("Example").'</td>';
print '<td align="center" width="60">'.$langs->trans("Status").'</td>';
print '<td align="center" width="16">'.$langs->trans("ShortInfo").'</td>';
print '</tr>'."\n";

clearstatcache();

foreach ($dirmodels as $reldir)
{
	$dir = dol_buildpath($reldir."/staff/core/modules/");

	if (is_dir($dir))
	{
		$handle = opendir($dir);
		if (is_resource($handle))
		{
			$var=true;

			while (($file = readdir($handle))!==false)
			{
				if (substr($file, 0, 20) == 'mod_staff_timesheet_' && substr($file, dol_strlen($file)-3, 3) == 'php')
				{
					$file = substr($file, 0, dol_strlen($file)-4);

					require_once $dir.$file.'.php';

					$module = new $file($db);

					// Show modules according to features level
					if ($module->version == 'development'  && $conf->global->MAIN_FEATURES_LEVEL < 2) continue;
					if ($module->version == 'experimental' && $conf->global->MAIN_FEATURES_LEVEL < 1) continue;

					if ($module->isEnabled())
					{
						$var=!$var;
						print '<tr '.$bc[$var].'><td>'.$module->nom."</td><td>\n";
						print $module->info();
						print '</td>';

                                                // Show example of numbering model
                                                print '<td class="nowrap">';
                                                $tmp=$module->getExample();
                                                if (preg_match('/^Error/',$tmp)) print '<div class="error">'.$langs->trans($tmp).'</div>';
                                                elseif ($tmp=='NotConfigured') print $langs->trans($tmp);
                                                else print $tmp;
                                                print '</td>'."\n";

						print '<td align="center">';
						if ($conf->global->TIMESHEET_ADDON == $file)
						{
							print img_picto($langs->trans("Activated"),'switch_on');
						}
						else
						{
							print '<a href="'.$_SERVER["PHP_SELF"].'?action=setmod&amp;value='.$file.'">';
							print img_picto($langs->trans("Disabled"),'switch_off');
							print '</a>';
						}
						print '</td>';

						$timesheet=new Timesheet($db);
						$timesheet->initAsSpecimen();

						// Info
						$htmltooltip='';
						$htmltooltip.=''.$langs->trans("Version").': <b>'.$module->getVersion().'</b><br>';
						$nextval=$module->getNextValue($mysoc,$timesheet);
                                                if ("$nextval" != $langs->trans("NotAvailable")) {  // Keep " on nextval
                                                    $htmltooltip.=''.$langs->trans("NextValue").': ';
                                                    if ($nextval) {
                                                        if (preg_match('/^Error/',$nextval) || $nextval=='NotConfigured')
                                                            $nextval = $langs->trans($nextval);
                                                        $htmltooltip.=$nextval.'<br>';
                                                    } else {
                                                        $htmltooltip.=$langs->trans($module->error).'<br>';
                                                    }
                                                }

						print '<td align="center">';
						print $form->textwithpicto('',$htmltooltip,1,0);
						print '</td>';

						print "</tr>\n";
					}
				}
			}
			closedir($handle);
		}
	}
}
print "</table><br>\n";

/*
 * Calendar Settings
 */

$formother = new FormOther($db);

print load_fiche_titre($langs->trans("CalendarSettings"), '', 'title_agenda');

$var=true;

print '<form action="'.$_SERVER["PHP_SELF"].'" name="agenda">';
print '<input type="hidden" name="action" value="set">';

print '<table class="noborder allwidth">'."\n";
print '<tr class="liste_titre">'."\n";
print '<td>'.$langs->trans("Parameters").'</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'.$langs->trans("Value").'</td>'."\n";
print '</tr>'."\n";

// Show DAY OFF
$var=!$var;
print '<tr '.$bc[$var].'><td>';
print $langs->trans("ShowDayOff");
print '&nbsp; (<strong>'.$langs->trans("PlannedshiftOnly").'</strong>) ';
print '</td>';
print '<td align="center">&nbsp;</td>';
print '<td align="right">';
if (empty($conf->global->STAFF_SHOW_DAY_OFF))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_STAFF_SHOW_DAY_OFF&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_STAFF_SHOW_DAY_OFF&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>';

// Show Planned shifts instructions
$var=!$var;
print '<tr '.$bc[$var].'><td>';
print $langs->trans("ShowPlannedShiftInstructions").'</td>';
print '<td align="center">&nbsp;</td>';
print '<td align="right">';
if (empty($conf->global->SHOW_PLANNED_SHIFT_INSTRUCTIONS))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_SHOW_PLANNED_SHIFT_INSTRUCTIONS&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_SHOW_PLANNED_SHIFT_INSTRUCTIONS&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>';

// Show more details
$var=!$var;
print '<tr '.$bc[$var].'>'."\n";
print '<td>'.$langs->trans("ShowMoreDetails");
print '&nbsp; (<strong>'.$langs->trans("DetailsList").'</strong>) ';
print '</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'."\n";
if (empty($conf->global->TIMESHEET_SHOW_MORE_DETAILS))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_TIMESHEET_SHOW_MORE_DETAILS&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_TIMESHEET_SHOW_MORE_DETAILS&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>'."\n";

// Timesheet color
$var=!$var;
$disable = empty($conf->global->TIMESHEET_USE_MULTI_COLORS);
$disable_class = $disable ? '' : 'disabled';
$nopointerevents_class = $disable ? '' : ' nopointerevents';
$disable_title = $disable ? '' : ' title="'.$langs->trans("DisabledPleaseSwitchOffMultiColors").'"';
print '<tr '.$bc[$var].$disable_title.'>'."\n";
print '<td class="'.$disable_class.'">'.$langs->trans("TimesheetColor");
print '&nbsp; ('.$langs->trans("Default").': <strong>f8f8f8</strong>) ';
print '</td>'."\n";
print '<td align="center" class="'.$disable_class.'">&nbsp;</td>'."\n";
print '<td align="right" class="'.$disable_class.$nopointerevents_class.'">'."\n";
print $formother->selectColor(colorArrayToHex(colorStringToArray($conf->global->TIMESHEET_BACK_COLOR,array()),''),'TIMESHEET_BACK_COLOR','formcolor',1);
print '</td></tr>'."\n";

// Planned shift color
$var=!$var;
print '<tr '.$bc[$var].$disable_title.'>'."\n";
print '<td class="'.$disable_class.'">'.$langs->trans("PlannedShiftColor");
print '&nbsp; ('.$langs->trans("Default").': <strong>aaff56</strong>) ';
print '</td>'."\n";
print '<td align="center" class="'.$disable_class.'">&nbsp;</td>'."\n";
print '<td align="right" class="'.$disable_class.$nopointerevents_class.'">'."\n";
print $formother->selectColor(colorArrayToHex(colorStringToArray($conf->global->PLANNED_SHIFT_BACK_COLOR,array()),''),'PLANNED_SHIFT_BACK_COLOR','formcolor',1);
print '</td></tr>'."\n";

// Use multi colors
$var=!$var;
print '<tr '.$bc[$var].'><td>';
print $langs->trans("UseMultiColors");
//print '&nbsp; (<strong>'.$langs->trans("AdminOnly").'</strong>) ';
print '</td>';
print '<td align="center">&nbsp;</td>';
print '<td align="right">';
if (empty($conf->global->TIMESHEET_USE_MULTI_COLORS))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_TIMESHEET_USE_MULTI_COLORS&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_TIMESHEET_USE_MULTI_COLORS&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>';

print "</table><br>\n";

/*
 * Timesheets settings
 */

print load_fiche_titre($langs->trans("TimesheetsSettings"), '', 'title_setup');

$var=true;

print '<table class="noborder allwidth">'."\n";
print '<tr class="liste_titre">'."\n";
print '<td>'.$langs->trans("Parameters").'</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'.$langs->trans("Value").'</td>'."\n";
print '</tr>'."\n";

// Add afternoon time on timesheet creation
$var=!$var;
print '<tr '.$bc[$var].'><td>';
print $langs->trans("AddAfternoonTimeOnTimesheetCreation").'</td>';
print '<td align="center">&nbsp;</td>';
print '<td align="right">';
if (empty($conf->global->TIMESHEET_ADD_AFTERNOON_TIME_ON_CREATION))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_TIMESHEET_ADD_AFTERNOON_TIME_ON_CREATION&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_TIMESHEET_ADD_AFTERNOON_TIME_ON_CREATION&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>';

// Enable Timesheet quick shortcut
$var=!$var;
print '<tr '.$bc[$var].'><td>';
print $langs->trans("EnableTimesheetQuickShortcut").'</td>';
print '<td align="center">&nbsp;</td>';
print '<td align="right">';
if (empty($conf->global->ENABLE_TIMESHEET_QUICK_SHORTCUT))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_ENABLE_TIMESHEET_QUICK_SHORTCUT&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_ENABLE_TIMESHEET_QUICK_SHORTCUT&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>';

// Hide sub menu by default
$var=!$var;
print '<tr '.$bc[$var].'><td>';
print $langs->trans("HideSubMenuByDefault").'</td>';
print '<td align="center">&nbsp;</td>';
print '<td align="right">';
if (empty($conf->global->HIDE_SUBMENU_BY_DEFAULT))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_HIDE_SUBMENU_BY_DEFAULT&amp;mainmenu=home&amp;leftmenu=setup&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_HIDE_SUBMENU_BY_DEFAULT&amp;mainmenu=home&amp;leftmenu=setup&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>';

// Reset Timesheets on payment delete
$var=!$var;
print '<tr '.$bc[$var].'><td>';
print $langs->trans("ResetTimesheetsOnPaymentDelete");
print '&nbsp; (<strong>'.$langs->trans("ResetTimesheetsWarning").'</strong>)';
print '</td>';
print '<td align="center">&nbsp;</td>';
print '<td align="right">';
if (empty($conf->global->STAFF_RESET_TIMESHEETS_ON_PAYMENT_DELETE))
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_STAFF_RESET_TIMESHEETS_ON_PAYMENT_DELETE&amp;mainmenu=home&amp;leftmenu=setup&amp;value=1">'.img_picto($langs->trans("Disabled"),'switch_off').'</a>';
}
else
{
    print '<a href="'.$_SERVER['PHP_SELF'].'?action=set_STAFF_RESET_TIMESHEETS_ON_PAYMENT_DELETE&amp;mainmenu=home&amp;leftmenu=setup&amp;value=0">'.img_picto($langs->trans("Enabled"),'switch_on').'</a>';
}
print '</td></tr>';

// Timesheet Default View
$var=!$var;
print '<tr '.$bc[$var].'>'."\n";
print '<td>'.$langs->trans("TimesheetDefaultView").'</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'."\n";
$tmplist=array('show_month'=>$langs->trans("StaffViewCal"), 'show_week'=>$langs->trans("StaffViewWeek"), 'show_day'=>$langs->trans("StaffViewDay")/*, 'show_list'=>$langs->trans("StaffViewList"), 'show_peruser'=>$langs->trans("StaffViewPerUser")*/);
print $form->selectarray('TIMESHEET_DEFAULT_VIEW', $tmplist, $conf->global->TIMESHEET_DEFAULT_VIEW);
print '</td></tr>'."\n";

// Planned shift ref prefix
$var=!$var;
print '<tr '.$bc[$var].'>'."\n";
print '<td>'.$langs->trans("PlannedShiftRefPrefix").'</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'."\n";
print '<input size="16" type="text" class="flat" name="PLANNED_SHIFT_REF_PREFIX" value="'.$conf->global->PLANNED_SHIFT_REF_PREFIX.'">';
print '</td></tr>'."\n";

// Total hours Hour suffix
$var=!$var;
print '<tr '.$bc[$var].'>'."\n";
print '<td>'.$langs->trans("HourSuffix").'</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'."\n";
print '<input size="16" type="text" class="flat" name="TOTAL_HOURS_HOUR_SUFFIX" value="'.$conf->global->TOTAL_HOURS_HOUR_SUFFIX.'">';
print '</td></tr>'."\n";

// Total hours Minutes suffix
$var=!$var;
print '<tr '.$bc[$var].'>'."\n";
print '<td>'.$langs->trans("MinSuffix").'</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'."\n";
print '<input size="16" type="text" class="flat" name="TOTAL_HOURS_MIN_SUFFIX" value="'.$conf->global->TOTAL_HOURS_MIN_SUFFIX.'">';
print '</td></tr>'."\n";

// Planned shift submit form shifts number
$var=!$var;
print '<tr '.$bc[$var].'>'."\n";
print '<td>'.$langs->trans("PsSubmitFormShiftsNumber");
print '&nbsp; ('.$langs->trans("Default").': <strong>2</strong>) ';
print '</td>'."\n";
print '<td align="center">&nbsp;</td>'."\n";
print '<td align="right">'."\n";
print '<input type="number" min="1" max="4" class="flat" name="PS_FORM_SHIFTS_NUMBER" value="'.$conf->global->PS_FORM_SHIFTS_NUMBER.'">';
print '</td></tr>'."\n";

print '</table>';

dol_fiche_end();

print '<div class="center"><input class="button" type="submit" name="save" value="'.dol_escape_htmltag($langs->trans("Save")).'"></div>';

print '</form>';

// Page end
dol_fiche_end();
llxFooter();
