<?php
include "db_connect.php"; 
function generateFarmerID() {
    return rand(1000, 9999);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $farmerID = generateFarmerID();
    $name = $_POST['fullname'];
    $phone = $_POST['mobilenumber'];
    $email = $_POST['email'];
    $aadhaar = $_POST['aadharnumber'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $primary_crop = $_POST['crop'];
    $farming_type = $_POST['farmingtype'];
    $experience = $_POST['experience'];
    $land = $_POST['land']; 

    $stmt = $conn->prepare("INSERT INTO farmers (id, name, phone, email, aadhaar, dob, gender, address, primary_crop, farming_type, experience, land)  
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssssssi", $farmerID, $name, $phone, $email, $aadhaar, $dob, $gender, $address, $primary_crop, $farming_type, $experience, $land); 

    if ($stmt->execute()) {
        echo "Farmer added successfully!";
        exit();
    } else {
        echo "Error: " . $stmt->error;
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Farmer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-green-50 to-green-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-4xl">
        <h1 class="text-3xl font-bold text-green-700 text-center mb-6">Add New Farmer</h1>
        <form id="addFarmerForm" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="fullname" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Mobile Number</label>
                <input type="text" name="mobilenumber" pattern="\d{10}" maxlength="10" title="Enter a valid 10-digit mobile number" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Aadhaar Number</label>
                <input type="text" name="aadharnumber" pattern="\d{12}" maxlength="12" title="Enter a valid 12-digit Aadhaar number" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" name="dob" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Gender</label>
                <select name="gender" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="others">Others</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Address</label>
                <textarea name="address" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Primary Crop</label>
                <select name="crop" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="rice">Rice</option>
                    <option value="wheat">Wheat</option>
                    <option value="sugarcane">Sugarcane</option>
                    <option value="cotton">Cotton</option>
                    <option value="vegetables">Vegetables</option>
                    <option value="fruits">Fruits</option>
                    <option value="pulses">Pulses</option>
                    <option value="others">Others</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Farming Type</label>
                <select name="farmingtype" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="traditional">Traditional</option>
                    <option value="organic">Organic</option>
                    <option value="modern">Modern</option>
                    <option value="mixed">Mixed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Experience (Years)</label>
                <input type="number" name="experience" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Land (acres)</label>
                <input type="number" name="land" step="0.01" class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div class="md:col-span-2 text-center">
                <button type="submit" class="mt-4 bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition-all duration-200">Save Farmer</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('addFarmerForm').addEventListener('submit', function(event) {
            event.preventDefault(); 
            const formData = new FormData(this);

            fetch('addfarmers.php', { 
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert('Farmer added successfully!');
                this.reset();
                if (window.opener && !window.opener.closed) {
                    window.opener.postMessage('farmerAdded', '*'); 
                    window.close(); 
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding farmer.');
            });
        });
    </script>
</body>
</html>