<?php

if (!defined('GLPI_ROOT')) {
    include '../../../inc/includes.php';
}

$from_tab = $GLOBALS['PLUGIN_TICKETTRANSFER_FROM_TAB'] ?? false;

// Plugin configuration is reserved to super-admins (core config right).
Session::checkRight('config', UPDATE);

$configItem = PluginTickettransferConfig::getInstance();
$config = PluginTickettransferConfig::getConfig();
$csrf_token = Session::getNewCSRFToken(true);

$form_action = $configItem->getFormURL();
if ($from_tab) {
    $form_action .= '?forcetab=' . urlencode('PluginTickettransferConfig$1');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (
        empty($_POST['_glpi_csrf_token'])
        || !defined('GLPI_VERSION')
        || version_compare((string) GLPI_VERSION, '11.0.0', '<')
    ) {
        Session::checkCSRF($_POST, true);
    }
}

// Carte « Modèles de mails », en bas de la page : son propre formulaire.
if (PluginTickettransferMailtemplate::handlePost(PluginTickettransferConfig::mailDefs())) {
    Html::back();
}

if (isset($_POST['update'])) {
    if (PluginTickettransferConfig::updateConfig($_POST)) {
        Session::addMessageAfterRedirect(__('Configuration mise à jour.', 'tickettransfer'), true, INFO);
    } else {
        Session::addMessageAfterRedirect(__('Échec de la mise à jour.', 'tickettransfer'), true, ERROR);
    }
    Html::back();
}

if (!$from_tab) {
    Html::header(
        PluginTickettransferConfig::getTypeName(1),
        $_SERVER['PHP_SELF'],
        'config',
        'plugins'
    );
    Html::displayMessageAfterRedirect();
}

$cfgChangeStatus = !empty($config['change_status_on_transfer']);
$cfgTransferStatus = (int) ($config['transfer_status'] ?? 4);
$cfgAllowPref = !isset($config['allow_pref_status']) || !empty($config['allow_pref_status']);
$cfgAllowModal = !isset($config['allow_modal_status']) || !empty($config['allow_modal_status']);

$tags = [
    '###ticket.id##' => __('Ticket : ID', 'tickettransfer'),
    '##ticket.title##' => __('Ticket : Titre', 'tickettransfer'),
    '##ticket.url##' => __('Ticket : Lien (URL)', 'tickettransfer'),
    '##transfer.author##' => __('Transfert : Auteur', 'tickettransfer'),
    '##transfer.recipients##' => __('Transfert : Destinataires', 'tickettransfer'),
    '##transfer.comment##' => __('Transfert : Commentaire', 'tickettransfer'),
];

\Glpi\Application\View\TemplateRenderer::getInstance()->display('@tickettransfer/config.html.twig', [
    'action' => $form_action,
    'id' => $configItem->fields['id'] ?? 1,
    'change_status' => $cfgChangeStatus,
    'transfer_status' => $cfgTransferStatus,
    'allow_pref' => $cfgAllowPref,
    'allow_modal' => $cfgAllowModal,
    'notification_template' => (int)($config['notificationtemplates_id'] ?? 0),
    'tags' => $tags,
    'csrf_token' => $csrf_token,
]);
echo "<div class='container-fluid'>" . PluginTickettransferMailtemplate::card(PluginTickettransferConfig::mailDefs(), $form_action) . '</div>';

$toggleJs = <<<JS
(function() {
    var cb = document.getElementById('tickettransfer_config_change_status');
    var wrap = document.getElementById('tickettransfer_config_transfer_status_wrap');
    if (!cb || !wrap) {
        return;
    }
    var toggle = function() {
        wrap.style.display = cb.checked ? '' : 'none';
    };
    cb.addEventListener('change', toggle);
    toggle();
})();
JS;
echo Html::scriptBlock($toggleJs);

$tagsJs = <<<JS
(function() {
    var btn = document.getElementById('tickettransfer-tags-toggle');
    var icon = document.getElementById('tickettransfer-tags-icon');
    var wrap = document.getElementById('tickettransfer-tags-wrap');
    if (!btn || !icon || !wrap) {
        return;
    }
    btn.addEventListener('click', function() {
        var open = wrap.style.display === 'none';
        wrap.style.display = open ? '' : 'none';
        icon.innerHTML = open ? '&darr;' : '&uarr;';
    });
})();
JS;
echo Html::scriptBlock($tagsJs);

if (!$from_tab) {
    Html::footer();
}
