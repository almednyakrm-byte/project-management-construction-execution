<?php
// edit_مشاريع.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_مشاريع.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مشروع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-slate-900 text-indigo-500 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">تعديل مشروع</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium mb-2">اسم المشروع</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-200 bg-slate-900 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium mb-2">وصف المشروع</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-200 bg-slate-900 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
            <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-indigo-500 bg-slate-900 border border-indigo-500 rounded-lg hover:bg-indigo-500 hover:text-slate-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">تعديل</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            var id = '<?php echo $id; ?>';
            $.ajax({
                type: 'GET',
                url: '../backend/مشاريع.php?id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#name').val(data.name);
                    $('#description').val(data.description);
                }
            });

            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = {
                    'name': $('#name').val(),
                    'description': $('#description').val()
                };
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مشاريع.php',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(data) {
                        window.location.href = 'list_مشاريع.php';
                    }
                });
            });
        });
    </script>
</body>
</html>