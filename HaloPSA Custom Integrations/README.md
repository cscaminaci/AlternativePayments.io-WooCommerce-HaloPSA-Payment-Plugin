# HaloPSA Custom Integrations for MSP Automator

This directory contains HaloPSA custom integration JSON files for importing extended API methods into your HaloPSA instance. These integrations enable powerful automation workflows for e-commerce payment processing and enhanced HaloPSA API access within runbooks.

## Contents

- **CustomIntegration-HaloAPIForAutomation.json** - Extended HaloPSA API methods for use within automation runbooks
- **CustomIntegration-WooCommercePaymentAPI.json** - Integration with WooCommerce External Payment Gateway API

## Prerequisites

- HaloPSA instance (cloud or on-premise)
- Administrative access to HaloPSA
- For WooCommerce integration: WordPress/WooCommerce site with External Payment Gateway plugin installed

## Overview

### 1. Halo API for Automation

This integration provides additional HaloPSA API methods that can be called from within HaloPSA runbooks and workflows. Unlike standard HaloPSA API access, this custom integration allows you to query and manipulate HaloPSA data directly from automation steps, enabling complex multi-step workflows.

**Use Cases:**
- Query client information by name within a workflow
- Retrieve site details for a specific client
- Look up invoice payment URLs from AlternativePayments.io
- Chain multiple API calls together in automation sequences
- Build conditional logic based on HaloPSA data

**Sample of Included Methods:**
- **GET - Client by ID** - Search for clients and retrieve client ID and name
- **GET - Site by Client ID** - Retrieve site information for a specific client
- **GET - Search Client by Name** - Search clients by name and return client ID
- **GET - Invoice Payment URL** - Retrieve AlternativePayments.io payment URL from invoice

### 2. WooCommerce Payment API

This integration connects HaloPSA to a WordPress/WooCommerce site running the AlternativePayments.io External Payment Gateway plugin. It enables automated payment URL injection into the WooCommerce checkout flow after order creation.

**Use Cases:**
- Automatically create invoices in HaloPSA when WooCommerce orders are placed
- Generate AlternativePayments.io payment URLs in HaloPSA
- Inject payment URLs back into WooCommerce orders
- Complete end-to-end e-commerce to PSA automation

**Included Methods:**
- **Set Payment URL** - POST payment URL to WooCommerce order

## Installation

### Importing Custom Integrations into HaloPSA

1. **Navigate to Integrations**
   - Log in to your HaloPSA instance
   - Go to **Configuration > Integrations > Custom Integrations > Custom Integrations again**
   - Create a new **Custom Integration**
   - Save

2. **Import JSON File**
   - Click **Import from JSON** 
   - Paste the contents of the JSON file and click **Import**

3. **Repeat for Each Integration**
   - Import `CustomIntegration-HaloAPIForAutomation.json`
   - Import `CustomIntegration-WooCommercePaymentAPI.json`

### Configuration

#### Halo API for Automation

After importing, you'll need to configure authentication:

1. **Set Your Instance URL**
   - Edit the integration
   - Update `tokenurl` to: `https://YOURINSTANCE.halopsa.com/auth/token`
   - Update `resourcebaseurl` to: `https://YOURINSTANCE.halopsa.com/api`
   - Replace `YOURINSTANCE` with your actual HaloPSA subdomain

2. **Configure OAuth Credentials**
   - This integration uses OAuth 2.0 (Client Credentials)
   - In HaloPSA, create API application credentials:
     - Go to **Configuration > Integrations > HaloPSA API**
     - Create new application or use existing
     - Copy **Client ID** and **Client Secret**
   - Enter these credentials in the custom integration settings
   - Set scope to `all` (or specific scopes as needed)

3. **Test the Connection**
   - Use the built-in test feature in HaloPSA
   - Try the "GET - Search Client by Name" method
   - Enter a known client name to verify connectivity

#### WooCommerce Payment API

After importing, configure the integration:

1. **Set Your WordPress URL**
   - Edit the integration
   - Update `resourcebaseurl` to: `https://www.yourwordpressurl.com/wp-json/external-payment/v1/`
   - Replace with your actual WordPress site URL

2. **Configure API Key Authentication**
   - This integration uses API Key authentication via header
   - The API key is configured in your WordPress admin panel:
     - Navigate to **WooCommerce > External Payment API**
     - Copy the API key shown (or set a new one)
   - In HaloPSA custom integration settings:
     - Set authentication type to **API Key**
     - Header name: `X-API-Key`
     - Header value: Your API key from WordPress

3. **Test the Endpoint**
   - Create a test WooCommerce order
   - Note the Order ID
   - Use HaloPSA's integration test tool to POST a test payment URL
   - Verify the URL is stored in WooCommerce

## Usage Examples

### Example 1: E-Commerce to PSA Payment Flow

**Scenario:** Customer places order on WooCommerce → Create invoice in HaloPSA → Generate payment URL → Send URL back to WooCommerce

**Runbook Steps:**

1. **Trigger**: WooCommerce webhook (order created)
2. **Search for Client**: Use "GET - Search Client by Name" to find/verify client in HaloPSA
3. **Create Invoice**: Use standard HaloPSA API to create invoice for the order
4. **Get Payment URL**: Use "GET - Invoice Payment URL" to retrieve AlternativePayments.io link
5. **Send to WooCommerce**: Use "Set Payment URL" to inject the payment URL into WooCommerce
6. **Customer Redirect**: WooCommerce automatically redirects customer to payment page

### Example 2: Client Lookup in Automation

**Scenario:** Automated ticket creation needs to determine which HaloPSA client matches incoming data

**Runbook Steps:**

1. **Trigger**: External webhook with company name
2. **Search Client**: Use "GET - Search Client by Name" method
3. **Store Client ID**: Save output variable `clientid` for use in subsequent steps
4. **Create Ticket**: Use client ID to create ticket under correct client

### Example 3: Multi-Site Client Management

**Scenario:** Route tickets to correct site based on client configuration

**Runbook Steps:**

1. **Get Client ID**: Use "GET - Client by ID" method
2. **Retrieve Sites**: Use "GET - Site by Client ID" with the client ID
3. **Conditional Logic**: Check site attributes to determine routing
4. **Assign Ticket**: Route to appropriate team/technician based on site

## API Method Details

### Halo API for Automation - Methods

#### GET - Client by ID
**Endpoint:** `/api/client?search={name}`
**Input Variables:**
- `AlertCompanyName` or search parameter
**Output Variables:**
- `ClientIDByName` - The client's ID
- `ClientNamebyID` - The client's name

#### GET - Site by Client ID
**Endpoint:** `/api/client/{ClientIDByName}`
**Input Variables:**
- `ClientIDByName` - From previous step
**Output Variables:**
- Site details from response

#### GET - Search Client by Name
**Endpoint:** `/api/client?search={client_name}`
**Input Variables:**
- `client_name` - Name to search for
**Output Variables:**
- `clientid` - The client's ID (integer)
- `clientname` - The client's name (string)

#### GET - Invoice Payment URL
**Endpoint:** `/api/invoice/{invoice_id}`
**Output Variables:**
- `APLinkRetry` - AlternativePayments.io payment URL from invoice

### WooCommerce Payment API - Methods

#### Set Payment URL
**Endpoint:** `/wp-json/external-payment/v1/set-payment-url`
**Method:** POST
**Authentication:** API Key in `X-API-Key` header
**Request Body:**
```json
{
  "order_id": "<<request^id!>>",
  "payment_url": "<<payment_url!>>"
}
```
**Input Variables:**
- `request^id` - WooCommerce order ID
- `payment_url` - AlternativePayments.io payment URL

**Response:**
```json
{
  "success": true,
  "message": "Payment URL set successfully",
  "order_id": 123,
  "stored_url": "https://..."
}
```

## Variable Mapping in HaloPSA

When using these integrations in runbooks, you'll reference variables using HaloPSA's variable syntax:

**Input Variables** (sending data to API):
- `<<variable_name>>` - Standard variable reference
- `<<request^field>>` - Field from incoming webhook/trigger
- `<<step_name^output_var>>` - Output from previous step

**Output Variables** (receiving data from API):
- Defined in integration method configuration
- Referenced as `<<integration_name^method_name^output_variable>>`
- Example: `<<HaloAPIForAutomation^GetClient^clientid>>`

## Troubleshooting

### Integration Not Appearing in Runbook

**Problem:** Custom integration methods don't show in runbook builder

**Solutions:**
- Verify integration is enabled (toggle switch in integrations list)
- Check that authentication is configured correctly
- Refresh your browser cache
- Re-import the JSON file if corrupted

### Authentication Failures

**Problem:** API calls return 401 or 403 errors

**Solutions:**
- **Halo API**: Verify Client ID and Client Secret are correct
- **WooCommerce**: Ensure API key matches between HaloPSA and WordPress
- Check that token URL is correct for your HaloPSA instance
- Verify API application has proper permissions in HaloPSA

### Output Variables Not Populating

**Problem:** Variables are empty or undefined in subsequent steps

**Solutions:**
- Check that the API response contains the expected data structure
- Use HaloPSA's integration test tool to inspect actual responses
- Verify JSON path in output variable configuration (e.g., `response^clients[0]^id`)
- Ensure API call succeeded before trying to reference outputs

### WooCommerce URL Not Being Set

**Problem:** Payment URL not appearing in WooCommerce order

**Solutions:**
- Verify WordPress External Payment Gateway plugin is active
- Check that API key matches exactly (case-sensitive)
- Ensure order ID is valid and order exists
- Review WordPress debug logs: `/wp-content/debug.log`
- Test endpoint manually with cURL from HaloPSA server

### Rate Limiting Issues

**Problem:** API calls fail with 429 Too Many Requests

**Solutions:**
- HaloPSA has API rate limits - add delays between calls
- Use batch endpoints where available
- Consider caching frequently-accessed data
- Review and optimize runbook logic to minimize API calls

## Best Practices

### Security

- **Never hardcode credentials** - Use HaloPSA's secure credential storage
- **Use HTTPS** - Ensure all API endpoints use SSL/TLS
- **Rotate API keys** - Periodically update API keys and tokens
- **Limit permissions** - Grant minimum necessary permissions to API applications
- **Monitor logs** - Review integration logs regularly for suspicious activity

### Performance

- **Cache results** - Store frequently-accessed data in workflow variables
- **Batch operations** - Combine multiple API calls when possible
- **Add error handling** - Use conditional steps to handle API failures gracefully
- **Set timeouts** - Configure appropriate timeout values for API calls
- **Test thoroughly** - Validate workflows in development before production

### Maintenance

- **Document workflows** - Add notes explaining complex automation logic
- **Version control** - Export and backup custom integrations regularly
- **Monitor execution** - Use HaloPSA's workflow history to track issues
- **Update endpoints** - Keep URLs current if services migrate
- **Test after updates** - Verify integrations still work after HaloPSA upgrades

## Advanced Usage

### Chaining Multiple API Calls

HaloPSA custom integrations support sequential API calls where outputs from one call feed into the next:

```
Step 1: GET - Search Client by Name (input: company_name)
  ↓ Output: clientid
Step 2: GET - Site by Client ID (input: <<Step1^clientid>>)
  ↓ Output: site_details
Step 3: Create Ticket (input: <<Step2^site_details^primary_contact>>)
```

### Conditional Logic with API Results

Use HaloPSA's conditional steps to branch workflow based on API responses:

```
IF <<HaloAPI^GetClient^clientid>> EXISTS:
  - Use existing client
ELSE:
  - Create new client
  - Continue with new client ID
```

### Error Handling Patterns

Implement robust error handling in your workflows:

1. **Check for Success**: Verify API response status
2. **Fallback Logic**: Define alternative actions if API fails
3. **Notifications**: Send alerts to admins on critical failures
4. **Retry Logic**: Automatically retry failed API calls with delays
5. **Logging**: Write detailed logs for troubleshooting

## Support & Resources

### Getting Help

- **HaloPSA Documentation**: [docs.halopsa.com](https://docs.halopsa.com)
- **MSP Automator**: [mspautomator.com](https://mspautomator.com)
- **HaloPSA Community**: [community.halopsa.com](https://community.halopsa.com)

### Consulting Services

Need help implementing these integrations or building custom automation workflows?

**MSP Automator** specializes in:
- HaloPSA automation and integration consulting
- Custom runbook development
- E-commerce to PSA automation
- Payment processing workflows
- API integration architecture

**Contact:** Christopher Scaminaci  
**Website:** [MSPAutomator.com](https://mspautomator.com)  
**Specialization:** 450+ HaloPSA implementations

## Contributing

Have improvements or additional methods to share? Contributions are welcome!

**To contribute:**
1. Export your enhanced integration from HaloPSA
2. Remove sensitive data (URLs, credentials, client names)
3. Test import on a clean HaloPSA instance
4. Submit via GitHub or contact MSP Automator

## Version History

### Version 1.2 (Current)
- Added WooCommerce Payment API integration
- Enhanced error handling in API methods
- Added additional client search methods
- Updated authentication configurations

### Version 1.0
- Initial release of Halo API for Automation
- Core client and site lookup methods
- OAuth 2.0 authentication support

## License

Copyright 2025 Christopher Scaminaci / MSP Automator

These integration files are provided for use with HaloPSA and compatible systems. Free to use and modify for your organization's needs.

## Disclaimer

These custom integrations are provided as-is. Always test thoroughly in a development environment before deploying to production. API endpoints and authentication methods may change with HaloPSA updates.

---

**Built by MSP Automator** - Empowering MSPs with intelligent automation solutions.

For training, consulting, and advanced HaloPSA automation services, visit [MSPAutomator.com](https://mspautomator.com)