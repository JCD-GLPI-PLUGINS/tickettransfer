<?php
/**
 * Règles du plugin Transfert de ticket vérifiées sur un vrai GLPI (base jetable de la CI, plugin installé et activé).
 *
 *  - accès : la fenêtre de transfert refuse un ticket que l'utilisateur ne peut pas consulter ;
 *  - historique : la reprise des lignes reconnaît l'ancien texte et le texte accentué ;
 *  - textes accentués, lien vers la documentation.
 *
 * Usage : php test_regles.php <dossier GLPI>
 */

$glpi = rtrim($argv[1], '/');
chdir($glpi);
require "$glpi/vendor/autoload.php";
$kernel = new \Glpi\Kernel\Kernel();
$kernel->boot();

/** @var DBmysql $DB */
global $DB;

$failures = 0;
$check = static function (string $label, bool $ok, string $detail = '') use (&$failures): void {
    echo ($ok ? 'OK   ' : 'FAIL ') . $label . ($ok || $detail === '' ? '' : " — $detail") . "\n";
    if (!$ok) {
        $failures++;
    }
};
$plugin = "$glpi/plugins/tickettransfer";
defined('GLPI_ROOT') || define('GLPI_ROOT', $glpi);
require_once "$plugin/inc/transfer.class.php";

// --- Accès ----------------------------------------------------------------------------------------------------------
$front = (string) file_get_contents("$plugin/front/ticket.transfer.php");
$posGuard = strpos($front, '!$ticket->canViewItem()');
$posTransfer = strpos($front, "if (isset(\$_POST['transfer']))");
$check('accès : ticket visible exigé', $posGuard !== false);
$check('accès : contrôle avant tout transfert', $posGuard !== false && $posTransfer !== false && $posGuard < $posTransfer);

// --- Historique -----------------------------------------------------------------------------------------------------
$install = (string) file_get_contents("$plugin/sql/install.php");
$check('historique : la reprise lit les deux textes', str_contains($install, 'PluginTickettransferTransfer::HISTORY_PATTERN')
    && str_contains($install, 'PluginTickettransferTransfer::LEGACY_HISTORY_PATTERN'));
$messages = ['Jean Exemple a transfere le ticket a : Marie Exemple', 'Jean Exemple a transféré le ticket à : Marie Exemple'];
$ids = [];
foreach ($messages as $message) {
    $DB->insert('glpi_logs', [
        'itemtype' => 'Ticket', 'items_id' => 999999, 'itemtype_link' => '', 'linked_action' => Log::HISTORY_LOG_SIMPLE_MESSAGE,
        'user_name' => 'CI', 'date_mod' => date('Y-m-d H:i:s'), 'id_search_option' => 0, 'old_value' => '', 'new_value' => $message,
    ]);
    $ids[] = (int) $DB->insertId();
}
$found = count(iterator_to_array($DB->request(['FROM' => 'glpi_logs', 'WHERE' => [
    'id' => $ids,
    'OR' => [
        ['new_value' => ['LIKE', PluginTickettransferTransfer::LEGACY_HISTORY_PATTERN]],
        ['new_value' => ['LIKE', PluginTickettransferTransfer::HISTORY_PATTERN]],
    ],
]]), false));
$check('historique : les deux formes sont reprises', $found === 2, "$found / 2");
$DB->delete('glpi_logs', ['id' => $ids]);

// --- Textes ---------------------------------------------------------------------------------------------------------
$texts = '';
foreach (array_merge(glob("$plugin/*.php"), glob("$plugin/inc/*.php"), glob("$plugin/front/*.php"), glob("$plugin/sql/*.php")) as $file) {
    $texts .= file_get_contents($file);
}
foreach (["'Ticket transfere", "'Veuillez selectionner", "Vous n avez pas", "'Echec de l envoi", "mise a jour", "'Transferer", "apres transfert", "'Gerer"] as $typo) {
    $check("textes : plus de « " . trim($typo, "'") . " »", !str_contains($texts, $typo));
}
$check('setup : lien vers la documentation',
    str_contains((string) file_get_contents("$plugin/setup.php"), "'homepage'     => 'https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/tickettransfer/src/branch/GLPI_12/docs/index.md'"));

echo $failures === 0 ? "\nToutes les règles sont respectées.\n" : "\n$failures règle(s) en échec.\n";
exit($failures === 0 ? 0 : 1);
