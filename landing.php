<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midnight CRUD</title>
    <style>
        body {
            background-color: #0b0e14;
            color: #e0e6ed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
            margin: 0;
        }
        .container {
            width: 100%;
            max-width: 900px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h2, h3 {
            color: #4facfe;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        form {
            background: #161b22;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
            border: 1px solid #30363d;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            color: #8b949e;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            background: #0d1117;
            border: 1px solid #30363d;
            border-radius: 6px;
            color: white;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            color: #0b0e14;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #161b22;
            border-radius: 12px;
            overflow: hidden;
        }
        th {
            background: #1f2937;
            color: #4facfe;
            padding: 15px;
            text-align: left;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #30363d;
        }
        a {
            color: #4facfe;
            text-decoration: none;
        }
        hr {
            width: 100%;
            border: 0;
            border-top: 1px solid #30363d;
            margin: 40px 0;
        }
    </style>
</head>
<body>

<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

$editUser = null;
if (isset($_GET['edit'])) {
    $user_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT users.*, orders.product, orders.amount 
                           FROM users 
                           LEFT JOIN orders ON users.user_id = orders.user_id 
                           WHERE users.user_id = ?");
    $stmt->execute([$user_id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container">
    <h2>Simple PDO CRUD</h2>
    <h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>

    <form method="POST">
      <?php if (!empty($editUser)): ?>
        <input type="hidden" name="user_id" value="<?= $editUser['user_id'] ?>">
      <?php endif; ?>

      <label>Name:</label>
      <input type="text" name="name" value="<?= !empty($editUser) ? $editUser['name'] : '' ?>" required>

      <label>Email:</label>
      <input type="email" name="email" value="<?= !empty($editUser) ? $editUser['email'] : '' ?>" required>

      <label>Product:</label>
      <input type="text" name="product" value="<?= !empty($editUser) ? $editUser['product'] : '' ?>" placeholder="Product" required>

      <label>Amount:</label>
      <input type="number" step="0.01" name="amount" value="<?= !empty($editUser) ? $editUser['amount'] : '' ?>" placeholder="Amount" required>

      <button type="submit" name="<?= $editUser ? 'update' : 'add' ?>">
        <?= $editUser ? 'Update' : 'Add' ?>
      </button>
      
      <?php if (!empty($editUser)): ?>
        <div style="margin-top: 10px; text-align: center;">
            <a href="landing.php">Cancel</a>
        </div>
      <?php endif; ?>
    </form>

    <hr>

    <h3>User List</h3>
    <table>
      <thead>
          <tr>
            <th>User ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Product</th>
            <th>Amount</th>
            <th>Action</th>
          </tr>
      </thead>
      <tbody>
          <?php if (isset($users)): foreach ($users as $user): ?>
          <tr>
            <td><?= $user['user_id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['email'] ?></td>
            <td><?= $user['product'] ?></td>
            <td><?= $user['amount'] ?></td>
            <td>
              <a href="?edit=<?= $user['user_id'] ?>">Edit</a> |
              <a href="?delete=<?= $user['user_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; endif; ?>
      </tbody>
    </table>
</div>
</body>
</html>
