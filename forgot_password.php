<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $input = filter_input(INPUT_POST, 'username_or_email', FILTER_SANITIZE_STRING);

    $sql = "SELECT id FROM registration WHERE userName = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // In a real app: generate reset token & send email
        $message = "A password reset link has been sent to your email.";
    } else {
        $error = "No account found with that username or email.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - Agri-Trek</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-cover bg-center bg-no-repeat" style="background-image: url('farms.jpg');">

    <div class="min-h-screen flex flex-col items-center justify-center backdrop-blur-sm bg-black/40 px-4">
        <h1 class="text-white text-4xl font-bold mb-6 drop-shadow-lg">🔐 Forgot Password</h1>

        <form method="POST" class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">
            <?php if (isset($message)): ?>
                <div class="mb-4 text-green-600 font-semibold text-center">
                    <?php echo $message; ?>
                </div>
            <?php elseif (isset($error)): ?>
                <div class="mb-4 text-red-600 font-semibold text-center">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="mb-6">
                <label for="username_or_email" class="block text-gray-700 font-bold mb-2">Username or Email</label>
                <input type="text" id="username_or_email" name="username_or_email" class="w-full p-3 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white p-3 rounded-md hover:bg-green-700 transition duration-200 font-semibold">
                Send Reset Link
            </button>

            <p class="mt-4 text-center text-gray-700">
                Remembered your password?
                <a href="login.php" class="text-green-600 hover:underline">Login here</a>
            </p>
        </form>
    </div>

</body>
</html>
