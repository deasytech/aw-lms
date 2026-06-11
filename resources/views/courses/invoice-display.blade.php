<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration Invoice</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f8f9fa;
            color: #333;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .invoice-header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .invoice-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .invoice-number {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .invoice-status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .invoice-body {
            padding: 40px;
        }

        .company-info {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background: linear-gradient(135deg, #ecf0f1 0%, #bdc3c7 100%);
            border-radius: 10px;
        }

        .company-info h2 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .company-info p {
            color: #7f8c8d;
            font-size: 1rem;
            margin: 0;
        }

        .invoice-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .invoice-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }

        .invoice-info h3 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .invoice-info p {
            margin: 8px 0;
            font-size: 0.95rem;
        }

        .invoice-info strong {
            color: #2c3e50;
            font-weight: 600;
        }

        .customer-info {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #ecf0f1;
        }

        .customer-info h3 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .customer-info p {
            margin: 8px 0;
            font-size: 0.95rem;
        }

        .customer-info strong {
            color: #2c3e50;
            font-weight: 600;
        }

        .course-details {
            background: #e8f4f8;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 5px solid #3498db;
        }

        .course-details h3 {
            color: #2c3e50;
            font-size: 1.3rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .course-details p {
            margin: 10px 0;
            font-size: 1rem;
            line-height: 1.6;
        }

        .course-details strong {
            color: #2c3e50;
            font-weight: 600;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .items-table thead {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
        }

        .items-table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .items-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 0.95rem;
        }

        .items-table tbody tr:hover {
            background: #f8f9fa;
        }

        .totals-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            border: 2px solid #ecf0f1;
        }

        .totals-table {
            width: 100%;
            max-width: 400px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 10px 15px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 0.95rem;
        }

        .totals-table .total-row {
            font-weight: 700;
            font-size: 1.2rem;
            color: #2c3e50;
            border-top: 2px solid #3498db;
            border-bottom: none;
        }

        .bank-details {
            background: linear-gradient(135deg, #e8f4f8 0%, #d1ecf1 100%);
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            border: 2px solid #3498db;
        }

        .bank-details h4 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .bank-details p {
            margin: 8px 0;
            font-size: 0.95rem;
        }

        .bank-details strong {
            color: #2c3e50;
            font-weight: 600;
        }

        .footer {
            text-align: center;
            padding: 30px;
            background: #2c3e50;
            color: white;
            margin-top: 40px;
            border-radius: 0 0 12px 12px;
        }

        .footer p {
            margin: 5px 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .payment-instructions {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }

        .payment-instructions h4 {
            color: #856404;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .payment-instructions p {
            color: #856404;
            margin: 5px 0;
            font-size: 0.95rem;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-draft {
            background: #6c757d;
            color: white;
        }

        .status-sent {
            background: #17a2b8;
            color: white;
        }

        .status-paid {
            background: #28a745;
            color: white;
        }

        @media (max-width: 768px) {
            .invoice-details {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .invoice-header {
                padding: 20px;
            }

            .invoice-header h1 {
                font-size: 2rem;
            }

            .invoice-body {
                padding: 20px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <!-- Invoice content will be dynamically inserted here -->
        {!! $invoiceHtml !!}
    </div>

    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Add click handlers for buttons
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    if (this.href === '#') {
                        e.preventDefault();
                    }
                });
            });

            // Add smooth scrolling for better UX
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body>

</html>
