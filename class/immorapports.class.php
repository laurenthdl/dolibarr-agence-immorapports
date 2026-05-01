<?php
declare(strict_types=1);

if (!class_exists('CommonObject')) {
    require_once DOL_DOCUMENT_ROOT . '/core/class/commonobject.class.php';
}

class ImmoRapportConfig extends CommonObject
{
    public $table_element = 'llx_immo_rapport_config';
    public $element = 'immorapportconfig';
    public $ref;
    public $label;
    public $entity;
    public $type_rapport;
    public $periode;
    public $filtres;
    public $colonnes;
    public $graphique;
    public $envoi_auto;
    public $email_destinataires;
    public $fk_user_creat;
    public $fk_user_modif;
    public $tms;
    public $date_creation;

    protected $fields = array(
        'rowid' => array('type' => 'integer', 'label' => 'ID', 'enabled' => 1, 'visible' => 1, 'position' => 10, 'notnull' => 1),
        'ref' => array('type' => 'varchar(30)', 'label' => 'Ref', 'enabled' => 1, 'visible' => 1, 'position' => 20, 'notnull' => 1),
        'label' => array('type' => 'varchar(255)', 'label' => 'Label', 'enabled' => 1, 'visible' => 1, 'position' => 30),
        'entity' => array('type' => 'integer', 'label' => 'Entity', 'enabled' => 1, 'visible' => 0, 'default' => 1, 'position' => 40),
        'type_rapport' => array('type' => 'varchar(50)', 'label' => 'TypeRapport', 'enabled' => 1, 'visible' => 1, 'position' => 50),
        'periode' => array('type' => 'varchar(20)', 'label' => 'Periode', 'enabled' => 1, 'visible' => 1, 'position' => 60),
        'filtres' => array('type' => 'text', 'label' => 'Filtres', 'enabled' => 1, 'visible' => 1, 'position' => 70),
        'colonnes' => array('type' => 'text', 'label' => 'Colonnes', 'enabled' => 1, 'visible' => 1, 'position' => 80),
        'graphique' => array('type' => 'smallint', 'label' => 'Graphique', 'enabled' => 1, 'visible' => 1, 'default' => 0, 'position' => 90),
        'envoi_auto' => array('type' => 'smallint', 'label' => 'EnvoiAuto', 'enabled' => 1, 'visible' => 1, 'default' => 0, 'position' => 100),
        'email_destinataires' => array('type' => 'text', 'label' => 'EmailDestinataires', 'enabled' => 1, 'visible' => 1, 'position' => 110),
        'fk_user_creat' => array('type' => 'integer', 'label' => 'UserCreat', 'enabled' => 1, 'visible' => -2, 'position' => 120),
        'fk_user_modif' => array('type' => 'integer', 'label' => 'UserModif', 'enabled' => 1, 'visible' => -2, 'position' => 130),
        'tms' => array('type' => 'timestamp', 'label' => 'DateUpdate', 'enabled' => 1, 'visible' => -2, 'position' => 140),
        'date_creation' => array('type' => 'datetime', 'label' => 'DateCreation', 'enabled' => 1, 'visible' => -2, 'position' => 150),
    );

    public function __construct(DoliDB $db)
    {
        $this->db = $db;
    }

    public function getDefaultFilters(): array
    {
        return [
            'periode' => $this->periode ?? 'mensuel',
            'date_debut' => date('Y-m-01'),
            'date_fin' => date('Y-m-t'),
        ];
    }

    public function isGraphiqueEnabled(): bool
    {
        return (bool) ($this->graphique ?? 0);
    }

    public function shouldSendAuto(): bool
    {
        return (bool) ($this->envoi_auto ?? 0);
    }

    public function getNextNumRef(): string
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(ref FROM '.*-([0-9]+)$') AS INTEGER)) as maxref FROM " . $this->db->prefix() . $this->table_element;
        $resql = $this->db->query($sql);
        $num = ($resql && ($obj = $this->db->fetch_object($resql))) ? ((int) $obj->maxref + 1) : 1;

        return 'RPT-' . date('Y') . '-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }
}
