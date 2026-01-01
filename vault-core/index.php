<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to login page
    header('Location: login.php');
    exit;
}
?>

<?php
include 'header.php';
include 'conn.php';


?>

<!-- Main Code -->
<!-- Widgets Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-md-6 col-xl-4">
            <div class="h-100 bg-secondary rounded p-4 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Motivation</h6>
                    <a href="#">Refresh</a>
                </div>
                <div class="mt-3">
                    <blockquote class="blockquote text-light">
                        <p class="mb-0">"Success doesn’t come from what you do occasionally, it comes from what you do
                            consistently."</p>
                        <footer class="blockquote-footer text-white-50 mt-2">Marie Forleo</footer>
                    </blockquote>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-4">
            <div class="h-100 bg-secondary rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Calender</h6>
                    <a href="">Show All</a>
                </div>
                <div id="calender"></div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-4">
            <div class="h-100 bg-secondary rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">To Do List</h6>
                </div>

                <div class="d-flex mb-2">
                    <input id="taskInput" class="form-control bg-dark border-0" type="text" placeholder="Enter task">
                    <button type="button" class="btn btn-primary ms-2" id="addTaskBtn">Add</button>
                </div>

                <div id="taskList"></div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-4">
            <div class="h-100 bg-secondary rounded p-4 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Motivation</h6>
                    <a href="#">Refresh</a>
                </div>
                <div class="mt-3">
                    <blockquote class="blockquote text-light">
                        <p class="mb-0">"Success doesn’t come from what you do occasionally, it comes from what you do
                            consistently."</p>
                        <footer class="blockquote-footer text-white-50 mt-2">Marie Forleo</footer>
                    </blockquote>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-4">
            <div class="h-100 bg-secondary rounded p-4 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Motivation</h6>
                    <a href="#">Refresh</a>
                </div>
                <div class="mt-3">
                    <blockquote class="blockquote text-light">
                        <p class="mb-0">"Success doesn’t come from what you do occasionally, it comes from what you do
                            consistently."</p>
                        <footer class="blockquote-footer text-white-50 mt-2">Marie Forleo</footer>
                    </blockquote>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-4">
            <div class="h-100 bg-secondary rounded p-4 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Motivation</h6>
                    <a href="#">Refresh</a>
                </div>
                <div class="mt-3">
                    <blockquote class="blockquote text-light">
                        <p class="mb-0">"Success doesn’t come from what you do occasionally, it comes from what you do
                            consistently."</p>
                        <footer class="blockquote-footer text-white-50 mt-2">Marie Forleo</footer>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Widgets End -->
<!-- Main Code -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function loadTasks() {
        $("#taskList").load("list_tasks.php");
    }

    $(document).ready(function () {
        loadTasks();

        $("#addTaskBtn").click(function () {
            let task = $("#taskInput").val();
            if (task.trim() !== "") {
                $.post("add_task.php", { task: task }, function () {
                    $("#taskInput").val("");
                    loadTasks();
                });
            }
        });

        $(document).on("click", ".delete-task", function () {
            let id = $(this).data("id");
            $.post("delete_task.php", { id: id }, function () {
                loadTasks();
            });
        });

        $(document).on("change", ".toggle-task", function () {
            let id = $(this).data("id");
            $.post("toggle_task.php", { id: id }, function () {
                loadTasks();
            });
        });
    });
</script>

<?php
include 'footer.php';
?>