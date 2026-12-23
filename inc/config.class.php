<?php

class PluginTickettransferConfig extends CommonDBTM
{
    public static string $rightname = PluginTickettransferProfile::RIGHTNAME;
    private static $_instance = null;

    /** Commentaire du modèle de mail créé par le plugin : c'est lui qui le désigne. */
    public const MAIL_TEMPLATE_COMMENT = 'Created by the plugin tickettransfer';

    public static function getTypeName($nb = 0)
    {
        return __('Configuration du transfert de ticket', 'tickettransfer');
    }

    public static function getTable($classname = null)
    {
        return 'glpi_plugin_tickettransfer_configs';
    }

    public static function getDefaultConfig(): array
    {
        return [
            'id'                        => 1,
            'change_status_on_transfer' => 0,
            'transfer_status'           => 4,
            'allow_pref_status'         => 1,
            'allow_modal_status'        => 1,
            'notificationtemplates_id'  => 0,
        ];
    }

    public static function getConfig(): array
    {
        /** @var DBmysql $DB */
        global $DB;

        $config = $DB->request([
            'SELECT' => '*',
            'FROM'   => self::getTable(),
            'LIMIT'  => 1,
        ])->current();

        if (!$config) {
            $config = self::getDefaultConfig();
        }

        return $config;
    }

    public static function getInstance()
    {
        if (!isset(self::$_instance)) {
            self::$_instance = new self();
            if (!self::$_instance->getFromDB(1)) {
                self::$_instance->getEmpty();
            }
        }
        return self::$_instance;
    }

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        // Plugin configuration is reserved to super-admins (core config right).
        if ($item->getType() === 'Config') {
            if (Session::haveRight('config', UPDATE)) {
                return self::createTabEntry(__('Transfert de ticket', 'tickettransfer'), 0, null, 'ti ti-user-share');
            }
        }
        return '';
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item->getType() === 'Config') {
            if (Session::haveRight('config', UPDATE)) {
                self::showConfigPage();
            } else {
                throw new \Glpi\Exception\Http\AccessDeniedHttpException();
            }
        }
        return true;
    }

    public static function showConfigPage(): void
    {
        $GLOBALS['PLUGIN_TICKETTRANSFER_FROM_TAB'] = true;
        include __DIR__ . '/../front/config.form.php';
        unset($GLOBALS['PLUGIN_TICKETTRANSFER_FROM_TAB']);
    }

    public static function updateConfig(array $input): bool
    {
        $config = self::getConfig();
        $cfgItem = new self();
        $input['id'] = $config['id'] ?? 1;

        $input['change_status_on_transfer'] = !empty($input['change_status_on_transfer']) ? 1 : 0;
        $transferStatus = isset($input['transfer_status']) ? (int) $input['transfer_status'] : 4;
        if (!array_key_exists($transferStatus, Ticket::getAllStatusArray(false))) {
            $transferStatus = 4;
        }
        $input['transfer_status'] = $transferStatus;
        $input['allow_pref_status'] = !empty($input['allow_pref_status']) ? 1 : 0;
        $input['allow_modal_status'] = !empty($input['allow_modal_status']) ? 1 : 0;
        $input['notificationtemplates_id'] = isset($input['notificationtemplates_id'])
            ? (int) $input['notificationtemplates_id']
            : 0;

        if ($cfgItem->getFromDB($input['id'])) {
            return (bool) $cfgItem->update($input);
        }

        return (bool) $cfgItem->add($input + self::getDefaultConfig());
    }

    /** @return int[] numéros des modèles de mails créés par le plugin, le plus ancien d'abord */
    public static function mailTemplateIds(): array
    {
        /** @var DBmysql $DB */
        global $DB;

        $ids = [];
        foreach ($DB->request([
            'SELECT' => 'id',
            'FROM'   => 'glpi_notificationtemplates',
            'WHERE'  => ['comment' => self::MAIL_TEMPLATE_COMMENT],
            'ORDER'  => 'id ASC',
        ]) as $row) {
            $ids[] = (int) $row['id'];
        }
        return $ids;
    }

    /**
     * Modèles de mails du plugin (description : voir PluginTickettransferMailtemplate). Le modèle suivi est celui des
     * réglages s'il vient du plugin, sinon le premier créé.
     */
    public static function mailDefs(): array
    {
        $ids    = self::mailTemplateIds();
        $chosen = (int) (self::getConfig()['notificationtemplates_id'] ?? 0);
        $html   = PluginTickettransferMailtemplate::frame(
            'Ticket transféré',
            PluginTickettransferMailtemplate::p('Bonjour,')
            . PluginTickettransferMailtemplate::p('<b>##transfer.author##</b> vous a transféré ce ticket.')
            . PluginTickettransferMailtemplate::rows([
                ['Ticket', '##ticket.id##'],
                ['Titre', '##ticket.title##'],
                ['Commentaire', '##transfer.comment##'],
            ])
            . PluginTickettransferMailtemplate::button('Ouvrir le ticket', '##ticket.url##')
        );

        return [
            'transfer' => [
                'id'       => in_array($chosen, $ids, true) ? $chosen : ($ids[0] ?? 0),
                'label'    => 'Transfert de ticket',
                'subject'  => '[GLPI] Ticket transféré ###ticket.id##',
                'html'     => $html,
                'text'     => "Bonjour,\n\n"
                    . "Le ticket ###ticket.id## vous a été transféré par ##transfer.author##.\n\n"
                    . "Titre : ##ticket.title##\n"
                    . "Lien  : ##ticket.url##\n\n"
                    . "Commentaire : ##transfer.comment##\n\n"
                    . "--\nE-mail envoyé automatiquement par GLPI lors du transfert d'un ticket.",
                // Texte livré de la 1.0.0 à la 1.1.4.
                'previous' => ['3cc8183dfd9df0a408bb4602819e82ae784167ff'],
            ],
        ];
    }

    /**
     * Balise sans valeur : retire la ligne (« libellé, valeur » d'un tableau en HTML, du texte sinon) où elle est la
     * seule balise. Ailleurs, la balise reste en place.
     */
    public static function dropEmptyTag(string $content, string $tag, bool $html): string
    {
        $tag = preg_quote($tag, '~');
        return preg_replace($html
            ? '~<tr\b[^>]*>(?:(?!</?tr\b|##).)*</td>(?:(?!</?tr\b|##).)*+' . $tag . '(?:(?!</?tr\b|##).)*+</tr>~is'
            : '~^(?:(?!##).)*+' . $tag . '(?:(?!##).)*+(?:\R+|\z)~m', '', $content) ?? $content;
    }
}
