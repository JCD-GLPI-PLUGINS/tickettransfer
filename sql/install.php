<?php

class PluginTickettransferInstall
{
    /**
     * Install plugin database schema and defaults.
     *
     * @return bool
     */
    public static function install(): bool
    {
        global $DB;

        foreach (glob(__DIR__ . '/../inc/*.class.php') as $filepath) {
            if (preg_match("/inc.(.+)\.class.php/", $filepath) !== 0) {
                include_once $filepath;
            }
        }

        $migration = new Migration(PLUGIN_TICKETTRANSFER_VERSION);

        $charset = DBConnection::getDefaultCharset();
        $collation = DBConnection::getDefaultCollation();
        $keySign = DBConnection::getDefaultPrimaryKeySignOption();

        // Config table
        $configTable = 'glpi_plugin_tickettransfer_configs';
        if (!$DB->tableExists($configTable)) {
            $query = <<<SQL
                CREATE TABLE `$configTable` (
                    `id` int $keySign NOT NULL auto_increment,
                    `change_status_on_transfer` tinyint NOT NULL DEFAULT '0',
                    `transfer_status` int NOT NULL DEFAULT '4',
                    `allow_pref_status` tinyint NOT NULL DEFAULT '1',
                    `allow_modal_status` tinyint NOT NULL DEFAULT '1',
                    `notificationtemplates_id` int $keySign NOT NULL DEFAULT '0',
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation} ROW_FORMAT=DYNAMIC;
SQL;
            $DB->doQuery($query);

            $DB->insert($configTable, [
                'change_status_on_transfer' => 0,
                'transfer_status'           => 4,
                'allow_pref_status'         => 1,
                'allow_modal_status'        => 1,
                'notificationtemplates_id'  => 0,
            ]);
        } else {
            if (!$DB->fieldExists($configTable, 'change_status_on_transfer')) {
                $migration->addField($configTable, 'change_status_on_transfer', 'bool', ['value' => 0]);
            }
            if (!$DB->fieldExists($configTable, 'transfer_status')) {
                $migration->addField($configTable, 'transfer_status', 'integer', ['value' => 4]);
            }
            if (!$DB->fieldExists($configTable, 'allow_pref_status')) {
                $migration->addField($configTable, 'allow_pref_status', 'bool', ['value' => 1]);
            }
            if (!$DB->fieldExists($configTable, 'allow_modal_status')) {
                $migration->addField($configTable, 'allow_modal_status', 'bool', ['value' => 1]);
            }
            if (!$DB->fieldExists($configTable, 'notificationtemplates_id')) {
                $migration->addField($configTable, 'notificationtemplates_id', 'integer', ['value' => 0]);
            }
        }

        // Preferences table
        $prefTable = 'glpi_plugin_tickettransfer_preferences';
        if (!$DB->tableExists($prefTable)) {
            $query = <<<SQL
                CREATE TABLE `$prefTable` (
                    `id` int $keySign NOT NULL auto_increment,
                    `users_id` int $keySign NOT NULL DEFAULT '0',
                    `assign_on_transfer` tinyint NOT NULL DEFAULT '1',
                    `replace_on_transfer` tinyint NOT NULL DEFAULT '1',
                    `change_status_on_transfer` tinyint NOT NULL DEFAULT '0',
                    `transfer_status` int NOT NULL DEFAULT '4',
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `users_id` (`users_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation} ROW_FORMAT=DYNAMIC;
SQL;
            $DB->doQuery($query);
        } else {
            if (!$DB->fieldExists($prefTable, 'change_status_on_transfer')) {
                $migration->addField($prefTable, 'change_status_on_transfer', 'bool', ['value' => 0]);
            }
            if (!$DB->fieldExists($prefTable, 'transfer_status')) {
                $migration->addField($prefTable, 'transfer_status', 'integer', ['value' => 4]);
            }
            $migration->addKey($prefTable, 'users_id', 'users_id', 'UNIQUE');
        }

        // Transfers table: one row per transfer, keeps the comment sent by mail. The ticket history line
        // points to it (glpi_logs.new_id) and shows that comment in an (i) bubble.
        $transferTable = 'glpi_plugin_tickettransfer_transfers';
        if (!$DB->tableExists($transferTable)) {
            $query = <<<SQL
                CREATE TABLE `$transferTable` (
                    `id` int $keySign NOT NULL auto_increment,
                    `tickets_id` int $keySign NOT NULL DEFAULT '0',
                    `users_id` int $keySign NOT NULL DEFAULT '0',
                    `comment` text,
                    `date_creation` timestamp NULL DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `tickets_id` (`tickets_id`),
                    KEY `users_id` (`users_id`),
                    KEY `date_creation` (`date_creation`)
                ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation} ROW_FORMAT=DYNAMIC;
SQL;
            $DB->doQuery($query);

            // Transfers logged before this table were plain messages with an empty "Field" column: they now read
            // "Transfert de ticket" too. Their comment was never stored, so they get no (i) bubble.
            $DB->update(
                'glpi_logs',
                [
                    'itemtype_link' => PluginTickettransferTransfer::class,
                    'linked_action' => PluginTickettransferTransfer::HISTORY_TRANSFER,
                ],
                [
                    'itemtype'      => Ticket::class,
                    'itemtype_link' => '',
                    'linked_action' => Log::HISTORY_LOG_SIMPLE_MESSAGE,
                    'OR'            => [
                        ['new_value' => ['LIKE', PluginTickettransferTransfer::LEGACY_HISTORY_PATTERN]],
                        ['new_value' => ['LIKE', PluginTickettransferTransfer::HISTORY_PATTERN]],
                    ],
                ]
            );
        }

        if (class_exists(PluginTickettransferProfile::class)) {
            PluginTickettransferProfile::install($migration);
        }

        $migration->executeMigration();

        // Create the default notification template (editable in GLPI) and
        // associate it with the plugin if no template is configured yet.
        self::installNotificationTemplate();

        return true;
    }

    /**
     * Modèle du mail de transfert : créé à l'installation et choisi dans les réglages s'il n'y en a aucun. À la mise à
     * jour, un modèle encore dans le texte livré avant reçoit le texte actuel ; un modèle modifié est gardé.
     *
     * @return void
     */
    public static function installNotificationTemplate(): void
    {
        global $DB;

        $configTable = 'glpi_plugin_tickettransfer_configs';
        if (!$DB->tableExists($configTable) || !$DB->fieldExists($configTable, 'notificationtemplates_id', false)) {
            return;
        }

        $def = PluginTickettransferConfig::mailDefs()['transfer'];
        $ids = PluginTickettransferConfig::mailTemplateIds();
        if ($ids === []) {
            $id = PluginTickettransferMailtemplate::create('Transfert de ticket', 'Ticket', PluginTickettransferConfig::MAIL_TEMPLATE_COMMENT, $def);
            if ($id <= 0) {
                return;
            }
            $ids = [$id];
        }

        // Modèle vidé de sa traduction : il reprend le texte du plugin.
        if (PluginTickettransferMailtemplate::translation($ids[0]) === null) {
            $DB->insert('glpi_notificationtemplatetranslations', [
                'notificationtemplates_id' => $ids[0],
                'language'                 => '',
                'subject'                  => $def['subject'],
                'content_text'             => $def['text'],
                'content_html'             => $def['html'],
            ]);
        }

        $config = $DB->request([
            'SELECT' => ['id', 'notificationtemplates_id'],
            'FROM'   => $configTable,
            'LIMIT'  => 1,
        ])->current();
        $chosen = (int) ($config['notificationtemplates_id'] ?? 0);

        foreach (array_unique(array_merge($ids, [$chosen])) as $id) {
            PluginTickettransferMailtemplate::upgrade([['id' => $id] + $def]);
        }

        if (is_array($config) && ($chosen === 0 || countElementsInTable('glpi_notificationtemplates', ['id' => $chosen]) === 0)) {
            $DB->update($configTable, ['notificationtemplates_id' => $ids[0]], ['id' => (int) $config['id']]);
        }
    }

    /**
     * Remove plugin database schema.
     *
     * @return bool
     */
    public static function uninstall(): bool
    {
        foreach (glob(__DIR__ . '/../inc/*.class.php') as $filepath) {
            if (preg_match("/inc.(.+)\.class.php/", $filepath) !== 0) {
                include_once $filepath;
            }
        }

        global $DB;

        // Remove the plugin notification template (and its translations).
        $marker = 'Created by the plugin tickettransfer';
        foreach ($DB->request([
            'SELECT' => 'id',
            'FROM'   => 'glpi_notificationtemplates',
            'WHERE'  => ['comment' => $marker],
        ]) as $row) {
            $templateId = (int) $row['id'];
            $DB->delete('glpi_notificationtemplatetranslations', ['notificationtemplates_id' => $templateId]);
            $DB->delete('glpi_notificationtemplates', ['id' => $templateId]);
        }

        // Transfer lines of ticket histories go back to plain messages, so they stay readable without the plugin
        // (their comment goes away with the transfers table).
        $DB->update(
            'glpi_logs',
            [
                'itemtype_link' => '',
                'linked_action' => Log::HISTORY_LOG_SIMPLE_MESSAGE,
                'new_id'        => null,
            ],
            ['itemtype_link' => PluginTickettransferTransfer::class]
        );

        $migration = new Migration(PLUGIN_TICKETTRANSFER_VERSION);
        $migration->dropTable('glpi_plugin_tickettransfer_transfers');
        $migration->dropTable('glpi_plugin_tickettransfer_preferences');
        $migration->dropTable('glpi_plugin_tickettransfer_configs');
        $migration->executeMigration();

        if (class_exists(PluginTickettransferProfile::class)) {
            PluginTickettransferProfile::removeRights();
        }

        return true;
    }
}
