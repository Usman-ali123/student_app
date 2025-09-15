<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// ADD student
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $conn->query("INSERT INTO students (name,email,course) VALUES ('$name','$email','$course')");
    $conn->query("INSERT INTO logs (action) VALUES ('Added student: $name')");
}

// UPDATE student
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    if (!empty($id)) {
        $conn->query("UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id");
        $conn->query("INSERT INTO logs (action) VALUES ('Updated student: $name')");
    }
}

// DELETE student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    $conn->query("INSERT INTO logs (action) VALUES ('Deleted student ID: $id')");
}

// EDIT student (fetch for form)
$edit_student = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $edit_student = $result->fetch_assoc();
}

$students = $conn->query("SELECT * FROM students");
$logs = $conn->query("SELECT * FROM logs ORDER BY created_at DESC");
?>
<h2>Student Management</h2>

<form method="POST">
  <input type="hidden" name="id" value="<?php echo $edit_student['id'] ?? ''; ?>">
  <input type="text" name="name" placeholder="Name" value="<?php echo $edit_student['name'] ?? ''; ?>" required>
  <input type="email" name="email" placeholder="Email" value="<?php echo $edit_student['email'] ?? ''; ?>" required>
  <input type="text" name="course" placeholder="Course" value="<?php echo $edit_student['course'] ?? ''; ?>" required>
  <button type="submit" name="add">Add</button>
  <button type="submit" name="update">Update</button>
</form>

<h3>All Students</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th></tr>
<?php while($row=$students->fetch_assoc()){ ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['course']; ?></td>
  <td>
    <a href="students.php?edit=<?php echo $row['id']; ?>">Edit</a> | 
    <a href="students.php?delete=<?php echo $row['id']; ?>">Delete</a>
  </td>
</tr>
<?php } ?>
</table>

<h3>Logs</h3>
<ul>
<?php while($log=$logs->fetch_assoc()){ ?>
  <li><?php echo $log['action']." (".$log['created_at'].")"; ?></li>
<?php } ?>
</ul>
