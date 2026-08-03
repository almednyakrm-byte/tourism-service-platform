**edit_إحصائيات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via AJAX
$js = "
<script>
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: '../backend/إحصائيات.php?id=" . $id . "',
            dataType: 'json',
            success: function(data) {
                $('#id').val(data.id);
                $('#field1').val(data.field1);
                $('#field2').val(data.field2);
                // Add more fields as needed
            }
        });
    });
</script>
";

// Output HTML
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة إحصائيات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-emerald-600 mb-4">تعديل إحصائيات</h1>
        <form id="edit-form" class="bg-white p-4 rounded shadow-md">
            <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
            <div class="mb-4">
                <label for="field1" class="block text-sm font-medium text-gray-700">Field 1:</label>
                <input type="text" id="field1" name="field1" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-emerald-600" placeholder="Field 1">
            </div>
            <div class="mb-4">
                <label for="field2" class="block text-sm font-medium text-gray-700">Field 2:</label>
                <input type="text" id="field2" name="field2" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-emerald-600" placeholder="Field 2">
            </div>
            <!-- Add more fields as needed -->
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(event) {
                event.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/إحصائيات.php',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(data) {
                        if (data.success) {
                            window.location.href = 'list_إحصائيات.php';
                        } else {
                            alert('Error: ' + data.message);
                        }
                    }
                });
            });
        });
    </script>
    <?php echo $js; ?>
</body>
</html>


**backend/إحصائيات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$record = get_record($id);

// Update record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    update_record($id, $data);
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false, 'message' => 'Invalid request method'));
}

// Helper functions
function get_record($id) {
    // Database query to fetch existing record details
    // Return the record as an array
}

function update_record($id, $data) {
    // Database query to update the record
    // Return true on success, false on failure
}
?>