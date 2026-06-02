<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Error</title>
    <style>
        body {
            font-family: Arial;
            background: #f8f8f8;
            height: 100vh;
            margin: 0;

            display: flex;
            justify-content: center;
            /* horizontal center */
            align-items: center;
            /* vertical center */
        }

        .error-box {
            background: #fff;
            border-left: 5px solid red;
            padding: 50px;
            max-width: 400px;
            text-align: center;
            /* centers text inside box */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: red;
            margin-bottom: 10px;
        }

        pre {
            background: #eee;
            padding: 10px;
            overflow: auto;
            text-align: left;
        }
    </style>
</head>

<body>

    <div class="error-box">
        <h1>Something went wrong</h1>

        <p><strong>Message:</strong> <?= htmlspecialchars($error['general'] ?? 'Unknown error') ?></p>

        <?php if (!empty($error['errors'])): ?>
            <h3>Details:</h3>
            <pre><?= print_r($error['errors'], true) ?></pre>
        <?php endif; ?>
    </div>

</body>

</html>