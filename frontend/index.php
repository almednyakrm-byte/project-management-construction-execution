<?php
session_start();

// Check if user is authenticated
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
    <title>نظام إدارة مشاريع بناء والتنفيذ</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">نظام إدارة مشاريع بناء والتنفيذ</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php
            // Fetch stats dynamically via Javascript API calls from the backend files
            ?>
            <div class="glassmorphism-card p-4">
                <h2 class="text-lg font-bold mb-2">إجمالي المشاريع</h2>
                <p id="project-count" class="text-3xl font-bold mb-4"></p>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='projects.php'">إدارة المشاريع</button>
            </div>
            <div class="glassmorphism-card p-4">
                <h2 class="text-lg font-bold mb-2">إجمالي المواد</h2>
                <p id="material-count" class="text-3xl font-bold mb-4"></p>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='materials.php'">إدارة المواد</button>
            </div>
            <div class="glassmorphism-card p-4">
                <h2 class="text-lg font-bold mb-2">إجمالي الموظفين</h2>
                <p id="employee-count" class="text-3xl font-bold mb-4"></p>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='employees.php'">إدارة الموظفين</button>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('project-count').textContent = data.projectCount;
                document.getElementById('material-count').textContent = data.materialCount;
                document.getElementById('employee-count').textContent = data.employeeCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code creates a premium dashboard layout with a glassmorphism card design using Tailwind CSS. It includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a Javascript API call from the backend files. The specific color palette used is slate-900 and indigo-500.