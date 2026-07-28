**create_مواد.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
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
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);

    if (!empty($name) && !empty($description) && !empty($price) && !empty($quantity)) {
        // Insert data into database
        $sql = "INSERT INTO مواد (name, description, price, quantity) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssds", $name, $description, $price, $quantity);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_مواد.php');
        exit;
    } else {
        $error = 'Please fill in all fields';
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create new material form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Create New Material</h2>
    <form id="create-material-form" class="space-y-4" method="POST">
        <div class="flex flex-col">
            <label for="name" class="text-sm font-bold text-slate-900 mb-2">Name:</label>
            <input type="text" id="name" name="name" class="px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="flex flex-col">
            <label for="description" class="text-sm font-bold text-slate-900 mb-2">Description:</label>
            <textarea id="description" name="description" class="px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
        </div>
        <div class="flex flex-col">
            <label for="price" class="text-sm font-bold text-slate-900 mb-2">Price:</label>
            <input type="number" id="price" name="price" class="px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="flex flex-col">
            <label for="quantity" class="text-sm font-bold text-slate-900 mb-2">Quantity:</label>
            <input type="number" id="quantity" name="quantity" class="px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <button type="submit" name="submit" class="px-4 py-2 text-sm text-white bg-indigo-500 hover:bg-indigo-700 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">Create Material</button>
        <?php if (isset($error)) : ?>
            <p class="text-sm text-red-500 mt-2"><?= $error ?></p>
        <?php endif; ?>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    // AJAX form submission
    document.getElementById('create-material-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        fetch('../backend/مواد.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_مواد.php';
            } else {
                console.error(data.error);
            }
        })
        .catch(error => console.error(error));
    });
</script>


**backend/مواد.php**

<?php
// Include database connection
require_once '../backend/db.php';

// Check if form data has been sent
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['price']) && isset($_POST['quantity'])) {
    // Insert data into database
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);

    $sql = "INSERT INTO مواد (name, description, price, quantity) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssds", $name, $description, $price, $quantity);
    $stmt->execute();

    // Return success message
    echo json_encode(['success' => true]);
} else {
    // Return error message
    echo json_encode(['error' => 'Invalid request']);
}