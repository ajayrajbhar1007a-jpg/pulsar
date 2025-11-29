<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$success = "";
$error = "";

// Check if $mysqli exists
if (!isset($mysqli) || !$mysqli) {
    die("❌ ERROR: Database connection not found. Check db.php file.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $full_name = trim($_POST['your_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $subject   = trim($_POST['subject'] ?? '');
    $message   = trim($_POST['message'] ?? '');

    // Basic validation
    if (empty($full_name) || empty($email) || empty($message)) {
        $error = "❌ Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Please enter a valid email address.";
    } else {

        // Check if table exists
        $check = $mysqli->query("SHOW TABLES LIKE 'coating'");
        if ($check->num_rows == 0) {
            die("❌ ERROR: Table 'coating' does not exist in your database.");
        }

        // Prepared Insert
        $stmt = $mysqli->prepare("INSERT INTO coating (full_name, email, subject, message) VALUES (?, ?, ?, ?)");

        if (!$stmt) {
            die("❌ SQL ERROR: " . $mysqli->error);
        }

        $stmt->bind_param("ssss", $full_name, $email, $subject, $message);

        if ($stmt->execute()) {
            $success = "✅ Thank you {$full_name}! Your message has been sent.";
        } else {
            $error = "❌ Failed to send. " . $stmt->error;
        }

        $stmt->close();
    }
}
?>


<?php include 'include/header.php'; ?>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Page Header -->
<section class="gradient-bg relative h-48 md:h-56 lg:h-64 flex items-center justify-center text-white overflow-hidden">
    <!-- Animated Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 animate-gradient-x"></div>
    <!-- Animated Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-1/4 left-1/4 w-20 h-20 bg-white rounded-full animate-ping-slow"></div>
        <div class="absolute top-1/3 right-1/4 w-16 h-16 bg-white rounded-full animate-bounce-slow"></div>
        <div class="absolute bottom-1/4 left-1/3 w-12 h-12 bg-white rounded-full animate-pulse-slow"></div>
        <div class="absolute bottom-1/3 right-1/3 w-10 h-10 bg-white rounded-full animate-ping"></div>
    </div>

    <!-- Floating Shapes -->
    <div class="absolute top-10 left-10 w-8 h-8 bg-white/20 rounded-full animate-float-1"></div>
    <div class="absolute top-16 right-20 w-6 h-6 bg-white/30 rounded-full animate-float-2"></div>
    <div class="absolute bottom-20 left-20 w-10 h-10 bg-white/15 rounded-full animate-float-3"></div>
    <div class="absolute bottom-10 right-10 w-12 h-12 bg-white/25 rounded-full animate-float-4"></div>

    <!-- Animated Overlay -->
    <div class="absolute inset-0 bg-black/30 animate-pulse-soft"></div>

    <!-- Content Container -->
    <div class="container mx-auto px-6 text-center relative z-10">
        <!-- Animated Main Title -->
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-3 drop-shadow-lg animate-text-focus-in">
            Contact Us
        </h1>

        <!-- Animated Breadcrumb -->
        <nav class="flex justify-center animate-slide-in-bck-center">
            <ol class="flex items-center space-x-2 text-sm md:text-base">
                <li>
                    <a href="index.php" class="hover:text-white/80 transition-all duration-300 hover:scale-110 transform">
                        <i class="fas fa-home mr-1"></i>Home
                    </a>
                </li>
                <li class="flex items-center">
                    <span class="mx-2 animate-pulse"><i class="fas fa-chevron-right text-xs"></i></span>
                    <span class="font-semibold animate-pulse">Contact Us</span>
                </li>
            </ol>
        </nav>

        <!-- Decorative Animated Elements -->
        <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2">
            <div class="w-16 h-1 bg-white/40 rounded-full animate-width-expand"></div>
        </div>
    </div>

    <style>
        /* Custom Animations */
        @keyframes gradient-x {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes float-1 {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        @keyframes float-2 {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-15px) rotate(-180deg);
            }
        }

        @keyframes float-3 {
            0%, 100% {
                transform: translateY(0px) scale(1);
            }
            50% {
                transform: translateY(-25px) scale(1.1);
            }
        }

        @keyframes float-4 {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-18px) rotate(90deg);
            }
        }

        @keyframes text-focus-in {
            0% {
                filter: blur(12px);
                opacity: 0;
            }
            100% {
                filter: blur(0px);
                opacity: 1;
            }
        }

        @keyframes slide-in-bck-center {
            0% {
                transform: translateZ(600px);
                opacity: 0;
            }
            100% {
                transform: translateZ(0);
                opacity: 1;
            }
        }

        @keyframes width-expand {
            0% {
                width: 0px;
                opacity: 0;
            }
            100% {
                width: 64px;
                opacity: 1;
            }
        }

        @keyframes pulse-soft {
            0%, 100% {
                opacity: 0.3;
            }
            50% {
                opacity: 0.4;
            }
        }

        /* Apply Custom Animations */
        .animate-gradient-x {
            background-size: 200% 200%;
            animation: gradient-x 15s ease infinite;
        }

        .animate-float-1 {
            animation: float-1 6s ease-in-out infinite;
        }

        .animate-float-2 {
            animation: float-2 8s ease-in-out infinite;
        }

        .animate-float-3 {
            animation: float-3 7s ease-in-out infinite;
        }

        .animate-float-4 {
            animation: float-4 9s ease-in-out infinite;
        }

        .animate-text-focus-in {
            animation: text-focus-in 1.2s cubic-bezier(0.550, 0.085, 0.680, 0.530) both;
        }

        .animate-slide-in-bck-center {
            animation: slide-in-bck-center 0.7s cubic-bezier(0.250, 0.460, 0.450, 0.940) 0.5s both;
        }

        .animate-width-expand {
            animation: width-expand 1s ease-out 1.2s both;
        }

        .animate-pulse-soft {
            animation: pulse-soft 4s ease-in-out infinite;
        }

        /* Extended Tailwind Animations */
        .animate-ping-slow {
            animation: ping 3s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        .animate-bounce-slow {
            animation: bounce 3s infinite;
        }

        .animate-pulse-slow {
            animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</section>

<!-- Contact Section -->
<div class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Success/Error Messages -->
        <?php if (!empty($success)): ?>
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg text-center" data-aos="fade-in">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-center" data-aos="fade-in">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Heading -->
        <div class="text-center mx-auto mb-10" data-aos="fade-up" style="max-width: 760px;">
            <span class="text-xs font-semibold text-white bg-[#0a1a33] px-3 py-1 rounded-full">Get In Touch</span>
            <h1 class="text-4xl font-bold mt-4 text-[#0a1a33]">We'd Love To Hear From You</h1>
            <p class="text-gray-600 mt-3">Have any questions, feedback, or business inquiries? Please reach out to us using the form or contact details below.</p>
        </div>

        <!-- Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Phone -->
            <div class="bg-white p-6 text-center rounded-xl shadow hover:-translate-y-2 transition duration-300" data-aos="flip-left">
                <div class="w-20 h-20 mx-auto mb-3 rounded-full flex items-center justify-center text-white text-2xl bg-gradient-to-br from-blue-500 to-purple-600">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h5 class="text-lg font-semibold text-[#0a1a33]">Call Us</h5>
                <p class="text-gray-500">Mon-Sat 9am-6pm</p>
                <a href="tel:+919876543210" class="text-blue-600 font-medium hover:underline">+91 98765 43210</a>
            </div>

            <!-- Email -->
            <div class="bg-white p-6 text-center rounded-xl shadow hover:-translate-y-2 transition duration-300" data-aos="flip-left" data-aos-delay="100">
                <div class="w-20 h-20 mx-auto mb-3 rounded-full flex items-center justify-center text-white text-2xl bg-gradient-to-br from-pink-400 to-red-500">
                    <i class="fas fa-envelope"></i>
                </div>
                <h5 class="text-lg font-semibold text-[#0a1a33]">Email Us</h5>
                <p class="text-gray-500">Get reply in 24hrs</p>
                <a href="mailto:info@company.com" class="text-blue-600 font-medium hover:underline">info@company.com</a>
            </div>

            <!-- WhatsApp -->
            <div class="bg-white p-6 text-center rounded-xl shadow hover:-translate-y-2 transition duration-300" data-aos="flip-left" data-aos-delay="200">
                <div class="w-20 h-20 mx-auto mb-3 rounded-full flex items-center justify-center text-white text-2xl bg-gradient-to-br from-green-400 to-green-600">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h5 class="text-lg font-semibold text-[#0a1a33]">WhatsApp</h5>
                <p class="text-gray-500">Chat with us now</p>
                <a href="https://wa.me/919876543210" target="_blank" class="text-blue-600 font-medium hover:underline">Message Us</a>
            </div>

            <!-- Instagram -->
            <div class="bg-white p-6 text-center rounded-xl shadow hover:-translate-y-2 transition duration-300" data-aos="flip-left" data-aos-delay="300">
                <div class="w-20 h-20 mx-auto mb-3 rounded-full flex items-center justify-center text-white text-2xl bg-gradient-to-br from-orange-400 via-pink-600 to-purple-700">
                    <i class="fab fa-instagram"></i>
                </div>
                <h5 class="text-lg font-semibold text-[#0a1a33]">Instagram</h5>
                <p class="text-gray-500">Follow our updates</p>
                <a href="https://instagram.com/yourcompany" target="_blank" class="text-blue-600 font-medium hover:underline">@yourcompany</a>
            </div>
        </div>

        <!-- Form + Map -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Contact Form -->
            <div class="bg-white rounded-xl p-6 shadow border-t-4 border-[#0a1a33]" data-aos="fade-right">
                <form method="POST" action="">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Your Name *</label>
                            <input type="text" name="your_name" required class="w-full mt-1 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-[#0a1a33] transition duration-200" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600">Your Email *</label>
                            <input type="email" name="email" required class="w-full mt-1 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-[#0a1a33] transition duration-200" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600">Subject</label>
                            <input type="text" name="subject" class="w-full mt-1 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-[#0a1a33] transition duration-200" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600">Message *</label>
                            <textarea name="message" required class="w-full mt-1 px-3 py-2 border rounded h-36 focus:outline-none focus:ring-2 focus:ring-[#0a1a33] transition duration-200 resize-none"></textarea>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="bg-[#0a1a33] text-white px-8 py-3 rounded-full hover:bg-[#112244] transition duration-300 focus:outline-none focus:ring-2 focus:ring-[#0a1a33]">Send Message</button>
                    </div>
                </form>
            </div>

            <!-- Map -->
            <div class="rounded-xl overflow-hidden shadow h-full" data-aos="fade-left">
                <iframe class="w-full h-full min-h-[450px]" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sin!4v1603794290143!5m2!1sen!2sin" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
</script> 