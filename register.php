<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = filter_input(INPUT_POST, 'userName', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (empty($userName) || strlen($userName) < 3 || strlen($userName) > 20 || !preg_match('/^[a-zA-Z0-9_]+$/', $userName)) {
        echo "<script>alert('Invalid username. It should be 3-20 characters, using letters, numbers, and underscores only.');</script>";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address.');</script>";
    } elseif (empty($password) || strlen($password) < 8 || !preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
        echo "<script>alert('Invalid password. It should be at least 8 characters with at least one letter and one number.');</script>";
    } elseif (!isset($_POST['terms'])) {
        echo "<script>alert('Please agree to the terms and conditions.');</script>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $conn = new mysqli('localhost', 'root', '', 'test');

        if ($conn->connect_error) {
            die('Connection Failed: ' . $conn->connect_error);
        } else {
            $stmt = $conn->prepare("INSERT INTO registration (userName, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $userName, $email, $hashedPassword);

            if ($stmt->execute()) {
                echo "<script>alert('Registration successful!'); window.location.href = 'login.php';</script>";
                exit();
            } else {
                if ($conn->errno === 1062) {
                    echo "<script>alert('Error: Username or email already exists.');</script>";
                } else {
                    echo "<script>alert('Error: Registration failed. Please try again.');</script>";
                    error_log("Database Error: " . $stmt->error);
                }
            }
            $stmt->close();
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - Agri-Trek</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center min-h-screen flex flex-col items-center justify-center" style="background-image: url('register.jpeg');">
    
    <div class="text-green-700 text-4xl font-bold mb-6 drop-shadow-lg">
        <h1><span>🌿</span>Agri-Trek</h1>
    </div>

    <div class="w-full max-w-md bg-white bg-opacity-90 p-8 rounded-2xl shadow-xl border border-green-200">
        <h2 class="text-2xl font-bold text-center text-green-700 mb-6">Create Your Account</h2>
        
        <form method="POST" class="space-y-6">
            <div>
                <label for="userName" class="block font-semibold text-gray-700 mb-1">Username</label>
                <input type="text" name="userName" id="userName" required
                    class="w-full border-2 border-green-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                    pattern="[a-zA-Z0-9_]{3,20}"
                    title="3–20 characters, using letters, numbers, and underscores only." />
            </div>

            <div>
                <label for="email" class="block font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" required
                    class="w-full border-2 border-green-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>

            <div>
                <label for="password" class="block font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full border-2 border-green-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                    pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}"
                    title="Min. 8 characters, at least 1 letter and 1 number." />
            </div>

            <div class="flex items-center space-x-2">
                <input type="checkbox" id="terms" name="terms" required class="accent-green-600" />
                <label for="terms" class="text-sm text-gray-600">I agree to the terms and conditions</label>
            </div>

            <div>
                <button type="submit"
                    class="w-full bg-green-700 text-white font-semibold py-2 rounded-lg hover:bg-green-800 transition duration-300">
                    Register
                </button>
            </div>
        </form>

        <p class="text-center text-sm text-gray-600 mt-4">
            Already have an account? <a href="login.php" class="text-green-700 hover:underline">Login here</a>
        </p>
    </div>
</body>
</html>
