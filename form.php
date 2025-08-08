<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        form {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h3 {
            color: #555;
            margin-top: 30px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 1 1 calc(33.33% - 15px);
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            flex: 1 1 100%;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        input, select, textarea {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.02);
        }

        textarea {
            resize: none;
        }
    </style>
</head>
<body>
    <h1>ALOVET Quotation Generator</h1>
    <form action="generate_quote.php" method="POST" enctype="multipart/form-data">
        <!-- Customer Details -->
        <h3>Customer Details</h3>
        <div class="form-row">
            <div class="form-group">
                <label for="customer_name">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" required>
            </div>
            <div class="form-group full-width">
                <label for="customer_details">Customer Details:</label>
                <textarea id="customer_details" name="customer_details" rows="4" required></textarea>
            </div>
        </div>

        <!-- Product Details -->
        <h3>Product Details</h3>
        <div class="form-row">
            <div class="form-group">
                <label for="product_name">Product Name:</label>
                <select id="product_name" name="product_name" required>
                    <option value="X-Ray Machine">X-Ray Machine</option>
                    <option value="MRI Scanner">MRI Scanner</option>
                    <option value="Ultrasound">Ultrasound</option>
                </select>
            </div>
            <div class="form-group">
                <label for="product_image">Upload Product Photo:</label>
                <input type="file" id="product_image" name="product_image" accept="image/*" required>
            </div>
            <div class="form-group">
                <label for="product_quantity">Quantity:</label>
                <input type="number" id="product_quantity" name="product_quantity" min="1" value="1" required>
            </div>
        </div>

        <!-- Landed Cost 1 -->
        <h3>Total Landed Cost 1</h3>
        <div class="form-row">
            <div class="form-group">
                <label for="pi_amount">PI Amount (USD):</label>
                <input type="number" id="pi_amount" name="pi_amount" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="exchange_rate">Exchange Rate (PHP/USD):</label>
                <input type="number" id="exchange_rate" name="exchange_rate" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="bank_fees">Bank Fees (PHP):</label>
                <input type="number" id="bank_fees" name="bank_fees" step="0.01" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="transportation_fees">Transportation/Export Declaration (PHP):</label>
                <input type="number" id="transportation_fees" name="transportation_fees" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="duties_taxes">Duties and Taxes (PHP):</label>
                <input type="number" id="duties_taxes" name="duties_taxes" step="0.01" required>
            </div>
        </div>

        <!-- Landed Cost 2 -->
        <h3>Total Landed Cost 2</h3>
        <div class="form-row">
            <div class="form-group">
                <label for="courier_fees">Courier Fees (PHP):</label>
                <input type="number" id="courier_fees" name="courier_fees" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="courier_location">Location:</label>
                <select id="courier_location" name="courier_location" required>
                    <option value="Luzon">Luzon</option>
                    <option value="Visayas">Visayas</option>
                    <option value="Mindanao">Mindanao</option>
                </select>
            </div>
            <div class="form-group">
                <label for="courier_type">Courier Type:</label>
                <select id="courier_type" name="courier_type" required>
                    <option value="Roro">Roro</option>
                    <option value="Air">Air</option>
                </select>
            </div>
        </div>

        <!-- Additional Costs -->
        <h3>Additional Costs</h3>
        <div class="form-row">
            <div class="form-group">
                <label for="markup">Markup Percentage (%):</label>
                <input type="number" id="markup" name="markup" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="payment_option">Payment Option:</label>
                <select id="payment_option" name="payment_option" required>
                    <option value="Cash">Cash</option>
                    <option value="Installment">Installment</option>
                </select>
            </div>
            <div class="form-group">
                <label for="term_months">Term of Months (if Installment):</label>
                <input type="number" id="term_months" name="term_months" value="12" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="cost_of_money">Cost of Money (% Interest):</label>
                <input type="number" id="cost_of_money" name="cost_of_money" value="9" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="down_payment">Downpayment (PHP):</label>
                <input type="number" id="down_payment" name="down_payment" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="commission_fee">Commission Fee (PHP):</label>
                <input type="number" id="commission_fee" name="commission_fee" step="0.01" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="with_vat">Include VAT (12%)?</label>
                <select id="with_vat" name="with_vat" required>
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="form-group full-width">
                <label for="notes">Notes:</label>
                <textarea id="notes" name="notes" rows="4"></textarea>
            </div>
        </div>

        <button type="submit">Generate Quotation</button>
    </form>
</body>
</html>
