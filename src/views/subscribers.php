<h1>Feliratkozók</h1>

<form method="GET" class="filter-bar">

    <div class="filter-left">
        <input type="hidden" name="list_id" value="<?= $listId ?>">

        <input type="text" name="email" placeholder="Email"
               value="<?= $_GET['email'] ?? '' ?>">

        <input type="text" name="name" placeholder="Név"
               value="<?= $_GET['name'] ?? '' ?>">

        <select name="status">
            <option value="">Státusz</option>
            <option value="1" <?= ($_GET['status'] ?? '') === '1' ? 'selected' : '' ?>>Aktív</option>
            <option value="0" <?= ($_GET['status'] ?? '') === '0' ? 'selected' : '' ?>>Inaktív</option>
        </select>
    </div>

    <div class="filter-right">
        <button type="submit">Szűrés</button>

        <a class="reset" href="/list/<?= $listId ?>">
            Reset
        </a>
    </div>

</form>

<?php
function sortLink($label, $field, $listId) {
    $currentSort = $_GET['sort'] ?? '';
    $currentDir = $_GET['dir'] ?? 'asc';

    $dir = 'asc';
    $arrow = '';

    if ($currentSort === $field) {
        if ($currentDir === 'asc') {
            $dir = 'desc';
            $arrow = '↑';
        } else {
            $dir = 'asc';
            $arrow = '↓';
        }
    }

    return "<a href=\"/list/$listId?sort=$field&dir=$dir\">" .
            "$label $arrow</a>";
}
?>

<table border="1" cellpadding="6">
    <tr>
        <th><?= sortLink('Email', 'email', $listId) ?></th>
        <th><?= sortLink('Név', 'name', $listId) ?></th>
        <th><?= sortLink('Dátum', 'date', $listId) ?></th>
        <th>Státusz</th>
    </tr>

    <?php if (empty($subscribers['subscribers'])): ?>
        <tr>
            <td colspan="4">Nincs találat</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($subscribers['subscribers'] as $sub): ?>
        <tr>
            <td><?= $sub['email'] ?></td>
            <td>
                <?= ($sub['mssys_firstname'] ?? '') . ' ' . ($sub['mssys_lastname'] ?? '') ?>
            </td>
            <td><?= $sub['subdate'] ?></td>
            <td>
                <?= $sub['active'] ? 'Aktív' : 'Inaktív' ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<a href="/lists" class="back-link">
    ← Vissza a listákhoz
</a>