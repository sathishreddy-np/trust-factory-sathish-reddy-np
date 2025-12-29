<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daily Sales Report</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #2c3e50;">Daily Sales Report</h1>
        
        <p><strong>Date:</strong> {{ $salesData['date'] }}</p>
        
        <div style="background: #f4f4f4; padding: 15px; margin: 20px 0; border-radius: 5px;">
            <h2 style="margin-top: 0;">Sales Summary</h2>
            
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Total Items Sold:</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ number_format($salesData['total_items']) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Total Revenue:</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">${{ number_format($salesData['total_revenue'], 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Unique Products:</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $salesData['unique_products'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Unique Customers:</strong></td>
                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $salesData['unique_customers'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>Average Order Value:</strong></td>
                    <td style="padding: 8px;">${{ number_format($salesData['average_order_value'], 2) }}</td>
                </tr>
            </table>
        </div>
        
        <p style="color: #666; font-size: 14px;">
            This is an automated daily sales report. For more details, please check your admin dashboard.
        </p>
    </div>
</body>
</html>

