<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];

    $sql = "SELECT id, userName, password FROM registration WHERE userName = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['userName'];
            header("Location: dashboard.php");
            exit();
        } else {
            $login_error = "Incorrect username or password.";
        }
    } else {
        $login_error = "Incorrect username or password.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to Agri-Trek</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-cover bg-center bg-no-repeat" style="background-image: url('farms.jpg');">

    <div class="min-h-screen flex flex-col items-center justify-center backdrop-blur-sm bg-black/40 px-4">
        <h1 class="text-white text-5xl font-bold mb-8 drop-shadow-lg">🌿 Agri-Trek</h1>

        <form method="POST" class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">
            <?php if (isset($login_error)): ?>
                <div class="mb-4 text-red-600 font-semibold text-center">
                    <?php echo $login_error; ?>
                </div>
            <?php endif; ?>

            <div class="mb-6">
                <label for="username" class="block text-gray-700 font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" class="w-full p-3 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full p-3 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>

            <div class="text-right mb-4">
                <a href="forgot_password.php" class="text-sm text-green-600 hover:underline">Forgot Password?</a>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white p-3 rounded-md hover:bg-green-700 transition duration-200 font-semibold">
                Login
            </button>

            <p class="mt-4 text-center text-gray-700">
                Don't have an account? 
                <a href="register.php" class="text-green-600 hover:underline">Register here</a>
            </p>
        </form>
    </div>

</body>
</html>
