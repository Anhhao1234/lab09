<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Car Model</title>
</head>
<body>
    <h1>Search Car by Model</h1>
    <form action="search_result.php" method="GET">
        <label for="model">Model:</label>
        <input type="text" id="model" name="model" placeholder="e.g. Astra, X3..." required>
        <button type="submit">Search</button>
    </form>
</body>
</html>