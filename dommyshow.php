<?php
// --- Database Connection ---
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Update (Edit feedback) ---
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $feedback = $conn->real_escape_string($_POST['feedback']);
    $reviewstar = $_POST['reviewstar'];
    $status = $_POST['status'];
    $conn->query("UPDATE testimonials SET reviewstar='$reviewstar', feedback='$feedback', status='$status' WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- Delete (Delete feedback) ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- Update Status via AJAX ---
if (isset($_POST['toggle_status'])) {
    $id = $_POST['id'];
    $new_status = $_POST['status'] == 'active' ? 'inactive' : 'active'; // Toggle status
    $conn->query("UPDATE testimonials SET status='$new_status' WHERE id=$id");
    echo $new_status; // Return the new status
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback CRUD</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #eee; }
        .actions a { margin-right: 10px; }

        .container {
            width: 51px;
            height: 31px;
            position: relative;
        }

        .checkbox {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }

        .switch {
            width: 100%;
            height: 100%;
            display: block;
            background-color: #e9e9eb;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.2s ease-out;
        }

        .slider {
            width: 27px;
            height: 27px;
            position: absolute;
            left: calc(50% - 27px/2 - 10px);
            top: calc(50% - 27px/2);
            border-radius: 50%;
            background: #FFFFFF;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.15), 0px 3px 1px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease-out;
            cursor: pointer;
        }

        .checkbox:checked + .switch {
            background-color: #34C759;
        }

        .checkbox:checked + .switch .slider {
            left: calc(50% - 27px/2 + 10px);
            top: calc(50% - 27px/2);
        }
    </style>
</head>
<body>

<h2>All Feedback</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Rating</th>
        <th>Feedback</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
    $con = 1; // Initialize the counter outside of the loop
    while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $con ?></td>
        <td><?= $row['reviewstar'] ?></td>
        <td><?= nl2br(htmlspecialchars($row['feedback'])) ?></td>
        <td id="status-<?= $row['id'] ?>"><div class="container">
                <!-- Set the checkbox to be checked if status is 'active' or status is 1 -->
                <input type="checkbox" class="checkbox" id="checkbox-<?= $row['id'] ?>" <?= $row['status'] == 'active' || $row['status'] == 1 ? 'checked' : '' ?>
                onclick="toggleStatus(<?= $row['id'] ?>)">
                <label class="switch" for="checkbox-<?= $row['id'] ?>">
                    <span class="slider"></span>
                </label>
            </div></td>
        <td class="actions">
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this feedback?')">Delete</a>
        </td>
    </tr>
    <?php 
        $con++;
    endwhile; ?>
</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// --- Toggle Status via AJAX ---
function toggleStatus(id) {
    var isChecked = $('#checkbox-' + id).prop('checked');
    var currentStatus = isChecked ? 'active' : 'inactive';

    $.ajax({
        type: 'POST',
        url: '',  // Empty because it's a part of the same page
        data: {
            toggle_status: true,
            id: id,
            status: currentStatus
        },
        success: function(response) {
            console.log("Status updated to:", response);
            // Optionally, you can change the visual representation based on status
        }
    });
}
</script>

</body>
</html>
