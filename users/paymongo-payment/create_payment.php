<?php
// paymongo-payment/create_payment.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 0) Ensure there’s an order staged
if (empty($_SESSION['Ordered'])) {
    header('Location: ../check-out.php');
    exit;
}

$order = $_SESSION['Ordered'];

// 1) Get amount from session (NOT from $_POST)
$grandTotalPesos = (float)($order['grand_total'] ?? 0);
$amountCentavos  = (int) round($grandTotalPesos * 100);

// 2) Enforce minimum (₱100 = 10000 centavos)
if ($amountCentavos < 10000) {
    echo "Sorry, the minimum GCash payment is ₱100.00. Your total is ₱" . number_format($grandTotalPesos, 2) . ".<br>";
    echo '<a href="../check-out.php">Go back to checkout</a>';
    exit;
}

// 3) Your PayMongo Secret Key (move to env var for security in real apps)
$secretKey = "sk_test_qaKiMj4DX7KsfsUZ4SRa2Ndm"; // TODO: store securely

// 4) Build the Payment Link payload (do NOT include 'checkout_url' in request)
$payload = [
    "data" => [
        "attributes" => [
            "amount"   => $amountCentavos, // integer centavos
            "currency" => "PHP",
            "description" => "Coffee Order - " . ($order['customer_name'] ?? 'Guest'),
            "remarks" => "Pay via GCash",
            // Optional: limit methods — comment out if your account doesn’t allow this field
            // "payment_method_types" => ["gcash"]
        ]
    ]
];

// 5) Create the Payment Link
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.paymongo.com/v1/links",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Basic " . base64_encode($secretKey . ":")
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    echo "cURL Error: " . htmlspecialchars($curlErr);
    exit;
}

$resp = json_decode($response, true);

// 6) Redirect to the link’s checkout_url if creation succeeded
if ($httpCode >= 200 && $httpCode < 300 && isset($resp['data']['attributes']['checkout_url'])) {
    // (Optional) Store the link id for later verification/webhook handling
    $_SESSION['paymongo_link_id'] = $resp['data']['id'];

    header("Location: " . $resp['data']['attributes']['checkout_url']);
    exit;
}

// 7) Show clear error details otherwise
echo "Error creating payment link:<br><pre>";
print_r($resp);
echo "</pre>";
echo '<a href="../check-out.php">Go back</a>';

if ($payment_status === 'paid') { // or whatever field PayMongo uses
    header("Location: success.php");
    exit();
} else {
    // Optional: redirect to failure page
    header("Location: payment_failed.php");
    exit();
}
?>