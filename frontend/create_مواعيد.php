<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Define module slug
$mod_slug = 'مواعيد';

// Define page title
$page_title = 'Create مواعيد';

// Include header
require_once 'header.php';
?>

<main class="md:flex flex-col md:justify-center md:items-center h-screen">
    <div class="md:w-1/2 xl:w-1/3 p-6 mx-auto bg-emerald-600 rounded-lg shadow-md">
        <h2 class="text-2xl text-teal-500 font-bold mb-4">Create مواعيد</h2>
        <form id="create-mواعيد-form">
            <div class="mb-4">
                <label for="title" class="block text-teal-500 text-sm font-bold mb-2">Title</label>
                <input type="text" id="title" name="title" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-teal-500 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg" required></textarea>
            </div>
            <div class="mb-4">
                <label for="start_date" class="block text-teal-500 text-sm font-bold mb-2">Start Date</label>
                <input type="date" id="start_date" name="start_date" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="end_date" class="block text-teal-500 text-sm font-bold mb-2">End Date</label>
                <input type="date" id="end_date" name="end_date" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="time" class="block text-teal-500 text-sm font-bold mb-2">Time</label>
                <input type="time" id="time" name="time" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg" required>
            </div>
            <button type="submit" class="w-full p-2 bg-teal-500 text-emerald-600 font-bold rounded-lg hover:bg-teal-700">Create مواعيد</button>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-mواعيد-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/مواعيد.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_مواعيد.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>