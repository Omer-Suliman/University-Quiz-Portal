<?php
// Include the database connection
include 'includes/db.php';

$message = "";

// --- DELETE HANDLING ---
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $delete_sql = "DELETE FROM questions WHERE id = $delete_id";
    if ($conn->query($delete_sql) === TRUE) {
        $message = "<div class='alert alert-success'>Question deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-error'>Error deleting question: " . $conn->error . "</div>";
    }
}

// --- CREATE HANDLING (FORM SUBMISSION) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    // Sanitize input
    $q_text = $conn->real_escape_string($_POST['question_text']);
    $opt1 = $conn->real_escape_string($_POST['option_1']);
    $opt2 = $conn->real_escape_string($_POST['option_2']);
    $opt3 = $conn->real_escape_string($_POST['option_3']);
    $opt4 = $conn->real_escape_string($_POST['option_4']);
    $correct = (int)$_POST['correct_option'];

    $sql = "INSERT INTO questions (question_text, option_1, option_2, option_3, option_4, correct_option) 
            VALUES ('$q_text', '$opt1', '$opt2', '$opt3', '$opt4', '$correct')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success'>Question added successfully!</div>";
    } else {
        $message = "<div class='alert alert-error'>Error: " . $conn->error . "</div>";
    }
}

// --- READ HANDLING (Fetch all questions) ---
$questions_sql = "SELECT * FROM questions ORDER BY id DESC";
$questions_result = $conn->query($questions_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Quiz Administration</title>
    <!-- Modern professional stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-page">

<div class="container">
    <h1>Quiz Administration Panel</h1>
    
    <?php echo $message; ?>

    <!-- ADD QUESTION CARD -->
    <div class="card">
        <h2>Add New Question</h2>
        <form method="POST" action="admin.php">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label>Question Text</label>
                <textarea name="question_text" rows="3" required placeholder="e.g. What is the process of photosynthesis?"></textarea>
            </div>

            <div class="form-group">
                <label>Option 1</label>
                <input type="text" name="option_1" required>
            </div>

            <div class="form-group">
                <label>Option 2</label>
                <input type="text" name="option_2" required>
            </div>

            <div class="form-group">
                <label>Option 3</label>
                <input type="text" name="option_3" required>
            </div>

            <div class="form-group">
                <label>Option 4</label>
                <input type="text" name="option_4" required>
            </div>

            <div class="form-group">
                <label>Correct Option Number (1-4)</label>
                <input type="number" name="correct_option" min="1" max="4" required>
            </div>

            <button type="submit" class="btn btn-primary">Save Question</button>
        </form>
    </div>

    <!-- VIEW QUESTIONS CARD -->
    <div class="card">
        <h2>Manage Existing Questions</h2>
        
        <?php if ($questions_result && $questions_result->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Options (1-4)</th>
                        <th>Correct</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $questions_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['question_text']); ?></td>
                            <td>
                                1: <?php echo htmlspecialchars($row['option_1']); ?><br>
                                2: <?php echo htmlspecialchars($row['option_2']); ?><br>
                                3: <?php echo htmlspecialchars($row['option_3']); ?><br>
                                4: <?php echo htmlspecialchars($row['option_4']); ?>
                            </td>
                            <td><strong><?php echo $row['correct_option']; ?></strong></td>
                            <td class="actions-cell">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="admin.php?delete_id=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure you want to delete this question? This action cannot be undone.');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No questions found in the database. Start by adding one above.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>