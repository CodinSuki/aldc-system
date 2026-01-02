<?php include "../config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>ALDC Properties</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<header class="bg-green-700 text-white p-4">
    <h1 class="text-xl font-semibold">
        Alderite Land Development Corporation
    </h1>
</header>

<main class="max-w-6xl mx-auto mt-8 bg-white p-6 rounded shadow">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-bold">Property Listings</h2>
        <a href="add_property.php"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            + Add Property
        </a>
    </div>

    <table class="w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Location</th>
                <th class="p-2 border">Size</th>
                <th class="p-2 border">Price</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM properties");

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr class="hover:bg-gray-50">
                <td class="p-2 border"><?= $row['property_name'] ?></td>
                <td class="p-2 border"><?= $row['property_type'] ?></td>
                <td class="p-2 border"><?= $row['location'] ?></td>
                <td class="p-2 border"><?= $row['size'] ?></td>
                <td class="p-2 border">
                    ₱<?= number_format($row['price'], 2) ?>
                </td>
                <td class="p-2 border">
                    <?= $row['status'] ?>
                </td>
                <td class="p-2 border">
                    <a href="edit_property.php?id=<?= $row['property_id'] ?>"
                       class="text-blue-600 hover:underline">Edit</a>
                    |
                    <a href="delete_property.php?id=<?= $row['property_id'] ?>"
                       class="text-red-600 hover:underline"
                       onclick="return confirm('Delete this property?')">
                       Delete
                    </a>
                </td>
            </tr>
        <?php } ?>

        </tbody>
    </table>

</main>

</body>
</html>
