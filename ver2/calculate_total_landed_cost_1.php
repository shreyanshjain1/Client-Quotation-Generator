<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve input fields
    $pi_amount_usd = floatval($_POST['pi_amount_usd'] ?? 0);
    $bank_fees_usd = floatval($_POST['bank_fees_usd'] ?? 0);
    $transportation_usd = floatval($_POST['transportation_usd'] ?? 0);
    $export_declaration_usd = floatval($_POST['export_declaration_usd'] ?? 0);
    $exchange_rate = floatval($_POST['exchange_rate'] ?? 0);
    $formal_php = floatval($_POST['formal_php'] ?? 0);
    $informal_php = floatval($_POST['informal_php'] ?? 0);
    $forwarding_fees_php = floatval($_POST['forwarding_fees_php'] ?? 0);
    $local_transpo_php = floatval($_POST['local_transpo_php'] ?? 0);

    // Calculate Total Landed Cost 1
    $total_usd_cost = $pi_amount_usd + $bank_fees_usd + $transportation_usd + $export_declaration_usd;
    $usd_to_php = $total_usd_cost * $exchange_rate;
    $local_costs_php = $formal_php + $informal_php + $forwarding_fees_php + $local_transpo_php;
    $total_landed_cost_1 = $usd_to_php + $local_costs_php;

    // Return the result as JSON
    echo json_encode(['total_landed_cost_1' => number_format($total_landed_cost_1, 2)]);
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['error' => 'Invalid request method']);
}
