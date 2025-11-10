# AlternativePayments/WooCommerce Bridge - HaloPSA Runbook

A complete automation runbook for HaloPSA that bridges WooCommerce e-commerce orders with HaloPSA ticketing and invoicing, integrated with AlternativePayments.io payment processing.

## Overview

This runbook automatically processes WooCommerce orders by:
1. Creating or matching clients in HaloPSA
2. Creating appropriate tickets based on product type
3. Generating invoices in HaloPSA
4. Retrieving AlternativePayments.io payment URLs
5. Posting payment URLs back to WooCommerce
6. Sending automated welcome emails to new clients

**No coding required** - Simply import the JSON and configure the webhook URL in WooCommerce.

## What This Runbook Does

### Automated Workflow Steps

```
WooCommerce Order Created
         ↓
Search for Client in HaloPSA (by company name)
         ↓
Create New Client (if not found)
         ↓
Get Primary Contact/User
         ↓
Check Product ID (Guided Implementation or Pro Services)
         ↓
Create Appropriate Ticket(s)
         ↓
Create Invoice in HaloPSA
         ↓
Wait for AlternativePayments.io URL Generation
         ↓
Retrieve Payment URL from Invoice
         ↓
Post Payment URL to WooCommerce Order
         ↓
Send Welcome Email to Client
         ↓
Complete - Customer Redirected to Payment
```

### Supported Product Types

The runbook includes conditional logic for different product types:

- **Guided Implementation** - Creates implementation project tickets
- **Pro Services** - Creates professional services tickets
- Easily extendable for additional product types

## Prerequisites

Before importing this runbook, ensure you have:

1. **HaloPSA Instance** - Cloud or on-premise with API access
2. **Custom Integrations Imported**:
   - ✅ CustomIntegration-HaloAPIForAutomation.json
   - ✅ CustomIntegration-WooCommercePaymentAPI.json
3. **WordPress/WooCommerce Site** with:
   - ✅ External Payment Gateway plugin installed and activated
   - ✅ AlternativePayments.io payment gateway configured
4. **AlternativePayments.io Account** - Active and integrated with HaloPSA invoicing

## Installation

### Step 1: Create New Integration Runbook in HaloPSA

1. **Navigate to Runbooks**
   - Log in to your HaloPSA instance
   - Go to **Configuration > Integrations > Integration Runbooks**
   - Click **New** to create a new runbook

2. **Configure Basic Settings**
   - **Name**: `AlternativePayments/WooCommerce Bridge` (or your preferred name)
   - **Type**: Integration Runbook
   - **Content Type**: `application/json`
   - **Active**: Check to enable (can leave unchecked during testing)
   - Click **Save**

3. **Note the Webhook URL**
   - After saving, HaloPSA will display a unique webhook URL
   - Example: `https://yourinstance.halopsa.com/webhook/integrations/{guid}`
   - **Copy this URL** - you'll need it for WooCommerce configuration

### Step 2: Import Runbook Definition

1. **Open the Runbook Editor**
   - In the runbook you just created, click **Edit**
   - Look for the **Import** or **Advanced** section
   - Find the **Import from JSON** option

2. **Import the JSON File**
   - Open `AlternativePayments-WooCommerce-HaloPSA-Runbook.json` in a text editor
   - Copy the entire contents
   - Paste into HaloPSA's import field
   - Click **Import** or **Apply**

3. **Save the Runbook**
   - Review the imported steps in the visual workflow editor
   - Click **Save**
   - Verify all steps are present and connected

### Step 3: Configure WooCommerce Webhook

1. **Navigate to WooCommerce Settings**
   - Log in to your WordPress admin dashboard
   - Go to **WooCommerce > Settings > Advanced > Webhooks**
   - Click **Add Webhook**

2. **Configure Webhook Settings**
   - **Name**: `HaloPSA Order Created`
   - **Status**: Active
   - **Topic**: Order created
   - **Delivery URL**: Paste the HaloPSA webhook URL from Step 1.3
   - **Secret**: (optional but recommended - generate a random string)
   - **API Version**: WC API Version (latest, typically v3)

3. **Save Webhook**
   - Click **Save Webhook**
   - WooCommerce will test the connection
   - Verify successful connection (green checkmark)

### Step 4: Test the Integration

1. **Create Test Order**
   - Go to your WooCommerce store (front-end)
   - Add a product to cart
   - Complete checkout with test data
   - Use a test company name you can search for in HaloPSA

2. **Verify in HaloPSA**
   - Check **Integration Runbooks > Execution History**
   - Look for successful execution of your runbook
   - Verify:
     - Client created or matched
     - Ticket(s) created
     - Invoice created
     - Payment URL posted back to WooCommerce

3. **Verify in WooCommerce**
   - Go to **WooCommerce > Orders**
   - Open the test order
   - Check if customer was redirected to payment processing page
   - Verify payment URL was injected

## Configuration & Customization

### Modifying Product Logic

The runbook includes conditional steps based on product IDs. To customize for your products:

1. **Locate Product Check Steps**
   - In the runbook editor, find "Check Product ID" step
   - This step contains conditional logic

2. **Update Product IDs**
   - Edit the condition to match your WooCommerce product IDs
   - Example: `<<request^line_items[0]^product_id>> = 123`

3. **Customize Ticket Creation**
   - Modify "Guided Implementation" or "Pro Services" steps
   - Update ticket templates, priorities, agents, etc.
   - Add additional conditional branches for more products

### Email Customization

The "Send Welcome Email" step can be customized:

1. **Edit Email Template**
   - Locate the email step in the workflow
   - Modify subject line and body content
   - Use HaloPSA variables for personalization:
     - `<<client_name>>` - Client company name
     - `<<user_name>>` - Contact person name
     - `<<invoice_id>>` - HaloPSA invoice ID
     - `<<ticket_id>>` - HaloPSA ticket ID

2. **Change Recipients**
   - Modify TO/CC/BCC fields
   - Add multiple recipients if needed

### Timing Adjustments

The runbook includes wait steps for payment URL generation:

1. **Locate Wait Steps**
   - Find "Wait 60 Sec" step in the workflow
   - This allows time for AlternativePayments.io URL generation

2. **Adjust Wait Time**
   - Increase/decrease wait duration based on your needs
   - Typical range: 30-90 seconds

3. **Add Retry Logic**
   - The runbook includes "Check Again" logic
   - Modify retry count or intervals as needed

## Workflow Details

### Step-by-Step Breakdown

#### 1. Search Client Name
- **Type**: API Call (Halo API for Automation)
- **Method**: GET - Search Client by Name
- **Input**: `<<request^billing^company>>` from WooCommerce webhook
- **Output**: `clientid`, `clientname`
- **Purpose**: Find existing client to avoid duplicates

#### 2. Check for Client Name Match
- **Type**: Conditional
- **Condition**: If `clientid` is empty/null
- **True Path**: Create new client
- **False Path**: Use existing client ID

#### 3. Create Client
- **Type**: API Call (HaloPSA API)
- **Method**: POST /client
- **Inputs**: Company name, billing address from WooCommerce
- **Output**: New `client_id`
- **Purpose**: Create client record in HaloPSA

#### 4. Get Main User
- **Type**: API Call (HaloPSA API)
- **Method**: GET /users (filtered by client)
- **Purpose**: Get primary contact for tickets/invoices
- **Fallback**: Creates user if none exists

#### 5. Check Product ID
- **Type**: Conditional (multiple branches)
- **Checks**: WooCommerce product ID from order
- **Routes to**: Different ticket creation workflows

#### 6a. Guided Implementation (if applicable)
- **Type**: API Call (HaloPSA API)
- **Method**: POST /tickets
- **Creates**: Implementation project ticket with specific template
- **Includes**: Order details, customer notes, product info

#### 6b. Pro Services (if applicable)
- **Type**: API Call (HaloPSA API)
- **Method**: POST /tickets
- **Creates**: Professional services ticket
- **Includes**: Scope of work, customer requirements

#### 7. Create Invoice
- **Type**: API Call (HaloPSA API)
- **Method**: POST /invoice
- **Includes**: 
  - Line items from WooCommerce order
  - Pricing from WooCommerce
  - Client and user references
  - AlternativePayments.io integration enabled
- **Output**: `invoice_id`

#### 8. Wait for Payment URL
- **Type**: Delay Step
- **Duration**: 60 seconds (configurable)
- **Purpose**: Allow HaloPSA/AlternativePayments.io to generate payment URL
- **Note**: AlternativePayments.io webhook generates URL asynchronously

#### 9. Get Invoice
- **Type**: API Call (Halo API for Automation)
- **Method**: GET - Invoice Payment URL
- **Input**: `invoice_id` from step 7
- **Output**: `APLinkRetry` (AlternativePayments.io URL)

#### 10. Check if AP URL Exists
- **Type**: Conditional
- **Condition**: If `APLinkRetry` is populated
- **True Path**: Post URL to WooCommerce
- **False Path**: Wait and retry

#### 11. Check Again (Retry Logic)
- **Type**: Delay + Retry
- **Action**: If URL not ready, wait additional time and retry
- **Max Retries**: Configurable (default: 2-3 attempts)

#### 12. Update Payment URL
- **Type**: API Call (WooCommerce Payment API)
- **Method**: POST - Set Payment URL
- **Inputs**: 
  - `order_id` from webhook
  - `payment_url` from AlternativePayments.io
- **Purpose**: Inject payment URL into WooCommerce order
- **Result**: Customer auto-redirected to payment page

#### 13. Post Ticket
- **Type**: API Call (HaloPSA API)
- **Method**: POST /actions (add note to ticket)
- **Purpose**: Log order details and payment info to ticket

#### 14. Send Welcome Email
- **Type**: Email Step
- **To**: Customer email from WooCommerce order
- **Subject**: Custom welcome message
- **Body**: Order confirmation, next steps, contact info
- **Attachments**: Optional (invoice PDF, onboarding docs)

#### 15. End (Success)
- **Type**: Termination Step
- **Status**: Success
- **Logs**: Execution summary and timing metrics

## Troubleshooting

### Runbook Execution Failures

**Problem**: Runbook shows failed execution in HaloPSA history

**Check:**
1. **Execution Logs**: 
   - Go to **Integration Runbooks > Execution History**
   - Click on failed execution
   - Review step-by-step logs to identify failure point

2. **Common Failure Points**:
   - Client creation fails due to missing required fields
   - Product ID doesn't match any conditions (falls through)
   - Payment URL never populates (AlternativePayments.io not configured)
   - WooCommerce API authentication failed

**Solutions**:
- Add default/fallback product handling
- Verify AlternativePayments.io is enabled on invoices
- Check WooCommerce API key is valid
- Review HaloPSA required fields for clients/tickets

### Payment URL Not Returning to WooCommerce

**Problem**: Customer sees "Waiting for payment URL" indefinitely

**Diagnose**:
1. Check runbook execution logs - did "Update Payment URL" step succeed?
2. Verify AlternativePayments.io integration is active in HaloPSA
3. Check invoice in HaloPSA - does it have a payment URL?
4. Test WooCommerce Payment API endpoint manually

**Solutions**:
- Ensure AlternativePayments.io webhook to HaloPSA is working
- Increase wait time before checking for payment URL
- Verify WooCommerce External Payment Gateway plugin is active
- Check API key matches between HaloPSA and WordPress

### Duplicate Clients Being Created

**Problem**: New client created every time instead of matching existing

**Cause**: Client name search not finding exact matches

**Solutions**:
1. **Adjust Search Logic**:
   - Modify "Search Client Name" step
   - Use fuzzy matching or case-insensitive search
   - Trim whitespace from company names

2. **Improve Matching**:
   - Add secondary matching by email domain
   - Check multiple fields (name, email, phone)
   - Create lookup table for known clients

### Webhooks Not Firing

**Problem**: Runbook never executes when orders created

**Check**:
1. **WooCommerce Webhook Status**:
   - Go to **WooCommerce > Settings > Advanced > Webhooks**
   - Check webhook status (should show green/active)
   - Click webhook and view delivery log
   - Look for HTTP response codes

2. **HaloPSA Webhook URL**:
   - Verify URL is correct and active
   - Check HaloPSA firewall/security settings
   - Test webhook manually with cURL

**Solutions**:
- Re-save webhook in WooCommerce
- Use webhook testing tools (webhook.site) to debug
- Check WordPress SSL certificate is valid
- Verify HaloPSA instance is accessible from internet

### Email Not Sending

**Problem**: Welcome email step fails or emails not received

**Check**:
1. HaloPSA email configuration is working
2. Email address from WooCommerce order is valid
3. Email step configuration has all required fields
4. Check spam/junk folders

**Solutions**:
- Test HaloPSA email settings independently
- Add delay before sending email (after invoice creation)
- Use validated email templates
- Consider using email service integration (SendGrid, etc.)

## Performance & Optimization

### Execution Time

**Typical execution time**: 15-30 seconds per order
- Client search/creation: 2-5 seconds
- Ticket creation: 3-7 seconds  
- Invoice creation: 3-5 seconds
- Wait for payment URL: 60 seconds (configurable)
- Update WooCommerce: 2-3 seconds

**Optimization tips**:
- Reduce wait times if AlternativePayments.io is fast
- Batch multiple line items into single invoice
- Use parallel step execution where possible
- Cache frequently accessed data (client lists, product configs)

### Rate Limiting

HaloPSA has API rate limits. For high-volume stores:
- Add delays between rapid API calls
- Implement queue/batch processing
- Use HaloPSA's bulk endpoints where available
- Monitor runbook execution frequency

### Logging

**Log retention**: 30 days (default, configurable)

To adjust logging:
1. Edit runbook settings
2. Set `log_retention_policy_days` value
3. Enable/disable detailed logging per step
4. Consider lightweight logs for high-volume scenarios

## Security Best Practices

### Webhook Security

1. **Use Webhook Signatures**:
   - WooCommerce generates signature in `X-WC-Webhook-Signature` header
   - Configure secret in both WooCommerce and HaloPSA
   - HaloPSA validates signature before processing

2. **HTTPS Only**:
   - Always use HTTPS for webhook URLs
   - Verify SSL certificates are valid
   - Don't disable SSL verification

3. **IP Whitelisting** (optional):
   - Restrict webhook access to known IPs
   - Configure in web server or firewall
   - List WordPress server IPs

### Data Protection

- **PII Handling**: Minimize sensitive data in logs
- **API Keys**: Store securely in HaloPSA credential vault
- **Payment Data**: Never store credit card info in custom fields
- **Compliance**: Ensure GDPR/PCI compliance if applicable

## Advanced Customization

### Adding Custom Fields

Map WooCommerce custom fields to HaloPSA:

1. **Add Custom Field Mapping**:
   - Edit "Create Client" or "Create Ticket" steps
   - Add custom field mappings
   - Example: `<<request^meta_data[?(@.key=="custom_field")]^value>>`

2. **Supported Custom Fields**:
   - Client custom fields
   - Ticket custom fields
   - Invoice line item attributes
   - User/contact custom fields

### Multi-Product Workflows

Extend logic to handle multiple products in single order:

1. **Loop Through Line Items**:
   - Add loop step to iterate `request^line_items`
   - Create ticket for each line item
   - Aggregate into single invoice

2. **Product Categories**:
   - Use product category instead of specific IDs
   - Map categories to ticket types
   - Apply different SLAs by category

### Integration with Other Systems

Connect additional services:

1. **CRM Integration**:
   - Add API calls to your CRM (HubSpot, Salesforce)
   - Sync client data bidirectionally
   - Track opportunity/deal stages

2. **Accounting Systems**:
   - Push invoice data to QuickBooks/Xero
   - Sync payment status
   - Generate financial reports

3. **Notification Services**:
   - Slack notifications to internal teams
   - SMS alerts via Twilio
   - Microsoft Teams messages

## Support & Maintenance

### Regular Maintenance Tasks

- **Monthly**: Review execution logs for patterns/errors
- **Quarterly**: Update product ID mappings as catalog changes
- **Annually**: Review and optimize workflow efficiency

### Monitoring

Set up monitoring for:
- Failed executions (configure alerts in HaloPSA)
- Execution time trends (identify slowdowns)
- Success rate (should be >95%)
- Payment URL generation time

### Updates & Versioning

When HaloPSA or WooCommerce updates:
1. Test in development environment first
2. Export current runbook as backup
3. Review API compatibility
4. Update authentication if needed
5. Re-test complete workflow

## Getting Help

### Resources

- **HaloPSA Support**: [support.halopsa.com](https://support.halopsa.com)
- **HaloPSA Documentation**: [docs.halopsa.com](https://docs.halopsa.com)
- **WooCommerce Webhooks**: [woocommerce.com/document/webhooks](https://woocommerce.com/document/webhooks)

### Professional Services

Need help customizing this runbook or building similar automations?

**MSP Automator** specializes in:
- Custom HaloPSA runbook development
- E-commerce to PSA integrations
- Payment gateway automation
- Multi-system workflow orchestration
- Training and documentation

**Contact**: Christopher Scaminaci  
**Website**: [MSPAutomator.com](https://mspautomator.com)  
**Experience**: 450+ HaloPSA implementations

## Version History

### Current Version (1.2)
- Complete WooCommerce to HaloPSA order processing
- AlternativePayments.io integration
- Conditional product routing
- Automated email notifications
- Retry logic for payment URL retrieval
- Error handling and logging

### Planned Features

- [ ] Support for subscription products
- [ ] Partial payment handling
- [ ] Refund/cancellation webhook processing
- [ ] Multi-currency support
- [ ] Enhanced client matching algorithms
- [ ] Bulk order processing
- [ ] A/B testing support for email templates

## License

Copyright 2025 Christopher Scaminaci / MSP Automator

This runbook is provided for use with HaloPSA. Free to use and modify for your organization's needs.

## Disclaimer

This runbook is provided as-is. Always test thoroughly in a development environment before deploying to production. Webhook and API configurations may need adjustment based on your specific HaloPSA and WooCommerce setup.

---

**Built by MSP Automator** - Intelligent automation for modern MSPs.

Visit [MSPAutomator.com](https://mspautomator.com) for training, consulting, and custom automation development.