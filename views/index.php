<!DOCTYPE html>
<html>
<head>
    <title>IP Info Test</title>
</head>
<body>
    <h1>IP check</h1>

    <!-- Форма ввода IP -->
    <form method="post">
        <input type="text" name="ip" placeholder="Write an IP" value="<?php echo htmlspecialchars($_POST['ip'] ?? ''); ?>">
        <button type="submit">Check</button>
        <?php if (!empty($data)) : ?>
            <button type="submit" name="add_favorite" value="1">Add to favorites</button>
        <?php endif; ?>
    </form>

    <!-- Ошибки -->
    <?php if (!empty($error)) : ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- Таблица с информацией об IP -->
    <?php if (!empty($data)) : ?>
        <h2>Information about this IP:</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>Key</th><th>Value</th></tr>
            <?php foreach ($data as $key => $value) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($key); ?></td>
                    <td><?php echo htmlspecialchars($value); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <!-- Таблица избранных IP -->
    <?php if (!empty($favorites)) : ?>
        <h2>Favorite IPs:</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>IP</th><th>Country</th><th>Region</th><th>City</th><th>Timezone</th></tr>
            <?php foreach ($favorites as $fav) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($fav['query'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($fav['country'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($fav['regionName'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($fav['city'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($fav['timezone'] ?? ''); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

</body>
</html>
