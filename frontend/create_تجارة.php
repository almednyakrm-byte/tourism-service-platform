**create_تجارة.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category_id = trim($_POST['category_id']);

    // Check for empty fields
    if (empty($name) || empty($description) || empty($category_id)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $query = "INSERT INTO تجارة (name, description, category_id) VALUES ('$name', '$description', '$category_id')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list page
            header('Location: list_تجارة.php');
            exit;
        } else {
            $error = 'Error inserting data';
        }
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create تجارة form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create تجارة</h2>
    <form action="" method="post" id="create-form">
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name:</label>
            <input type="text" name="name" id="name" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Description:</label>
            <textarea name="description" id="description" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
        </div>
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-bold text-gray-700 mb-2">Category:</label>
            <select name="category_id" id="category_id" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
                <!-- Categories will be populated here -->
            </select>
        </div>
        <button type="submit" name="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">Create</button>
        <?php if (isset($error)) : ?>
            <p class="text-red-500 mt-2"><?= $error ?></p>
        <?php endif; ?>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    // Populate categories select
    $.ajax({
        type: 'GET',
        url: '../backend/categories.php',
        success: function(data) {
            var categories = JSON.parse(data);
            var select = $('#category_id');
            $.each(categories, function(index, value) {
                select.append('<option value="' + value.id + '">' + value.name + '</option>');
            });
        }
    });

    // Submit form via AJAX
    $('#create-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/تجارة.php',
            data: formData,
            success: function(data) {
                if (data == 'success') {
                    window.location.href = 'list_تجارة.php';
                } else {
                    alert('Error creating تجارة');
                }
            }
        });
    });
</script>


**Note:** This code assumes that you have a `db.php` file that connects to your database and a `categories.php` file that retrieves categories from the database. You'll need to create these files and modify the code to match your database schema and file structure. Additionally, this code uses the `mysqli` extension for database interactions, which is deprecated in PHP 7.4 and later. You may want to consider using `PDO` or `mysqli` with prepared statements for better security.