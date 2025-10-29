<?php
	include 'connection.php';	
	$sql = "SELECT * FROM userr";	
	$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>User Management</title>
	<style>
		table {
			border-collapse: collapse;
			width: 100%;
		}

		th, td {
			border: 1px solid #ddd;
			padding: 8px;
			text-align: left;
		}

		th {
			background-color: #f2f2f2;
		}
	</style>
</head>
<body>

	<table>
		<tr>
			<th>First Name</th>
			<th>Last Name</th>
			<th>Email</th>
			<th>User Role</th>
			<th>Edit</th>
			<th>Remove</th>
		</tr>

		<?php while ($row = mysqli_fetch_array($result)) : ?>
			<tr>
				<td><?= $row['firstname'] ?></td>
				<td><?= $row['lastname'] ?></td>
				<td><?= $row['email'] ?></td>
				<td><?= $row['userRole'] ?></td>
				<td><a href='Edit.php?edit=<?= $row['email'] ?>'>Edit</a></td>
				<td><a href='Delete.php?del=<?= $row['email'] ?>' onclick='return confirm("Do you really need to delete!");'>Delete</a></td>
			</tr>
		<?php endwhile; ?>

	</table>

</body>
</html>

<?php
	mysqli_close($conn);
?>
