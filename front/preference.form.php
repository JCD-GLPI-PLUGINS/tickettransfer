<?php

include('../../../inc/includes.php');

Session::checkLoginUser();
Session::checkRight(PluginTickettransferProfile::RIGHTNAME, PluginTickettransferProfile::RIGHT_PREFERENCES);

$userId = Session::getLoginUserID();
$postedUserId = (int) ($_POST['users_id'] ?? 0);
if ($postedUserId <= 0 || $postedUserId !== $userId) {
    throw new \Glpi\Exception\Http\AccessDeniedHttpException();
}

if (isset($_POST['update_prefs'])) {
    if (PluginTickettransferPreference::saveUserPreferences($userId, $_POST)) {
        Session::addMessageAfterRedirect(__('Préférences mises à jour.', 'tickettransfer'), true, INFO);
    } else {
        Session::addMessageAfterRedirect(__('Échec de la mise à jour des préférences.', 'tickettransfer'), true, ERROR);
    }
}

/** @var array $CFG_GLPI */
global $CFG_GLPI;
$redirect = $CFG_GLPI['root_doc'] . '/front/preference.php';
Html::redirect($redirect);
