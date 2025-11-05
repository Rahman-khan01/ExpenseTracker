<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';

$user_id = $_SESSION['user_id'];

// Search Filters
$category = $_GET['category'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$description = $_GET['description'] ?? '';

// Pagination Logic
$limit = 10; // Number of expenses per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Build SQL Query with Filters
$sql = "SELECT * FROM expenses WHERE user_id = :user_id";
$params = [':user_id' => $user_id];

if (!empty($category)) {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

if (!empty($start_date) && !empty($end_date)) {
    $sql .= " AND expense_date BETWEEN :start_date AND :end_date";
    $params[':start_date'] = $start_date;
    $params[':end_date'] = $end_date;
}

if (!empty($description)) {
    $sql .= " AND description LIKE :description";
    $params[':description'] = "%$description%";
}

$sql .= " ORDER BY expense_date DESC LIMIT :limit OFFSET :offset";
$params[':limit'] = $limit;
$params[':offset'] = $offset;

// Fetch expenses for the current page
$stmt = $conn->prepare($sql);
foreach ($params as $key => &$value) {
    $stmt->bindParam($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->execute();
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch total number of expenses for pagination
$sql_count = "SELECT COUNT(*) as total FROM expenses WHERE user_id = :user_id";
if (!empty($category)) {
    $sql_count .= " AND category = :category";
}
if (!empty($start_date) && !empty($end_date)) {
    $sql_count .= " AND expense_date BETWEEN :start_date AND :end_date";
}
if (!empty($description)) {
    $sql_count .= " AND description LIKE :description";
}

$stmt_count = $conn->prepare($sql_count);
foreach ($params as $key => &$value) {
    if ($key !== ':limit' && $key !== ':offset') {
        $stmt_count->bindParam($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
}
$stmt_count->execute();
$total_expenses = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_expenses / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Expenses</title>
    <link rel="stylesheet" href="assets/view.css">
    <link rel="stylesheet" href="assets/dashbtn.css">

</head>
<body>
    <div class="container">
        <!-- Welcome Message -->
        <div class="welcome-message">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        </div>

        <h1>Your Expenses <a href="index.php" class="dash-btn">Dashboard</a></h1>
        

        <!-- Search Form -->
        <form method="get" action="view_expenses.php" class="search-form">
            <label for="category">Category:</label>
            <select name="category">
                <option value="">All</option>
                <option value="Food" <?php echo ($category == 'Food') ? 'selected' : ''; ?>>Food</option>
                <option value="Transport" <?php echo ($category == 'Transport') ? 'selected' : ''; ?>>Transport</option>
                <option value="Entertainment" <?php echo ($category == 'Entertainment') ? 'selected' : ''; ?>>Entertainment</option>
                <option value="Utilities" <?php echo ($category == 'Utilities') ? 'selected' : ''; ?>>Utilities</option>
                <option value="Other" <?php echo ($category == 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>

            <label for="start_date">Start Date:</label>
            <input type="date" name="start_date" value="<?php echo $start_date; ?>">
            
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" value="<?php echo $end_date; ?>">

            <label for="description">Description:</label>
            <input type="text" name="description" value="<?php echo $description; ?>" placeholder="Search by description">

            <button type="submit">Search</button>
        </form>

        <!-- Expenses Table -->
        <table>
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            <?php if (empty($expenses)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No expenses found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($expenses as $expense): ?>
                    <tr>
                        <td><?php echo $expense['expense_date']; ?></td>
                        <td><?php echo $expense['category']; ?></td>
                        <td><?php echo $expense['amount']; ?></td>
                        <td><?php echo $expense['description']; ?></td>
                        <td>
                            <a href="edit_expense.php?id=<?php echo $expense['id']; ?>">Edit</a> |
                            <a href="delete_expense.php?id=<?php echo $expense['id']; ?>" onclick="return confirm('Are you sure you want to delete this expense?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>

        <!-- Pagination Links -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="view_expenses.php?page=<?php echo $page - 1; 
                ?>&category=<?php echo $category;
                ?>&start_date=<?php echo $start_date; 
                ?>&end_date=<?php echo $end_date; 
                ?>&description=<?php echo $description; 
                ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="view_expenses.php?page=<?php echo $i; ?>&category=<?php echo $category; ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>&description=<?php echo $description; ?>" <?php echo ($i == $page) ? 'class="active"' : ''; ?>><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="view_expenses.php?page=<?php echo $page + 1; ?>&category=<?php echo $category; 
                ?>start_date=<?php echo $start_date;
                ?>&end_date=<?php echo $end_date;
                ?>&description=<?php echo $description;
                ?>">Next</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>