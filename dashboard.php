<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Agri-Trek</title>
</head>
<body>
<header class="sticky w-full top-0">
    <nav>
        <div class="grid grid-cols-2 bg-green-700 p-4">
            <div class="text-2xl text-white">
                <h1><span>🌿</span>Agri-Trek</h1>
            </div>
            <div class="flex justify-end space-x-8">
                <a href="#home" class="text-xl text-white hover:text-gray-300 hover:underline">Home</a>
                <a href="schemes.php" class="text-xl text-white hover:text-gray-300 hover:underline">Schemes</a>
                <a href="login.php" class="text-xl text-white hover:text-gray-300 hover:underline">Logout</a>
                <a href="#contact" class="text-xl text-white hover:text-gray-300 hover:underline">Contact Us</a>
            </div>
        </div>
    </nav>
</header>


    <main>
        <section id="home">
            <div class="bg-green-600 m-10 rounded-xl text-center text-white p-5 shadow-none transition-shadow duration-300 hover:shadow-lg hover:shadow-gray-400">
            <h1 class="text-3xl font-semibold">Welcome <?php echo $_SESSION['username']; ?></h1>

                <h2 class="text-2xl mt-3">"Agri-Trek: Empowering Farmers with Smart Solutions"</h2>
                <p class="mt-3 text-l">
                    Agricultural Management system for computerizing farmer details, land information, and beneficiary schemes.
                    Agri-Trek is a digital platform designed to help farmers register their land,
                    access government schemes, and gain real-time agricultural insights.
                    With easy-to-use tools, farmers can manage their land records, track
                    weather patterns, and explore financial support options to enhance productivity.
                    Whether you are a small-scale farmer or managing large farmlands, Agri-Trek provides the
                    resources and guidance needed for modern, data-driven farming.
                </p>

            </div>
        </section>

        <div class="grid grid-cols-3 m-10 gap-4">
    <div class="bg-gradient-to-r from-green-50 to-green-100 border-2 border-gray-100 rounded-md p-2 shadow-none transition-shadow duration-300 hover:shadow-lg hover:shadow-gray-400">
        <div class="flex items-center space-x-4">
            <img src="farmer_logo.png" alt="Farmer Management Logo" class="w-12 h-12"> <h1 class="text-2xl font-bold">Farmer Management</h1>
        </div>
        <p>Register and manage farmer details including personal information, contact details, and identification documents.</p><br>
        <a href="farmerManagement.php" class="inline-block border-2 p-2 rounded-md mt-6 text-green-700 hover:bg-green-700 hover:text-white border-green-700">Manage Farmer</a>
    </div>

    <div class="bg-gradient-to-r from-green-50 to-green-100 border-2 border-gray-100 rounded-md p-2 shadow-none transition-shadow duration-300 hover:shadow-lg hover:shadow-gray-400">
        <div class="flex items-center space-x-4">
            <img src="land.png" alt="Land Information Logo" class="w-12 h-12"> <h1 class="text-2xl font-bold">Land Information</h1>
        </div>
        <p>Record and track land details including survey numbers, area, soil type, irrigation methods, and crop information.</p><br>
        <a href="land_registration.php" class="inline-block border-2 p-2 rounded-md mt-6 text-green-700 hover:bg-green-700 hover:text-white border-green-700">Manage Land</a>
    </div>

    <div class="bg-gradient-to-r from-green-50 to-green-100 border-2 border-gray-100 rounded-md p-2 shadow-none transition-shadow duration-300 hover:shadow-lg hover:shadow-gray-400">
        <div class="flex items-center space-x-4">
            <img src="scheme.png" alt="Beneficiary Schemes Logo" class="w-12 h-12"> <h1 class="text-2xl font-bold">Beneficiary Schemes</h1>
        </div>
        <p>Access various agricultural schemes and subsidies available for farmers based on eligibility criteria.</p><br>
        <a href="schemes.php" class="inline-block border-2 p-2 rounded-md mt-6 text-green-700 hover:bg-green-700 hover:text-white border-green-700">View Schemes</a>
    </div>
</div>


        <div class="flex justify-center items-center gap-4">
            <img src="rice.jpeg" alt="" class="w-64 h-64 rounded-2xl cursor-pointer hover:scale-110 transition" onclick="addImage(0)">
            <img src="cotton.jpeg" alt="" class="w-64 h-64 rounded-2xl cursor-pointer hover:scale-110 transition" onclick="addImage(1)">
            <img src="pulses.jpeg" alt="" class="w-64 h-64 rounded-2xl cursor-pointer hover:scale-110 transition" onclick="addImage(2)">
            <img src="chilli.jpeg" alt="" class="w-64 h-64 rounded-2xl cursor-pointer hover:scale-110 transition"  onclick="addImage(3)">

        </div>
        <div class="flex justify-center items-center bg-black/50 fixed inset-0 hidden z-50" id="dummy-div">
        <img src="" alt="Crop Image" id="dummy-image" class="max-h-[80vh] rounded-2xl">
        <button class="text-xl absolute top-5 right-5 bg-gray-600 rounded-full p-4 text-white cursor-pointer" onclick="removeImage()">X</button>
        <button class="text-4xl absolute right-10 top-1/2 transform -translate-y-1/2 text-white" onclick="nextImg()"> > </button>
        <button class="text-4xl absolute left-10 top-1/2 transform -translate-y-1/2 text-white" onclick="prevImg()"> < </button>
</div>

<script>
    const images = [
        "rice.jpeg",
        "cotton.jpeg",
        "pulses.jpeg",
        "chilli.jpeg"
    ];
    let currentIndex = 0;

    function addImage(index) {
        currentIndex = index;
        document.getElementById("dummy-image").src = images[index];
        document.getElementById("dummy-div").classList.remove("hidden");
    }

    function nextImg() {
        currentIndex = (currentIndex + 1) % images.length;
        document.getElementById("dummy-image").src = images[currentIndex];
    }

    function prevImg() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        document.getElementById("dummy-image").src = images[currentIndex];
    }

    function removeImage() {
        document.getElementById("dummy-div").classList.add("hidden");
    }
    </script>

        <h1 class="bg-green-600 text-center rounded-md text-2xl font-semibold ml-10 mt-10 mr-10 text-white p-4">About Agri-Trek</h1>
        <div class="bg-gradient-to-r from-green-50 to-green-100 ml-10 mr-10 border-2 rounded-md grid grid-cols-2 gap-10 p-4 shadow-none transition-shadow duration-300 hover:shadow-lg hover:shadow-gray-400">
            <div>
                <p class="mt-3">
                    <strong>Our Mission</strong><br>
                    Agri-Trek aims to streamline agricultural management processes by providing a comprehensive digital platform for recording and managing farmer details, land information, and beneficiary schemes.
                    Our system enhances accuracy, reduces paperwork, and provides valuable insights through data-driven reports.
                </p>
            </div>

            <div>
                <h1 class="font-bold">Key Features:</h1>
                <ol class="list-disc text-l list-inside mt-2">
                    <li>Comprehensive farmer profile management</li>
                    <li>Detailed land record maintenance</li>
                    <li>Access to various agricultural schemes</li>
                    <li>Eligibility verification for benefits</li>
                    <li>Data-driven insights and reports</li>
                    <li>User-friendly interface for all stakeholders</li>
                </ol>
            </div>
        </div>

        <section id="contact" class="mt-10 bg-gray-100 p-8 rounded-md shadow-md mx-10">
            <h1 class="text-3xl font-semibold text-center text-green-700 mb-6">Contact Us</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="mb-4">We'd love to hear from you!
                        <br>
                         Have questions about Agri-Trek? Want to learn more about how our platform can help your agricultural operations? Reach out to us using the contact form or through any of the channels below.</p>
                    <div class="mb-4">
                        <h2 class="text-xl font-semibold text-gray-700 mb-2">Address</h2>
                        <p>📍 123 Agri Avenue, Bengaluru, Karnataka</p>
                        <p>560001, India</p>
                    </div>
                    <div class="mb-4">
                        <h2 class="text-xl font-semibold text-gray-700 mb-2">Phone</h2>
                        <p>📞 +91 123 456 7890</p>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-700 mb-2">Email</h2>
                        <p>📧 info@agritrek.com</p>
                    </div>
                </div>
                <div>
                     <form onsubmit="showAlert(event)">
                        <div class="mb-4">
                            <label for="full_name" class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                            <input type="text" id="full_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-600 focus:border-green-600" placeholder="Your name" required>
                        </div>
                        <div class="mb-4">
                            <label for="email_address" class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                            <input type="email" id="email_address" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-600 focus:border-green-600" placeholder="Your email" required>
                        </div>
                        <div class="mb-4">
                            <label for="phone_number" class="block text-gray-700 text-sm font-bold mb-2">Phone Number</label>
                            <input type="tel" id="phone_number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-600 focus:border-green-600" placeholder="Your phone number" required>
                        </div>
                        <div class="mb-4">
                            <label for="subject" class="block text-gray-700 text-sm font-bold mb-2">Subject</label>
                            <input type="text" id="subject" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-600 focus:border-green-600" placeholder="Subject of your message" required>
                        </div>
                        <div class="mb-6">
                            <label for="message" class="block text-gray-700 text-sm font-bold mb-2">Message</label>
                            <textarea id="message" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-600 focus:border-green-600" placeholder="Your message" required></textarea>
                        </div>
                        <button type="submit" class="flex items-center justify-center bg-green-700 hover:bg-green-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            <img src="send.png" alt="Send Message Logo" class="w-6 h-6 mr-2">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <script>
    // Function to show an alert on form submission
    function showAlert(event) {
        event.preventDefault();  // Prevent the default form submission behavior
        alert("Your message has been submitted successfully!");
    }
</script>
    <footer class="bg-black text-white mt-10">
        <div class="grid grid-cols-3 p-4 gap-5">
            <div>
                <h1 class="text-xl">Agri-Trek</h1>
                <p>Agricultural Management System for computerizing farmer details, land information, and beneficiary schemes.</p>
            </div>

            <div>
    <h1>Quick Links</h1>
    <ul>
        <li><a href="#home" class="hover:underline">Home</a></li>
        <li><a href="farmermanagement.php" class="hover:underline">Farmers</a></li>
        <li><a href="land_registration.php" class="hover:underline">Land details</a></li>
        <li><a href="schemes.php" class="hover:underline">Schemes</a></li>
        <li><a href="#contact" class="hover:underline">Contact Us</a></li>
    </ul>
</div>


            <div>
                <h1>Contact</h1>
                <ul>
                    <li>📍 123 Agri Avenue, Bengaluru, Karnataka,560001,India</li>
                    <li>📞 +91 123 456 7890</li>
                    <li>📧 info@agritrek.com</li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>