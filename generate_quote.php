<?php
require('fpdf/fpdf.php');

// Ensure the uploads directory exists
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

// Fetch POST data
$customer_name = $_POST['customer_name'] ?? '';
$customer_details = $_POST['customer_details'] ?? '';
$product_name = $_POST['product_name'] ?? '';
$product_quantity = $_POST['product_quantity'] ?? 1;
$pi_amount = $_POST['pi_amount'] ?? 0;
$exchange_rate = $_POST['exchange_rate'] ?? 0;
$bank_fees = $_POST['bank_fees'] ?? 0;
$transportation_fees = $_POST['transportation_fees'] ?? 0;
$duties_taxes = $_POST['duties_taxes'] ?? 0;
$courier_fees = $_POST['courier_fees'] ?? 0;
$engineer_expenses = $_POST['engineer_expenses'] ?? 0;
$installation_opex = $_POST['installation_opex'] ?? 0;
$markup_percentage = $_POST['markup'] ?? 0;
$payment_option = $_POST['payment_option'] ?? 'Cash';
$term_months = $_POST['term_months'] ?? 12;
$cost_of_money = $_POST['cost_of_money'] ?? 9;
$down_payment = $_POST['down_payment'] ?? 0;
$commission_fee = $_POST['commission_fee'] ?? 0;
$with_vat = $_POST['with_vat'] ?? 'yes';
$notes = $_POST['notes'] ?? '';

// Handle image upload
$image_path = '';
if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
    $uploaded_file = $_FILES['product_image']['tmp_name'];
    $image_path = 'uploads/' . basename($_FILES['product_image']['name']);
    if (!move_uploaded_file($uploaded_file, $image_path)) {
        $image_path = ''; // Fallback in case of upload failure
    }
}

// Calculations
$landed_cost_1 = ($pi_amount * $exchange_rate) + $bank_fees + $transportation_fees + $duties_taxes;
$landed_cost_2 = $landed_cost_1 + $courier_fees + $engineer_expenses + $installation_opex;

$markup_amount = $landed_cost_2 * ($markup_percentage / 100);
$total_with_markup = $landed_cost_2 + $markup_amount;

$vat = ($with_vat === 'yes') ? $total_with_markup * 0.12 : 0;
$total_cost = $total_with_markup + $vat + $commission_fee;

$total_payable = $total_cost - $down_payment;

// Initialize monthly payment
$monthly_payment = 0;

if ($payment_option === 'Installment') {
    $financed_amount = $total_cost - $down_payment;
    $monthly_interest_rate = $cost_of_money / 100 / 12;
    $base_monthly_payment = $financed_amount / $term_months;
    $monthly_payment = $base_monthly_payment + ($financed_amount * $monthly_interest_rate);
} else {
    $base_monthly_payment = 0;
    $monthly_payment = 0;
}

// Custom PDF Class
class PDF extends FPDF
{
    function Header()
    {
        if (file_exists('logo.jpg')) {
            $this->Image('logo.jpg', 10, 10, 30);
        }
        $this->SetFont('Arial', 'B', 12);
        $this->SetXY(45, 10);
        $this->Cell(0, 8, 'HealthWinds', 0, 1);
        $this->SetFont('Arial', '', 10);
        $this->SetXY(45, 15);
        $this->Cell(0, 8, '#123 Sample Street, Olongapo City, Zambales', 0, 1);
        $this->SetXY(45, 20);
        $this->Cell(0, 8, '0912312312', 0, 1);
        $this->SetFillColor(128, 0, 128);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 15);
        $this->SetXY(135, 10);
        $this->Cell(60, 10, 'QUOTATION', 0, 1, 'C', true);
        $this->SetXY(135, 20);
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(60, 5, 'Date: ' . date('F d, Y'), 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    function AddBlueLine($title)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor(0, 102, 204);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(0, 8, $title, 0, 1, 'C', true);
        $this->SetTextColor(0, 0, 0);
        $this->Ln(2);
    }

    function AddCustomerDetails($customer_name, $customer_details)
    {
        $this->SetFont('Arial', '', 10);
        $this->Cell(50, 8, 'Quotation for:', 0, 0, 'L');
        $this->Cell(0, 8, $customer_name, 0, 1);
        $this->Cell(50, 8, 'Customer Details:', 0, 0, 'L');
        $this->MultiCell(0, 8, $customer_details);
        $this->Ln(5);
    }

    function AddProductDetails($product_name, $product_quantity, $total_cost, $image_path)
    {
        $this->AddBlueLine('Product Details');
        $this->SetFont('Arial', '', 10);
        $this->Cell(60, 8, 'Name', 0, 0, 'L');
        $this->Cell(60, 8, 'Quantity', 0, 0, 'C');
        $this->Cell(60, 8, 'Total Cost', 0, 1, 'R');

        $this->Cell(60, 8, $product_name, 0, 0, 'L');
        $this->Cell(60, 8, $product_quantity, 0, 0, 'C');
        $this->Cell(60, 8, number_format($total_cost, 2) . ' PHP', 0, 1, 'R');

        if ($image_path) {
            $this->Image($image_path, 10, $this->GetY() + 10, 50);
            $this->Ln(50);
        }
    }

    function AddPaymentDetails($down_payment, $total_payable, $monthly_payment, $term_months)
    {
        $this->AddBlueLine('Cost Breakdown');
        $this->SetFont('Arial', '', 10);
        $this->Cell(60, 8, 'Downpayment:', 0, 0, 'L');
        $this->Cell(60, 8, 'Total Payable Cost:', 0, 0, 'C');
        $this->Cell(60, 8, 'Monthly Payment:', 0, 1, 'R');

        $this->Cell(60, 8, number_format($down_payment, 2) . ' PHP', 0, 0, 'L');
        $this->Cell(60, 8, number_format($total_payable, 2) . ' PHP', 0, 0, 'C');
        $this->Cell(60, 8, number_format($monthly_payment, 2) . ' PHP', 0, 1, 'R');

        $this->Ln(5);
        $this->Cell(60, 8, 'Number of Months:', 0, 0, 'L');
        $this->Cell(60, 8, $term_months . ' months', 0, 1);
    }

    function AddInstallmentSchedule($base_monthly_payment, $term_months, $financed_amount, $monthly_interest_rate)
    {
        $this->AddBlueLine('Payment Schedule');
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(30, 8, 'Payment #', 0, 0, 'L');
        $this->Cell(60, 8, 'Date of Payment', 0, 0, 'C');
        $this->Cell(80, 8, 'Amount to Pay', 0, 1, 'R');

        $this->SetFont('Arial', '', 10);
        for ($i = 1; $i <= $term_months; $i++) {
            $payment_date = date('F d, Y', strtotime("+$i months"));
            $cost_of_money = $financed_amount * $monthly_interest_rate;
            $amount_to_pay = $base_monthly_payment + $cost_of_money;
            $financed_amount -= $base_monthly_payment;

            $this->Cell(30, 8, '#' . $i, 0, 0, 'L');
            $this->Cell(60, 8, $payment_date, 0, 0, 'C');
            $this->Cell(80, 8, number_format($amount_to_pay, 2) . ' PHP', 0, 1, 'R');
        }
    }

    function AddNotes()
    {
        $this->AddPage();
        $this->SetFont('Arial', '', 8);
        $this->MultiCell(0, 8, "*Kindly note:\n1. Quotation is valid up to 30 days after date of receipt.\n2. Quotation is valid up to 30 days after date of receipt.\n\nWe are looking forward to your positive feedback. We are happy to discuss this quote with you and answer any questions you might have. Thank you again for your quote request.", 0, 'L');
    }
}

// Generate PDF
$pdf = new PDF();
$pdf->AddPage();

// Add customer details
$pdf->AddCustomerDetails($customer_name, $customer_details);

// Add product details
$pdf->AddProductDetails($product_name, $product_quantity, $total_cost, $image_path);

// Add payment details
$pdf->AddPaymentDetails($down_payment, $total_payable, $monthly_payment, $term_months);

// Add installment schedule if applicable
if ($payment_option === 'Installment') {
    $pdf->AddInstallmentSchedule($base_monthly_payment, $term_months, $financed_amount, $monthly_interest_rate);
}

// Add notes on second page
$pdf->AddNotes();

// Output PDF
$pdf->Output('I', 'Quotation.pdf');
?>
