**list_إحصائيات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إحصائيات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #0d6efd;
        }
        .text-teal-500 {
            color: #0fc2c9;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 mt-4">
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-teal-500">مرحباً, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="ml-4 text-white hover:text-teal-500">تسجيل خروج</a>
            </div>
        </div>
        <div class="mt-4">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_إحصائيات.php'">إضافة جديد</button>
            <div class="flex justify-end mt-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="بحث...">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
            </div>
        </div>
        <table class="w-full mt-4">
            <thead>
                <tr>
                    <th class="px-4 py-2">العنصر</th>
                    <th class="px-4 py-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        // Fetch API to load records
        async function loadRecords() {
            const response = await fetch('../backend/إحصائيات.php');
            const data = await response.json();
            const records = document.getElementById('records');
            records.innerHTML = '';
            data.forEach((record) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-4 py-2">${record العنصر}</td>
                    <td class="px-4 py-2">
                        <a href="edit_إحصائيات.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                        <button class="ml-4 text-white hover:text-teal-500" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                records.appendChild(row);
            });
        }

        // Search functionality
        function searchRecords() {
            const searchInput = document.getElementById('search');
            const searchValue = searchInput.value;
            fetch('../backend/إحصائيات.php?search=' + searchValue)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach((record) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="px-4 py-2">${record العنصر}</td>
                            <td class="px-4 py-2">
                                <a href="edit_إحصائيات.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="ml-4 text-white hover:text-teal-500" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        // Delete record functionality
        async function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا العنصر؟')) {
                const response = await fetch('../backend/إحصائيات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                });
                if (response.ok) {
                    loadRecords();
                } else {
                    alert('حدث خطأ أثناء الحذف');
                }
            }
        }

        loadRecords();
    </script>
</body>
</html>

**backend/إحصائيات.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search functionality
if (isset($_GET['search'])) {
    $searchValue = $_GET['search'];
    $query = "SELECT * FROM إحصائيات WHERE العنصر LIKE '%$searchValue%'";
} else {
    $query = "SELECT * FROM إحصائيات";
}

// Fetch records
$result = $conn->query($query);
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Output records
echo json_encode($data);

// Delete record functionality
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM إحصائيات WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
}

// Close database connection
$conn->close();
?>