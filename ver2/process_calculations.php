<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 1: Retrieve input fields
    $pi_amount_usd = $_POST['pi_amount_usd'];
    $bank_fees_usd = $_POST['bank_fees_usd'];
    $transportation_usd = $_POST['transportation_usd'];
    $export_declaration_usd = $_POST['export_declaration_usd'];
    $exchange_rate = $_POST['exchange_rate'];
    $formal_php = $_POST['formal_php'];
    $informal_php = $_POST['informal_php'];
    $forwarding_fees_php = $_POST['forwarding_fees_php'];
    $local_transpo_php = $_POST['local_transpo_php'];
    $courier_fee = $_POST['courier_fee'];
    $markup_percentage = $_POST['markup_percentage'];
    $downpayment = $_POST['downpayment'];
    $commission_fee = $_POST['commission_fee'];
    $discount_php = $_POST['discount_php'];
    $vat = $_POST['vat'];
    $payment_option = $_POST['payment_option'];
    $months_installment = $_POST['months_installment'];
    $engineer_expense = $_POST['engineer_expense'];

    // Step 2: Calculations (comments included for each step)
    $landed_cost_usd = $pi_amount_usd + $bank_fees_usd + $transportation_usd + $export_declaration_usd; // Total Landed Cost in USD
    $landed_cost_php = $landed_cost_usd * $exchange_rate; // Convert to PHP
    $total_local_cost_php = $landed_cost_php + $formal_php + $informal_php + $forwarding_fees_php + $local_transpo_php; // Add local costs
    $capital_php = $pi_amount_usd * $exchange_rate; // Calculate capital
    $cost_of_money_php = $capital_php * 30; // Cost of money (assuming 30 as multiplier)
    $total_cost_php = $total_local_cost_php + $cost_of_money_php + $courier_fee + $engineer_expense; // Add all costs
    $markup_php = $total_cost_php * ($markup_percentage / 100); // Calculate markup
    $total_plus_markup = $total_cost_php + $markup_php; // Add markup
    $vat_php = ($vat === 'yes') ? $total_plus_markup * 0.12 : 0; // Include VAT if applicable
    $final_total = $total_plus_markup + $vat_php - $downpayment - $discount_php + $commission_fee; // Final total with adjustments

    if ($payment_option === 'installment' && $months_installment > 0) {
        $interest = ($final_total * 0.05) * $months_installment; // Installment interest (5% per month)
        $final_total += $interest;
    }

    // Step 3: Output results
    echo "<h1>Quotation Results</h1>";
    echo "<p>Total Landed Cost (PHP): " . number_format($total_local_cost_php, 2) . "</p>";
    echo "<p>Total Cost + Markup (PHP): " . number_format($total_plus_markup, 2) . "</p>";
    echo "<p>VAT (PHP): " . number_format($vat_php, 2) . "</p>";
    echo "<p>Final Total (PHP): " . number_format($final_total, 2) . "</p>";
}
?>
