<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

$pdo = null;
$dbError = null;
try {
    $pdo = Database::connection($appConfig['db']);
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

$route = $_GET['route'] ?? '';
if ($route === '' && !empty($_SERVER['REQUEST_URI'])) {
    $path = parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $trimmed = trim($path, '/');
    if ($trimmed !== '' && $trimmed !== 'index.php') {
        $route = $trimmed;
    }
}
if ($route === '') {
    $route = 'home';
}

$ownerToken = session_owner_token();
$dateOptions = build_date_options();

if ($dbError !== null || $pdo === null) {
    $pageTitle = 'Koneksi Database Belum Siap';
    $viewFile = dirname(__DIR__) . '/src/views/db_error.php';
    $viewData = ['dbError' => $dbError];
    require dirname(__DIR__) . '/src/views/layout.php';
    exit;
}

$repo = new BookingRepository($pdo);
$activeBookingId = isset($_SESSION['active_booking_id']) ? (int) $_SESSION['active_booking_id'] : null;

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['_csrf'] ?? null)) {
        flash_set('error', 'Token keamanan sesi tidak valid. Silakan ulangi aksi Anda.');
        redirect_to($route);
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'select_flight') {
        $flightId = (int) ($_POST['flight_id'] ?? 0);
        $offset = (int) ($_POST['offset'] ?? 14);
        if (!isset($dateOptions[$offset])) {
            $offset = 14;
        }
        $dateIso = $dateOptions[$offset]['iso'];
        $bookingId = $repo->createOrUpdateDraftBooking($ownerToken, $flightId, $dateIso, $activeBookingId);
        $_SESSION['active_booking_id'] = $bookingId;
        $_SESSION['search_offset'] = $offset;
        redirect_to('passenger');
    }

    if ($action === 'save_passenger') {
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $validation = validate_passenger_input(
            (string) ($_POST['full_name'] ?? ''),
            (string) ($_POST['phone'] ?? '')
        );
        if (!$validation['valid']) {
            flash_set('passenger_errors', $validation['errors']);
            flash_set('passenger_old', [
                'full_name' => (string) ($_POST['full_name'] ?? ''),
                'phone' => (string) ($_POST['phone'] ?? ''),
            ]);
            redirect_to('passenger');
        }
        $repo->savePassenger($activeBookingId, $validation['full_name'], $validation['phone']);
        redirect_to('addons');
    }

    if ($action === 'save_addons') {
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $addons = $repo->getActiveAddons();
        $mode = (string) ($_POST['submit_mode'] ?? 'continue');

        if ($mode === 'reject_all') {
            $decisions = [];
            foreach ($addons as $addon) {
                $decisions[(int) $addon['id']] = 'no';
            }
            $repo->saveAddonDecisions($activeBookingId, $ownerToken, $decisions);
            flash_set('success', 'Kedua layanan tambahan ditandai: Tidak, terima kasih.');
            redirect_to('addons');
        }

        $postedChoices = isset($_POST['addon']) && is_array($_POST['addon']) ? $_POST['addon'] : [];
        $check = validate_addons_submission($addons, $postedChoices);

        if (!$check['valid']) {
            // Simpan pilihan yang sudah dijawab agar tidak hilang
            if (count($check['choices']) > 0) {
                $repo->saveAddonDecisions($activeBookingId, $ownerToken, $check['choices']);
            }
            flash_set(
                'error',
                'Pilih Ya atau Tidak terlebih dahulu untuk: ' . implode(', ', $check['missing']) . '.'
            );
            redirect_to('addons');
        }

        $repo->saveAddonDecisions($activeBookingId, $ownerToken, $check['choices']);
        redirect_to('payment');
    }

    if ($action === 'process_payment') {
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $method = validate_payment_method(isset($_POST['payment_method']) ? (string) $_POST['payment_method'] : null);
        $simulateFail = isset($_POST['simulate_failure']) && $_POST['simulate_failure'] === '1';

        if ($method === null) {
            flash_set('error', 'Pilih metode pembayaran terlebih dahulu.');
            redirect_to('payment');
        }

        $result = $repo->processPaymentAttempt($activeBookingId, $ownerToken, $method, $simulateFail);
        if ($result['status'] === 'expired') {
            unset($_SESSION['active_booking_id']);
            flash_set('error', $result['message']);
            redirect_to('search');
        }

        if (!$result['ok']) {
            flash_set('payment_failed', $result['message']);
            redirect_to('payment');
        }

        $_SESSION['last_confirmed_booking_id'] = $activeBookingId;
        unset($_SESSION['active_booking_id']);
        redirect_to('confirmation');
    }

    if ($action === 'fill_nara') {
        if ($activeBookingId !== null) {
            $repo->savePassenger($activeBookingId, 'Nara Putri', '081234567890');
            flash_set('success', 'Data contoh Nara Putri disimpan ke draf pemesanan aktif.');
        } else {
            $_SESSION['prefill_nara'] = ['full_name' => 'Nara Putri', 'phone' => '081234567890'];
            flash_set('success', 'Data contoh Nara Putri siap dipakai pada formulir penumpang.');
        }
        redirect_to('profile');
    }

    if ($action === 'reset_draft') {
        unset($_SESSION['active_booking_id'], $_SESSION['last_confirmed_booking_id'], $_SESSION['prefill_nara']);
        flash_set('success', 'Sesi pemesanan dimulai ulang.');
        redirect_to('home');
    }
}

// Handle GET Routes
$viewData = [
    'route' => $route,
    'dateOptions' => $dateOptions,
    'flashError' => flash_get('error'),
    'flashSuccess' => flash_get('success'),
];

switch ($route) {
    case 'home':
        $pageTitle = 'Beranda — Tiket Pesawat';
        $viewFile = dirname(__DIR__) . '/src/views/home.php';
        break;

    case 'search':
        $selectedOffset = (int) ($_GET['offset'] ?? ($_SESSION['search_offset'] ?? 14));
        if (!isset($dateOptions[$selectedOffset])) {
            $selectedOffset = 14;
        }
        $viewData['selectedOffset'] = $selectedOffset;
        $pageTitle = 'Cari Tiket Pesawat';
        $viewFile = dirname(__DIR__) . '/src/views/search.php';
        break;

    case 'results':
        $selectedOffset = (int) ($_GET['offset'] ?? ($_SESSION['search_offset'] ?? 14));
        if (!isset($dateOptions[$selectedOffset])) {
            $selectedOffset = 14;
        }
        $_SESSION['search_offset'] = $selectedOffset;
        $sort = ($_GET['sort'] ?? 'cheapest') === 'earliest' ? 'earliest' : 'cheapest';
        $flights = $repo->getFlightsByOffset($selectedOffset, $sort);
        $viewData['selectedOffset'] = $selectedOffset;
        $viewData['sort'] = $sort;
        $viewData['flights'] = $flights;
        $pageTitle = 'Hasil Pencarian SUB → DPS';
        $viewFile = dirname(__DIR__) . '/src/views/results.php';
        break;

    case 'detail':
        $flightId = (int) ($_GET['flight_id'] ?? 0);
        $offset = (int) ($_GET['offset'] ?? ($_SESSION['search_offset'] ?? 14));
        if (!isset($dateOptions[$offset])) {
            $offset = 14;
        }
        $flight = $repo->getFlightById($flightId);
        if ($flight === null) {
            flash_set('error', 'Jadwal penerbangan tidak ditemukan.');
            redirect_to('results', ['offset' => $offset]);
        }
        $viewData['flight'] = $flight;
        $viewData['selectedOffset'] = $offset;
        $pageTitle = 'Detail Penerbangan';
        $viewFile = dirname(__DIR__) . '/src/views/detail.php';
        break;

    case 'passenger':
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $booking = $repo->getFullBooking($activeBookingId, $ownerToken);
        if ($booking === null) {
            redirect_to('search');
        }
        $prefill = $_SESSION['prefill_nara'] ?? [];
        $viewData['booking'] = $booking;
        $viewData['errors'] = flash_get('passenger_errors', []);
        $viewData['old'] = flash_get('passenger_old', [
            'full_name' => $booking['passenger_name'] ?: ($prefill['full_name'] ?? ''),
            'phone' => $booking['passenger_phone'] ?: ($prefill['phone'] ?? ''),
        ]);
        $pageTitle = 'Data Penumpang (Langkah 1)';
        $viewFile = dirname(__DIR__) . '/src/views/passenger.php';
        break;

    case 'addons':
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $booking = $repo->getFullBooking($activeBookingId, $ownerToken);
        if ($booking === null) {
            redirect_to('search');
        }
        $viewData['booking'] = $booking;
        $viewData['addons'] = $repo->getActiveAddons();
        $pageTitle = 'Layanan Tambahan (Langkah 2)';
        $viewFile = dirname(__DIR__) . '/src/views/addons.php';
        break;

    case 'addon-detail':
        $addonId = (int) ($_GET['id'] ?? 0);
        $addon = $repo->getAddonById($addonId);
        if ($addon === null) {
            flash_set('error', 'Detail layanan tidak ditemukan.');
            redirect_to('addons');
        }
        $viewData['addon'] = $addon;
        $pageTitle = 'Detail Layanan Tambahan';
        $viewFile = dirname(__DIR__) . '/src/views/addon_detail.php';
        break;

    case 'cost-breakdown':
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $booking = $repo->getFullBooking($activeBookingId, $ownerToken);
        if ($booking === null) {
            redirect_to('search');
        }
        $viewData['booking'] = $booking;
        $viewData['addons'] = $repo->getActiveAddons();
        $viewData['fromRoute'] = ($_GET['from'] ?? 'addons') === 'payment' ? 'payment' : 'addons';
        $pageTitle = 'Rincian Biaya';
        $viewFile = dirname(__DIR__) . '/src/views/cost_breakdown.php';
        break;

    case 'payment':
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $repo->ensurePaymentWindow($activeBookingId, $ownerToken);
        $booking = $repo->getFullBooking($activeBookingId, $ownerToken);
        if ($booking === null) {
            redirect_to('search');
        }
        $addons = $repo->getActiveAddons();
        if (count($booking['addon_decisions']) < count($addons)) {
            flash_set('error', 'Silakan lengkapi pilihan Ya/Tidak untuk semua layanan tambahan terlebih dahulu.');
            redirect_to('addons');
        }
        $remainingSeconds = 1499;
        if (!empty($booking['payment_expires_at'])) {
            $exp = new DateTimeImmutable((string) $booking['payment_expires_at'], new DateTimeZone('Asia/Jakarta'));
            $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
            $remainingSeconds = max(0, $exp->getTimestamp() - $now->getTimestamp());
        }
        $viewData['booking'] = $booking;
        $viewData['addons'] = $addons;
        $viewData['remainingSeconds'] = $remainingSeconds;
        $viewData['paymentFailedMsg'] = flash_get('payment_failed');
        $pageTitle = 'Pembayaran (Langkah 3)';
        $viewFile = dirname(__DIR__) . '/src/views/payment.php';
        break;

    case 'confirmation':
        $confirmedId = isset($_SESSION['last_confirmed_booking_id'])
            ? (int) $_SESSION['last_confirmed_booking_id']
            : 0;
        $booking = $confirmedId > 0 ? $repo->getFullBooking($confirmedId, $ownerToken) : null;
        if ($booking === null || $booking['status'] !== 'paid') {
            redirect_to('orders');
        }
        $viewData['booking'] = $booking;
        $viewData['addons'] = $repo->getActiveAddons();
        $pageTitle = 'Konfirmasi Pemesanan';
        $viewFile = dirname(__DIR__) . '/src/views/confirmation.php';
        break;

    case 'orders':
        $viewData['orders'] = $repo->getPaidOrdersBySession($ownerToken);
        $viewData['addons'] = $repo->getActiveAddons();
        $pageTitle = 'Pesanan Saya';
        $viewFile = dirname(__DIR__) . '/src/views/orders.php';
        break;

    case 'profile':
        $booking = $activeBookingId !== null ? $repo->getFullBooking($activeBookingId, $ownerToken) : null;
        $viewData['booking'] = $booking;
        $viewData['prefill'] = $_SESSION['prefill_nara'] ?? [];
        $pageTitle = 'Profil';
        $viewFile = dirname(__DIR__) . '/src/views/profile.php';
        break;

    case 'help':
        $backRoute = (string) ($_GET['from'] ?? 'home');
        $allowedBack = ['home', 'addons', 'payment', 'confirmation', 'orders', 'profile'];
        $viewData['backRoute'] = in_array($backRoute, $allowedBack, true) ? $backRoute : 'home';
        $pageTitle = 'Bantuan';
        $viewFile = dirname(__DIR__) . '/src/views/help.php';
        break;

    default:
        $pageTitle = 'Beranda — Tiket Pesawat';
        $viewFile = dirname(__DIR__) . '/src/views/home.php';
        break;
}

require dirname(__DIR__) . '/src/views/layout.php';
