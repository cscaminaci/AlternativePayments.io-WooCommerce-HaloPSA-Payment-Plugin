\# AlternativePayments.io External Payment Gateway for WooCommerce



A WooCommerce payment gateway plugin that integrates with AlternativePayments.io, designed to work with external automation systems (like HaloPSA) to dynamically set payment URLs via webhook after order creation.



\## Features



\- \*\*Custom Payment Gateway\*\*: Adds AlternativePayments.io as a payment option in WooCommerce checkout

\- \*\*Dynamic Payment URLs\*\*: Accepts payment URLs from external systems via REST API

\- \*\*Webhook Integration\*\*: Designed to work with CRM/PSA automation workflows (HaloPSA, ConnectWise, etc.)

\- \*\*Professional UI\*\*: Beautiful payment processing page with real-time status updates

\- \*\*Payment Callbacks\*\*: Receives payment completion status from external processors

\- \*\*Admin Tools\*\*: Built-in debugging and testing tools for troubleshooting

\- \*\*Secure API\*\*: API key authentication for webhook endpoints



\## Requirements



\- WordPress 5.0 or higher

\- WooCommerce 3.0 or higher

\- PHP 7.2 or higher

\- SSL certificate (recommended for production)



\## Installation



\### Method 1: Manual Installation via WordPress Admin



1\. Download the plugin files or clone this repository

2\. Create a ZIP file of the plugin directory (if not already zipped)

3\. Log in to your WordPress admin dashboard

4\. Navigate to \*\*Plugins > Add New\*\*

5\. Click \*\*Upload Plugin\*\* at the top

6\. Choose the ZIP file and click \*\*Install Now\*\*

7\. After installation, click \*\*Activate Plugin\*\*

8\. You should see a success message confirming activation



\### Method 2: FTP/SFTP Installation



1\. Download or clone this repository

2\. Connect to your WordPress site via FTP/SFTP

3\. Navigate to `/wp-content/plugins/`

4\. Upload the plugin folder to the plugins directory

5\. Log in to WordPress admin dashboard

6\. Go to \*\*Plugins > Installed Plugins\*\*

7\. Find "AlternativePayments.io External Payment Gateway" and click \*\*Activate\*\*



\### Method 3: WP-CLI Installation



```bash

\# Navigate to your WordPress root directory

cd /path/to/wordpress



\# Copy plugin files to plugins directory

cp -r /path/to/plugin-folder wp-content/plugins/external-payment-gateway



\# Activate the plugin

wp plugin activate external-payment-gateway

```



\### Important: Logo File



Make sure to include the `aplogo.png` file in the same directory as the plugin file. This logo will appear as the payment method icon during checkout.



\## Configuration



\### Step 1: Enable the Payment Gateway



1\. Navigate to \*\*WooCommerce > Settings > Payments\*\*

2\. Find \*\*AlternativePayments.io\*\* in the list of payment methods

3\. Click \*\*Manage\*\* or toggle the switch to enable it

4\. Configure the following settings:

&nbsp;  - \*\*Title\*\*: The payment method name shown to customers (default: "AlternativePayments.io")

&nbsp;  - \*\*Description\*\*: Message shown during checkout (default: "You will be redirected to complete your payment securely.")

5\. Click \*\*Save changes\*\*



\### Step 2: Configure API Settings



1\. Navigate to \*\*WooCommerce > External Payment API\*\*

2\. Set your \*\*API Key\*\* - this is used to authenticate requests from your automation system

3\. Copy this API key to your external automation workflow (HaloPSA, Zapier, Make, etc.)

4\. Note the API endpoints displayed on this page - you'll need these for webhook configuration



\### Step 3: Flush Rewrite Rules (First Time Only)



After activating the plugin for the first time:



1\. Navigate to \*\*Settings > Permalinks\*\*

2\. Click \*\*Save Changes\*\* (you don't need to change anything)

3\. This flushes WordPress rewrite rules and ensures the payment processing page works correctly



\## API Documentation



The plugin exposes two REST API endpoints for integration with external systems.



\### Endpoint 1: Set Payment URL



\*\*URL\*\*: `https://yoursite.com/wp-json/external-payment/v1/set-payment-url`



\*\*Method\*\*: POST



\*\*Authentication\*\*: API Key in header



\*\*Headers\*\*:

```

Content-Type: application/json

X-API-Key: your-configured-api-key

```



\*\*Request Body\*\*:

```json

{

&nbsp; "order\_id": 123,

&nbsp; "payment\_url": "https://alternativepayments.io/pay/abc123"

}

```



\*\*Success Response\*\*:

```json

{

&nbsp; "success": true,

&nbsp; "message": "Payment URL set successfully",

&nbsp; "order\_id": 123,

&nbsp; "stored\_url": "https://alternativepayments.io/pay/abc123"

}

```



\*\*Example cURL\*\*:

```bash

curl -X POST https://yoursite.com/wp-json/external-payment/v1/set-payment-url \\

&nbsp; -H "Content-Type: application/json" \\

&nbsp; -H "X-API-Key: your-secret-api-key" \\

&nbsp; -d '{"order\_id": 123, "payment\_url": "https://alternativepayments.io/pay/abc123"}'

```



\### Endpoint 2: Payment Callback



\*\*URL\*\*: `https://yoursite.com/wp-json/external-payment/v1/payment-callback`



\*\*Method\*\*: POST



\*\*Authentication\*\*: API Key in header



\*\*Headers\*\*:

```

Content-Type: application/json

X-API-Key: your-configured-api-key

```



\*\*Request Body\*\*:

```json

{

&nbsp; "order\_id": 123,

&nbsp; "status": "success",

&nbsp; "transaction\_id": "txn\_abc123",

&nbsp; "error\_message": ""

}

```



\*\*Status Values\*\*:

\- `success` or `completed`: Marks order as paid

\- `failed`: Marks order as failed

\- `pending`: Marks order as on-hold (awaiting confirmation)



\*\*Success Response\*\*:

```json

{

&nbsp; "success": true,

&nbsp; "message": "Payment status updated",

&nbsp; "order\_id": 123,

&nbsp; "status": "success"

}

```



\## How It Works



\### Typical Workflow



1\. \*\*Customer Checkout\*\*: Customer completes WooCommerce checkout and selects AlternativePayments.io as payment method

2\. \*\*Order Created\*\*: WooCommerce creates order with "Pending Payment" status

3\. \*\*Webhook Trigger\*\*: Order creation triggers your automation workflow (e.g., HaloPSA webhook)

4\. \*\*CRM Processing\*\*: External system (HaloPSA, etc.) creates invoice/ticket and generates payment URL from AlternativePayments.io

5\. \*\*URL Set\*\*: External system calls the "Set Payment URL" API endpoint with the order ID and payment URL

6\. \*\*Customer Redirect\*\*: Customer is automatically redirected to the AlternativePayments.io payment page

7\. \*\*Payment Processing\*\*: Customer completes payment on AlternativePayments.io

8\. \*\*Status Update\*\*: AlternativePayments.io or your automation system calls the "Payment Callback" endpoint

9\. \*\*Order Complete\*\*: WooCommerce order status is updated to "Processing" or "Completed"



\### Payment Processing Page



The plugin creates a custom payment processing page at `/external-payment-processing/` that:

\- Displays a professional loading interface

\- Polls for the payment URL (checks every 2 seconds)

\- Shows estimated wait time (default: 15-30 seconds)

\- Automatically redirects to AlternativePayments.io when URL is available

\- Handles timeout scenarios gracefully



\## Testing Tools



The admin settings page includes built-in testing tools:



\### Test Database Access

\- Check if a payment URL exists for a specific order

\- View the stored URL directly from the database

\- Useful for debugging webhook integration issues



\### Manual URL Setting

\- Manually set a payment URL for an order

\- Bypass automation for testing purposes

\- Helpful for development and troubleshooting



\### cURL Examples

\- Pre-formatted cURL commands with your API key

\- Copy/paste ready for testing endpoints

\- Quick way to verify API connectivity



\## Troubleshooting



\### Payment URL Not Loading



\*\*Problem\*\*: Customer sees "waiting for payment URL" indefinitely



\*\*Solutions\*\*:

1\. Verify your automation webhook is firing correctly

2\. Check that the API key in your automation matches the one in WordPress

3\. Use the "Test Database Access" tool to verify if URL was stored

4\. Check WordPress error logs: `/wp-content/debug.log`

5\. Verify your external system received the webhook and processed it



\### 404 Error on Payment Processing Page



\*\*Problem\*\*: `/external-payment-processing/` shows 404 Not Found



\*\*Solutions\*\*:

1\. Go to \*\*Settings > Permalinks\*\* and click \*\*Save Changes\*\*

2\. Deactivate and reactivate the plugin

3\. Check that your permalink structure is not set to "Plain"



\### API Authentication Failing



\*\*Problem\*\*: Webhook returns 401 Unauthorized or 403 Forbidden



\*\*Solutions\*\*:

1\. Verify API key matches exactly (case-sensitive)

2\. Check that header is named `X-API-Key` (capital letters)

3\. Ensure Content-Type is set to `application/json`

4\. Test with cURL using the example from the admin page



\### Order Status Not Updating



\*\*Problem\*\*: Payment completes but order remains "Pending Payment"



\*\*Solutions\*\*:

1\. Verify payment callback endpoint is being called

2\. Check callback payload includes required fields: `order\_id`, `status`

3\. Ensure status value is valid: `success`, `completed`, `failed`, or `pending`

4\. Check WooCommerce order notes for error messages

5\. Review WordPress debug log for API errors



\## Integration Examples



\### HaloPSA Webhook Configuration



1\. In HaloPSA, create a new webhook for "Order Created" event

2\. Set URL to: `https://yoursite.com/wp-json/external-payment/v1/set-payment-url`

3\. Add header: `X-API-Key: your-api-key`

4\. Configure payload mapping:

&nbsp;  ```

&nbsp;  order\_id: \[WooCommerce Order ID]

&nbsp;  payment\_url: \[AlternativePayments.io Payment URL]

&nbsp;  ```



\### Make.com (Integromat) Scenario



1\. \*\*Webhook Trigger\*\*: Listen for WooCommerce order creation

2\. \*\*HaloPSA Module\*\*: Create ticket/invoice in HaloPSA

3\. \*\*AlternativePayments.io Module\*\*: Generate payment URL

4\. \*\*HTTP Module\*\*: POST to Set Payment URL endpoint

&nbsp;  - URL: Your WordPress endpoint

&nbsp;  - Headers: `X-API-Key`, `Content-Type`

&nbsp;  - Body: JSON with order\_id and payment\_url



\### Zapier Integration



1\. \*\*Trigger\*\*: New WooCommerce Order

2\. \*\*Action\*\*: Create invoice in your PSA

3\. \*\*Action\*\*: Generate AlternativePayments.io payment link

4\. \*\*Action\*\*: Webhooks by Zapier - POST request to Set Payment URL endpoint



\## Customization



\### Modify Processing Page Appearance



The payment processing page UI can be customized by editing the inline styles and HTML in the `handle\_payment\_processing\_page()` function (lines 130-470 in the plugin file).



\### Change Polling Interval



Modify line 450 to adjust how frequently the page checks for payment URL:

```javascript

setTimeout(checkPaymentUrl, 2000); // Change 2000 to desired milliseconds

```



\### Customize Timeout Duration



Adjust the timeout message on line 289:

```php

<p>Your payment is being processed. This typically takes 15-30 seconds.</p>

```



\## Security Considerations



\- \*\*API Key\*\*: Use a strong, random API key (minimum 32 characters recommended)

\- \*\*SSL Required\*\*: Always use HTTPS in production to protect API communications

\- \*\*Webhook IP Filtering\*\*: Consider restricting API access to known IP addresses in your web server configuration

\- \*\*Regular Updates\*\*: Keep WordPress, WooCommerce, and this plugin updated

\- \*\*Error Logging\*\*: Monitor WordPress error logs for suspicious API activity



\## Support \& Contributing



\### Getting Help



\- Check the Troubleshooting section above

\- Review WordPress and WooCommerce logs

\- Test API endpoints using the built-in tools



\### Contributing



Contributions are welcome! Please feel free to submit pull requests or open issues for bugs and feature requests.



\## Credits



\*\*Author\*\*: Christopher Scaminaci (Ceej the MSP Automator)  

\*\*Website\*\*: \[MSPAutomator.com](https://mspautomator.com)  

\*\*Year\*\*: 2025



\## License



Copyright 2025 Christopher Scaminaci



This plugin is provided as-is for integration with AlternativePayments.io payment processing.



\## Changelog



\### Version 1.2

\- Enhanced payment processing UI with professional design

\- Added real-time status updates and progress indicators

\- Improved error handling and user feedback

\- Added admin debugging tools

\- Optimized database query performance

\- Enhanced webhook security



\### Version 1.0

\- Initial release

\- Basic payment gateway functionality

\- REST API endpoints for external integration

\- Admin configuration interface



