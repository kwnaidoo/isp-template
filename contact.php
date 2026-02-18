<?php
require_once __DIR__ . '/config.php';

// Handle form submission
$sent = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim(strip_tags($_POST['name']        ?? ''));
    $email       = trim(strip_tags($_POST['email']       ?? ''));
    $phone       = trim(strip_tags($_POST['phone']       ?? ''));
    $message     = trim(strip_tags($_POST['message']     ?? ''));
    $productName = trim(strip_tags($_POST['productName'] ?? ''));
    $provider    = trim(strip_tags($_POST['provider']    ?? ''));

    // Validation
    if (empty($name)) {
        $errors[] = 'Full name is required.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }
    if (empty($productName) && empty($message)) {
        $errors[] = 'Please include a message so we know how to help you.';
    }

    if (empty($errors)) {
        $to      = $MAIL_CONFIG['to_email'];
        $subject = 'New Fibre Enquiry' . ($productName ? ': ' . $productName : '');

        $body  = "New enquiry received from the BlackNet website.\n\n";
        $body .= "Name:    $name\n";
        $body .= "Email:   $email\n";
        if ($phone)       $body .= "Phone:   $phone\n";
        if ($productName) $body .= "Package: $productName\n";
        if ($provider)    $body .= "Network: $provider\n";
        if ($message)     $body .= "\nMessage:\n$message\n";

        try {
            $mailError = '';
            $sent = sendWebsiteEmail($to, $subject, $body, $email, $mailError);
            if (!$sent) {
                $errors[] = 'Unable to send right now. Please WhatsApp us at 081 471 1466.' . ($mailError !== '' ? ' (' . $mailError . ')' : '');
            }
        } catch (Throwable $e) {
            $errors[] = 'Unable to send right now. Please WhatsApp us at 081 471 1466.';
        }
    }
}

// Read pre-fill params from GET (or retain from POST on error)
$preProduct  = htmlspecialchars(trim(strip_tags($_GET['productName'] ?? $_POST['productName'] ?? '')));
$preProvider = htmlspecialchars(trim(strip_tags($_GET['provider']    ?? $_POST['provider']    ?? '')));
$preName     = htmlspecialchars($_POST['name']    ?? '');
$preEmail    = htmlspecialchars($_POST['email']   ?? '');
$prePhone    = htmlspecialchars($_POST['phone']   ?? '');
$preMessage  = htmlspecialchars($_POST['message'] ?? '');
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Started - BlackNet</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="./favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="./favicon.png">

    <!-- Compiled Tailwind CSS -->
    <link rel="stylesheet" href="./tailwind.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="font-sans text-gray-800 bg-gray-50 overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-black/95 backdrop-blur-md shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="index.php" class="flex items-center">
                    <div class="bg-white rounded-full overflow-hidden w-12 h-12 md:w-14 md:h-14 hover:scale-105 transition-all duration-300">
                        <img src="./images/logo.png" alt="BlackNet" class="w-full h-full object-contain p-1">
                    </div>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="lg:hidden text-white p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path id="menuClose" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <!-- Desktop Menu -->
                <ul class="hidden lg:flex items-center space-x-6">
                    <li><a href="index.php#home"     class="text-white hover:text-primary-light transition-colors font-medium">HOME</a></li>
                    <li><a href="index.php#internet" class="text-white hover:text-primary-light transition-colors font-medium">INTERNET</a></li>
                    <li><a href="https://wa.me/27814711466?text=Hi,%20I%27m%20interested%20in%20BlackNet%20fibre%20packages" target="_blank" class="text-white hover:text-primary-light transition-colors font-medium">CHECK COVERAGE</a></li>
                    <li><a href="index.php#about"    class="text-white hover:text-primary-light transition-colors font-medium">ABOUT US</a></li>
                    <li><a href="index.php#contact"  class="text-white hover:text-primary-light transition-colors font-medium">CONTACT</a></li>
                </ul>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden lg:hidden mt-4 pb-4">
                <ul class="flex flex-col space-y-3">
                    <li><a href="index.php#home"     class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">HOME</a></li>
                    <li><a href="index.php#internet" class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">INTERNET</a></li>
                    <li><a href="https://wa.me/27814711466?text=Hi,%20I%27m%20interested%20in%20BlackNet%20fibre%20packages" target="_blank" class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">CHECK COVERAGE</a></li>
                    <li><a href="index.php#about"    class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">ABOUT US</a></li>
                    <li><a href="index.php#contact"  class="block text-white hover:text-primary-light transition-colors font-medium py-2">CONTACT</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="min-h-screen pt-24 pb-16 flex items-center justify-center">
        <div class="container mx-auto px-4 max-w-lg">

            <?php if ($sent): ?>
            <!-- Success State -->
            <div class="bg-white rounded-2xl shadow-xl p-10 text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-3">Thank you, we'll be in touch soon.</h2>
                <p class="text-gray-500 mb-8">One of our team members will contact you shortly to get you connected.</p>
                <a href="index.php" class="inline-block bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 px-8 rounded-full hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    Back to Home
                </a>
            </div>

            <?php else: ?>
            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

                <!-- Header -->
                <div class="bg-gradient-to-br from-primary to-primary-dark px-8 py-8 text-white text-center">
                    <h1 class="text-2xl font-bold mb-1">Get Started with BlackNet</h1>
                    <p class="text-primary-light text-sm">Fill in your details and we'll be in touch.</p>
                </div>

                <?php if ($preProduct || $preProvider): ?>
                <!-- Selected Package Banner -->
                <div class="bg-blue-50 border-b border-blue-100 px-8 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary mb-1">Your Selected Package</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <?php if ($preProduct): ?>
                        <span class="bg-white border border-primary/20 text-gray-800 font-semibold text-sm px-3 py-1 rounded-full shadow-sm">
                            <?= $preProduct ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($preProvider): ?>
                        <span class="bg-primary/10 text-primary font-medium text-sm px-3 py-1 rounded-full capitalize">
                            <?= $preProvider ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Form -->
                <form method="POST" action="contact.php<?= ($preProduct || $preProvider) ? '?productName=' . urlencode($preProduct) . '&provider=' . urlencode($preProvider) : '' ?>" class="px-8 py-8 space-y-5">

                    <!-- Hidden fields -->
                    <input type="hidden" name="productName" value="<?= $preProduct ?>">
                    <input type="hidden" name="provider"    value="<?= $preProvider ?>">

                    <?php if (!empty($errors)): ?>
                    <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-600 space-y-1">
                        <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="name">Full Name <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?= $preName ?>"
                            placeholder="e.g. John Smith"
                            required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="email">Email Address <span class="text-red-500">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= $preEmail ?>"
                            placeholder="e.g. john@example.com"
                            required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                        >
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="phone">Phone Number <span class="text-gray-400 font-normal text-xs">(optional)</span></label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?= $prePhone ?>"
                            placeholder="e.g. 082 000 0000"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                        >
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="message">
                            Message <?php if (!$preProduct): ?><span class="text-red-500">*</span><?php else: ?><span class="text-gray-400 font-normal text-xs">(optional)</span><?php endif; ?>
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            placeholder="How can we help you?"
                            <?= !$preProduct ? 'required' : '' ?>
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all resize-none"
                        ><?= $preMessage ?></textarea>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full hover:shadow-xl transition-all duration-300 hover:-translate-y-1 mt-2"
                    >
                        Submit Enquiry
                    </button>

                    <?php
                        $waText = ($preProduct && $preProvider)
                            ? "Hi, I'm interested in {$preProduct} from {$preProvider}"
                            : "Hi, I'm interested in BlackNet fibre packages";
                        $waUrl = 'https://wa.me/27814711466?text=' . rawurlencode($waText);
                    ?>
                    <div class="flex items-center justify-center gap-1.5 text-xs text-gray-400">
                        Or WhatsApp us:
                        <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="flex items-center gap-1 text-green-600 hover:text-green-700 font-medium hover:underline">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            0814711466
                        </a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

        </div>
    </main>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu    = document.getElementById('mobileMenu');
        const menuOpen      = document.getElementById('menuOpen');
        const menuClose     = document.getElementById('menuClose');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            menuOpen.classList.toggle('hidden');
            menuClose.classList.toggle('hidden');
        });
    </script>
</body>
</html>
