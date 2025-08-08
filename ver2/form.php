<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        h1 {
            text-align: center;
            color: #007BFF;
        }
        .section {
            margin-bottom: 30px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #fff4e6;
        }
        .section h2 {
            font-size: 1.2rem;
            color: #333;
            margin-top: 0;
            margin-bottom: 10px;
            text-decoration: underline;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .result {
            margin-top: 15px;
            font-weight: bold;
            color: #007BFF;
        }
    </style>
    <script>
        function calculateLandedCost1() {
            // Gather input values
            const formData = new FormData();
            formData.append('pi_amount_usd', document.getElementById('pi_amount_usd').value || 0);
            formData.append('bank_fees_usd', document.getElementById('bank_fees_usd').value || 0);
            formData.append('transportation_usd', document.getElementById('transportation_usd').value || 0);
            formData.append('export_declaration_usd', document.getElementById('export_declaration_usd').value || 0);
            formData.append('exchange_rate', document.getElementById('exchange_rate').value || 0);
            formData.append('formal_php', document.getElementById('formal_php').value || 0);
            formData.append('informal_php', document.getElementById('informal_php').value || 0);
            formData.append('forwarding_fees_php', document.getElementById('forwarding_fees_php').value || 0);
            formData.append('local_transpo_php', document.getElementById('local_transpo_php').value || 0);

            // Send data to calculation file
            fetch('calculate_total_landed_cost_1.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.total_landed_cost_1) {
                    document.getElementById('total_landed_cost_1').textContent = data.total_landed_cost_1;
                } else {
                    document.getElementById('total_landed_cost_1').textContent = 'Error';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('total_landed_cost_1').textContent = 'Error';
            });
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Quotation Generator</h1>
        <form oninput="calculateLandedCost1(); return false;">
            <!-- Total Landed Cost 1 -->
            <div class="section">
                <h2>Total Landed Cost 1</h2>
                <div class="form-grid">
                    <div>
                        <label for="pi_amount_usd">PI Amount (USD):</label>
                        <input type="number" step="0.01" id="pi_amount_usd" name="pi_amount_usd" required>
                    </div>
                    <div>
                        <label for="bank_fees_usd">Bank Fees (USD):</label>
                        <input type="number" step="0.01" id="bank_fees_usd" name="bank_fees_usd">
                    </div>
                    <div>
                        <label for="transportation_usd">Transportation (USD):</label>
                        <input type="number" step="0.01" id="transportation_usd" name="transportation_usd">
                    </div>
                    <div>
                        <label for="export_declaration_usd">Export Declaration (USD):</label>
                        <input type="number" step="0.01" id="export_declaration_usd" name="export_declaration_usd">
                    </div>
                    <div>
                        <label for="exchange_rate">Exchange Rate (PHP):</label>
                        <input type="number" step="0.01" id="exchange_rate" name="exchange_rate" required>
                    </div>
                    <div>
                        <label for="formal_php">Formal Costs (PHP):</label>
                        <input type="number" step="0.01" id="formal_php" name="formal_php">
                    </div>
                    <div>
                        <label for="informal_php">Informal Costs (PHP):</label>
                        <input type="number" step="0.01" id="informal_php" name="informal_php">
                    </div>
                    <div>
                        <label for="forwarding_fees_php">Forwarding Fees (PHP):</label>
                        <input type="number" step="0.01" id="forwarding_fees_php" name="forwarding_fees_php">
                    </div>
                    <div>
                        <label for="local_transpo_php">Local Transpo Charges (PHP):</label>
                        <input type="number" step="0.01" id="local_transpo_php" name="local_transpo_php">
                    </div>
                </div>
                <!-- Display Total Landed Cost 1 -->
                <div class="result">
                    <label>Total Landed Cost 1 (PHP):</label>
                    <span id="total_landed_cost_1">0.00</span>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
