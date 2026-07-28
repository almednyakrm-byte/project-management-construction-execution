<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Define module slug
$mod_slug = 'مشاريع';

// Define page title
$page_title = 'Create مشاريع';

// Include header
include 'header.php';
?>

<main class="h-full overflow-y-auto p-4">
    <div class="container mx-auto">
        <div class="grid w-full gap-5">
            <div class="flex flex-col">
                <h2 class="text-lg font-bold text-slate-900">Create مشاريع</h2>
            </div>
            <form id="create-form" class="grid w-full gap-5">
                <div class="flex flex-col">
                    <label for="project_name" class="text-sm font-medium text-slate-900">Project Name</label>
                    <input type="text" id="project_name" name="project_name" class="mt-1 block w-full rounded-md border border-slate-300 py-2 pl-3 pr-10 text-base text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
                <div class="flex flex-col">
                    <label for="project_description" class="text-sm font-medium text-slate-900">Project Description</label>
                    <textarea id="project_description" name="project_description" class="mt-1 block w-full rounded-md border border-slate-300 py-2 pl-3 pr-10 text-base text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>
                <div class="flex flex-col">
                    <label for="start_date" class="text-sm font-medium text-slate-900">Start Date</label>
                    <input type="date" id="start_date" name="start_date" class="mt-1 block w-full rounded-md border border-slate-300 py-2 pl-3 pr-10 text-base text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
                <div class="flex flex-col">
                    <label for="end_date" class="text-sm font-medium text-slate-900">End Date</label>
                    <input type="date" id="end_date" name="end_date" class="mt-1 block w-full rounded-md border border-slate-300 py-2 pl-3 pr-10 text-base text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
                <div class="flex flex-col">
                    <label for="status" class="text-sm font-medium text-slate-900">Status</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-md border border-slate-300 py-2 pl-3 pr-10 text-base text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="inline-flex w-full items-center rounded-md border border-transparent bg-indigo-500 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm">Create</button>
            </form>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/<?= $mod_slug ?>.php',
                data: $(this).serialize(),
                success: function(data) {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>