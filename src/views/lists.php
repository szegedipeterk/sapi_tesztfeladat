<h1>Listák</h1>

<table>
    <tr>
        <th>Név</th>
    </tr>

    <?php foreach ($lists['data'] as $list): ?>
        <tr>
            <td>
                <a href="/list/<?= $list['listId'] ?>">
                    <?= $list['name'] ?>
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>