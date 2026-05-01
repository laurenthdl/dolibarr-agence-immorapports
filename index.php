<?php
declare(strict_types=1);
require_once __DIR__ . '/../../main.inc.php';
require_once __DIR__ . '/class/immorapports.class.php';
$langs->load("immorapports@immorapports");
$action = GETPOST('action', 'aZ09'); $id = GETPOST('id', 'int');
if ($action === 'delete' && $id > 0) {
    $object = new ImmoRapportConfig($db);
    if ($object->fetch($id) > 0) { $object->delete($user); setEventMessages('Supprime', null, 'mesgs'); }
    header("Location: " . $_SERVER["PHP_SELF"]); exit;
}
llxHeader('', 'Rapports');
print load_fiche_titre('Tableau de bord des rapports', '', 'company.png');
print '<div class="tabsAction"><a class="butAction" href="card.php?action=create">Nouvelle configuration</a></div><br>';
$sql = "SELECT rowid, ref, label, type_rapport, periode, graphique, envoi_auto FROM " . $db->prefix() . "immo_rapport_config ORDER BY date_creation DESC";
$resql = $db->query($sql);
print '<table class="noborder centpercent liste"><tr class="liste_titre"><th>Ref</th><th>Libelle</th><th>Type</th><th>Periode</th><th>Graphique</th><th>Envoi auto</th><th class="center">Actions</th></tr>';
if ($resql) { while ($obj = $db->fetch_object($resql)) {
    print '<tr class="oddeven"><td><a href="card.php?id=' . $obj->rowid . '">' . $obj->ref . '</a></td>';
    print '<td>' . dol_escape_htmltag($obj->label) . '</td>';
    print '<td>' . dol_escape_htmltag($obj->type_rapport) . '</td>';
    print '<td>' . dol_escape_htmltag($obj->periode) . '</td>';
    print '<td>' . ($obj->graphique ? 'Oui' : 'Non') . '</td>';
    print '<td>' . ($obj->envoi_auto ? 'Oui' : 'Non') . '</td>';
    print '<td class="center"><a href="card.php?action=edit&id=' . $obj->rowid . '">' . img_edit() . '</a> <a href="' . $_SERVER["PHP_SELF"] . '?action=delete&id=' . $obj->rowid . '&token=' . newToken() . '" onclick="return confirm(\'Supprimer ?\')">' . img_delete() . '</a></td></tr>';
}}
print '</table>'; llxFooter();