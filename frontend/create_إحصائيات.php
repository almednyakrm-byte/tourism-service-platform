**create_إحصائيات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-white rounded shadow-md p-4">
        <h2 class="text-emerald-600 text-lg font-bold mb-4">إضافة إحصائيات جديدة</h2>
        <form id="create-form" class="space-y-4">
            <div>
                <label for="title" class="text-teal-500 text-sm font-bold">العنوان</label>
                <input type="text" id="title" name="title" class="w-full p-2 text-sm border border-gray-300 rounded focus:outline-none focus:ring focus:ring-emerald-600">
            </div>
            <div>
                <label for="description" class="text-teal-500 text-sm font-bold">الوصف</label>
                <textarea id="description" name="description" class="w-full p-2 text-sm border border-gray-300 rounded focus:outline-none focus:ring focus:ring-emerald-600"></textarea>
            </div>
            <div>
                <label for="value" class="text-teal-500 text-sm font-bold">القيمة</label>
                <input type="number" id="value" name="value" class="w-full p-2 text-sm border border-gray-300 rounded focus:outline-none focus:ring focus:ring-emerald-600">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/إحصائيات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_إحصائيات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/إحصائيات.php**

<?php
// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Connect to database
    $conn = new mysqli('localhost', 'username', 'password', 'database');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare SQL query
    $stmt = $conn->prepare("INSERT INTO إحصائيات (title, description, value) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['title'], $_POST['description'], $_POST['value']);

    // Execute query
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'Error: ' . $stmt->error;
    }

    // Close connection
    $stmt->close();
    $conn->close();
}
?>