\# AlternativePayments/WooCommerce Bridge - HaloPSA Runbook



A complete automation runbook for HaloPSA that bridges WooCommerce e-commerce orders with HaloPSA ticketing and invoicing, integrated with AlternativePayments.io payment processing.



\## Overview



This runbook automatically processes WooCommerce orders by:

1\. Creating or matching clients in HaloPSA

2\. Creating appropriate tickets based on product type

3\. Generating invoices in HaloPSA

4\. Retrieving AlternativePayments.io payment URLs

5\. Posting payment URLs back to WooCommerce

6\. Sending automated welcome emails to new clients



\*\*No coding required\*\* - Simply import the JSON and configure the webhook URL in WooCommerce.



\## What This Runbook Does



\### Automated Workflow Steps



```

WooCommerce Order Created

&nbsp;        ↓

Search for Client in HaloPSA (by company name)

&nbsp;        ↓

Create New Client (if not found)

&nbsp;        ↓

Get Primary Contact/User

&nbsp;        ↓

Check Product ID (Guided Implementation or Pro Services)

&nbsp;        ↓

Create Appropriate Ticket(s)

&nbsp;        ↓

Create Invoice in HaloPSA

&nbsp;        ↓

Wait for AlternativePayments.io URL Generation

&nbsp;        ↓

Retrieve Payment URL from Invoice

&nbsp;        ↓

Post Payment URL to WooCommerce Order

&nbsp;        ↓

Send Welcome Email to Client

&nbsp;        ↓

Complete - Customer Redirected to Payment

```



\### Supported Product Types



The runbook includes conditional logic for different product types:



\- \*\*Guided Implementation\*\* - Creates implementation project tickets

\- \*\*Pro Services\*\* - Creates professional services tickets

\- Easily extendable for additional product types



\## Prerequisites



Before importing this runbook, ensure you have:



1\. \*\*HaloPSA Instance\*\* - Cloud or on-premise with API access

2\. \*\*Custom Integrations Imported\*\*:

&nbsp;  - ✅ CustomIntegration-HaloAPIForAutomation.json

&nbsp;  - ✅ CustomIntegration-WooCommercePaymentAPI.json

3\. \*\*WordPress/WooCommerce Site\*\* with:

&nbsp;  - ✅ External Payment Gateway plugin installed and activated

&nbsp;  - ✅ AlternativePayments.io payment gateway configured

4\. \*\*AlternativePayments.io Account\*\* - Active and integrated with HaloPSA invoicing



\## Installation



\### Step 1: Create New Integration Runbook in HaloPSA



1\. \*\*Navigate to Runbooks\*\*

&nbsp;  - Log in to your HaloPSA instance

&nbsp;  - Go to \*\*Configuration > Integrations > Integration Runbooks\*\*

&nbsp;  - Click \*\*New\*\* to create a new runbook



2\. \*\*Configure Basic Settings\*\*

&nbsp;  - \*\*Name\*\*: `AlternativePayments/WooCommerce Bridge` (or your preferred name)

&nbsp;  - \*\*Type\*\*: Integration Runbook

&nbsp;  - \*\*Content Type\*\*: `application/json`

&nbsp;  - \*\*Active\*\*: Check to enable (can leave unchecked during testing)

&nbsp;  - Click \*\*Save\*\*



3\. \*\*Note the Webhook URL\*\*

&nbsp;  - After saving, HaloPSA will display a unique webhook URL

&nbsp;  - Example: `https://yourinstance.halopsa.com/webhook/integrations/{guid}`

&nbsp;  - \*\*Copy this URL\*\* - you'll need it for WooCommerce configuration



\### Step 2: Import Runbook Definition



1\. \*\*Open the Runbook Editor\*\*

&nbsp;  - In the runbook you just created, click \*\*Edit\*\*

&nbsp;  - Look for the \*\*Import\*\* or \*\*Advanced\*\* section

&nbsp;  - Find the \*\*Import from JSON\*\* option



2\. \*\*Import the JSON File\*\*

&nbsp;  - Open `AlternativePayments-WooCommerce-HaloPSA-Runbook.json` in a text editor

&nbsp;  - Copy the entire contents

&nbsp;  - Paste into HaloPSA's import field

&nbsp;  - Click \*\*Import\*\* or \*\*Apply\*\*



3\. \*\*Save the Runbook\*\*

&nbsp;  - Review the imported steps in the visual workflow editor

&nbsp;  - Click \*\*Save\*\*

&nbsp;  - Verify all steps are present and connected



\### Step 3: Configure WooCommerce Webhook



1\. \*\*Navigate to WooCommerce Settings\*\*

&nbsp;  - Log in to your WordPress admin dashboard

&nbsp;  - Go to \*\*WooCommerce > Settings > Advanced > Webhooks\*\*

&nbsp;  - Click \*\*Add Webhook\*\*



2\. \*\*Configure Webhook Settings\*\*

&nbsp;  - \*\*Name\*\*: `HaloPSA Order Created`

&nbsp;  - \*\*Status\*\*: Active

&nbsp;  - \*\*Topic\*\*: Order created

&nbsp;  - \*\*Delivery URL\*\*: Paste the HaloPSA webhook URL from Step 1.3

&nbsp;  - \*\*Secret\*\*: (optional but recommended - generate a random string)

&nbsp;  - \*\*API Version\*\*: WC API Version (latest, typically v3)



3\. \*\*Save Webhook\*\*

&nbsp;  - Click \*\*Save Webhook\*\*

&nbsp;  - WooCommerce will test the connection

&nbsp;  - Verify successful connection (green checkmark)



\### Step 4: Test the Integration



1\. \*\*Create Test Order\*\*

&nbsp;  - Go to your WooCommerce store (front-end)

&nbsp;  - Add a product to cart

&nbsp;  - Complete checkout with test data

&nbsp;  - Use a test company name you can search for in HaloPSA



2\. \*\*Verify in HaloPSA\*\*

&nbsp;  - Check \*\*Integration Runbooks > Execution History\*\*

&nbsp;  - Look for successful execution of your runbook

&nbsp;  - Verify:

&nbsp;    - Client created or matched

&nbsp;    - Ticket(s) created

&nbsp;    - Invoice created

&nbsp;    - Payment URL posted back to WooCommerce



3\. \*\*Verify in WooCommerce\*\*

&nbsp;  - Go to \*\*WooCommerce > Orders\*\*

&nbsp;  - Open the test order

&nbsp;  - Check if customer was redirected to payment processing page

&nbsp;  - Verify payment URL was injected



\## Configuration \& Customization



\### Modifying Product Logic



The runbook includes conditional steps based on product IDs. To customize for your products:



1\. \*\*Locate Product Check Steps\*\*

&nbsp;  - In the runbook editor, find "Check Product ID" step

&nbsp;  - This step contains conditional logic



2\. \*\*Update Product IDs\*\*

&nbsp;  - Edit the condition to match your WooCommerce product IDs

&nbsp;  - Example: `<<request^line\_items\[0]^product\_id>> = 123`



3\. \*\*Customize Ticket Creation\*\*

&nbsp;  - Modify "Guided Implementation" or "Pro Services" steps

&nbsp;  - Update ticket templates, priorities, agents, etc.

&nbsp;  - Add additional conditional branches for more products



\### Email Customization



The "Send Welcome Email" step can be customized:



1\. \*\*Edit Email Template\*\*

&nbsp;  - Locate the email step in the workflow

&nbsp;  - Modify subject line and body content

&nbsp;  - Use HaloPSA variables for personalization:

&nbsp;    - `<<client\_name>>` - Client company name

&nbsp;    - `<<user\_name>>` - Contact person name

&nbsp;    - `<<invoice\_id>>` - HaloPSA invoice ID

&nbsp;    - `<<ticket\_id>>` - HaloPSA ticket ID



2\. \*\*Change Recipients\*\*

&nbsp;  - Modify TO/CC/BCC fields

&nbsp;  - Add multiple recipients if needed



\### Timing Adjustments



The runbook includes wait steps for payment URL generation:



1\. \*\*Locate Wait Steps\*\*

&nbsp;  - Find "Wait 60 Sec" step in the workflow

&nbsp;  - This allows time for AlternativePayments.io URL generation



2\. \*\*Adjust Wait Time\*\*

&nbsp;  - Increase/decrease wait duration based on your needs

&nbsp;  - Typical range: 30-90 seconds



3\. \*\*Add Retry Logic\*\*

&nbsp;  - The runbook includes "Check Again" logic

&nbsp;  - Modify retry count or intervals as needed



\## Workflow Details



\### Step-by-Step Breakdown



\#### 1. Search Client Name

\- \*\*Type\*\*: API Call (Halo API for Automation)

\- \*\*Method\*\*: GET - Search Client by Name

\- \*\*Input\*\*: `<<request^billing^company>>` from WooCommerce webhook

\- \*\*Output\*\*: `clientid`, `clientname`

\- \*\*Purpose\*\*: Find existing client to avoid duplicates



\#### 2. Check for Client Name Match

\- \*\*Type\*\*: Conditional

\- \*\*Condition\*\*: If `clientid` is empty/null

\- \*\*True Path\*\*: Create new client

\- \*\*False Path\*\*: Use existing client ID



\#### 3. Create Client

\- \*\*Type\*\*: API Call (HaloPSA API)

\- \*\*Method\*\*: POST /client

\- \*\*Inputs\*\*: Company name, billing address from WooCommerce

\- \*\*Output\*\*: New `client\_id`

\- \*\*Purpose\*\*: Create client record in HaloPSA



\#### 4. Get Main User

\- \*\*Type\*\*: API Call (HaloPSA API)

\- \*\*Method\*\*: GET /users (filtered by client)

\- \*\*Purpose\*\*: Get primary contact for tickets/invoices

\- \*\*Fallback\*\*: Creates user if none exists



\#### 5. Check Product ID

\- \*\*Type\*\*: Conditional (multiple branches)

\- \*\*Checks\*\*: WooCommerce product ID from order

\- \*\*Routes to\*\*: Different ticket creation workflows



\#### 6a. Guided Implementation (if applicable)

\- \*\*Type\*\*: API Call (HaloPSA API)

\- \*\*Method\*\*: POST /tickets

\- \*\*Creates\*\*: Implementation project ticket with specific template

\- \*\*Includes\*\*: Order details, customer notes, product info



\#### 6b. Pro Services (if applicable)

\- \*\*Type\*\*: API Call (HaloPSA API)

\- \*\*Method\*\*: POST /tickets

\- \*\*Creates\*\*: Professional services ticket

\- \*\*Includes\*\*: Scope of work, customer requirements



\#### 7. Create Invoice

\- \*\*Type\*\*: API Call (HaloPSA API)

\- \*\*Method\*\*: POST /invoice

\- \*\*Includes\*\*: 

&nbsp; - Line items from WooCommerce order

&nbsp; - Pricing from WooCommerce

&nbsp; - Client and user references

&nbsp; - AlternativePayments.io integration enabled

\- \*\*Output\*\*: `invoice\_id`



\#### 8. Wait for Payment URL

\- \*\*Type\*\*: Delay Step

\- \*\*Duration\*\*: 60 seconds (configurable)

\- \*\*Purpose\*\*: Allow HaloPSA/AlternativePayments.io to generate payment URL

\- \*\*Note\*\*: AlternativePayments.io webhook generates URL asynchronously



\#### 9. Get Invoice

\- \*\*Type\*\*: API Call (Halo API for Automation)

\- \*\*Method\*\*: GET - Invoice Payment URL

\- \*\*Input\*\*: `invoice\_id` from step 7

\- \*\*Output\*\*: `APLinkRetry` (AlternativePayments.io URL)



\#### 10. Check if AP URL Exists

\- \*\*Type\*\*: Conditional

\- \*\*Condition\*\*: If `APLinkRetry` is populated

\- \*\*True Path\*\*: Post URL to WooCommerce

\- \*\*False Path\*\*: Wait and retry



\#### 11. Check Again (Retry Logic)

\- \*\*Type\*\*: Delay + Retry

\- \*\*Action\*\*: If URL not ready, wait additional time and retry

\- \*\*Max Retries\*\*: Configurable (default: 2-3 attempts)



\#### 12. Update Payment URL

\- \*\*Type\*\*: API Call (WooCommerce Payment API)

\- \*\*Method\*\*: POST - Set Payment URL

\- \*\*Inputs\*\*: 

&nbsp; - `order\_id` from webhook

&nbsp; - `payment\_url` from AlternativePayments.io

\- \*\*Purpose\*\*: Inject payment URL into WooCommerce order

\- \*\*Result\*\*: Customer auto-redirected to payment page



\#### 13. Post Ticket

\- \*\*Type\*\*: API Call (HaloPSA API)

\- \*\*Method\*\*: POST /actions (add note to ticket)

\- \*\*Purpose\*\*: Log order details and payment info to ticket



\#### 14. Send Welcome Email

\- \*\*Type\*\*: Email Step

\- \*\*To\*\*: Customer email from WooCommerce order

\- \*\*Subject\*\*: Custom welcome message

\- \*\*Body\*\*: Order confirmation, next steps, contact info

\- \*\*Attachments\*\*: Optional (invoice PDF, onboarding docs)



\#### 15. End (Success)

\- \*\*Type\*\*: Termination Step

\- \*\*Status\*\*: Success

\- \*\*Logs\*\*: Execution summary and timing metrics



\## Troubleshooting



\### Runbook Execution Failures



\*\*Problem\*\*: Runbook shows failed execution in HaloPSA history



\*\*Check:\*\*

1\. \*\*Execution Logs\*\*: 

&nbsp;  - Go to \*\*Integration Runbooks > Execution History\*\*

&nbsp;  - Click on failed execution

&nbsp;  - Review step-by-step logs to identify failure point



2\. \*\*Common Failure Points\*\*:

&nbsp;  - Client creation fails due to missing required fields

&nbsp;  - Product ID doesn't match any conditions (falls through)

&nbsp;  - Payment URL never populates (AlternativePayments.io not configured)

&nbsp;  - WooCommerce API authentication failed



\*\*Solutions\*\*:

\- Add default/fallback product handling

\- Verify AlternativePayments.io is enabled on invoices

\- Check WooCommerce API key is valid

\- Review HaloPSA required fields for clients/tickets



\### Payment URL Not Returning to WooCommerce



\*\*Problem\*\*: Customer sees "Waiting for payment URL" indefinitely



\*\*Diagnose\*\*:

1\. Check runbook execution logs - did "Update Payment URL" step succeed?

2\. Verify AlternativePayments.io integration is active in HaloPSA

3\. Check invoice in HaloPSA - does it have a payment URL?

4\. Test WooCommerce Payment API endpoint manually



\*\*Solutions\*\*:

\- Ensure AlternativePayments.io webhook to HaloPSA is working

\- Increase wait time before checking for payment URL

\- Verify WooCommerce External Payment Gateway plugin is active

\- Check API key matches between HaloPSA and WordPress



\### Duplicate Clients Being Created



\*\*Problem\*\*: New client created every time instead of matching existing



\*\*Cause\*\*: Client name search not finding exact matches



\*\*Solutions\*\*:

1\. \*\*Adjust Search Logic\*\*:

&nbsp;  - Modify "Search Client Name" step

&nbsp;  - Use fuzzy matching or case-insensitive search

&nbsp;  - Trim whitespace from company names



2\. \*\*Improve Matching\*\*:

&nbsp;  - Add secondary matching by email domain

&nbsp;  - Check multiple fields (name, email, phone)

&nbsp;  - Create lookup table for known clients



\### Webhooks Not Firing



\*\*Problem\*\*: Runbook never executes when orders created



\*\*Check\*\*:

1\. \*\*WooCommerce Webhook Status\*\*:

&nbsp;  - Go to \*\*WooCommerce > Settings > Advanced > Webhooks\*\*

&nbsp;  - Check webhook status (should show green/active)

&nbsp;  - Click webhook and view delivery log

&nbsp;  - Look for HTTP response codes



2\. \*\*HaloPSA Webhook URL\*\*:

&nbsp;  - Verify URL is correct and active

&nbsp;  - Check HaloPSA firewall/security settings

&nbsp;  - Test webhook manually with cURL



\*\*Solutions\*\*:

\- Re-save webhook in WooCommerce

\- Use webhook testing tools (webhook.site) to debug

\- Check WordPress SSL certificate is valid

\- Verify HaloPSA instance is accessible from internet



\### Email Not Sending



\*\*Problem\*\*: Welcome email step fails or emails not received



\*\*Check\*\*:

1\. HaloPSA email configuration is working

2\. Email address from WooCommerce order is valid

3\. Email step configuration has all required fields

4\. Check spam/junk folders



\*\*Solutions\*\*:

\- Test HaloPSA email settings independently

\- Add delay before sending email (after invoice creation)

\- Use validated email templates

\- Consider using email service integration (SendGrid, etc.)



\## Performance \& Optimization



\### Execution Time



\*\*Typical execution time\*\*: 15-30 seconds per order

\- Client search/creation: 2-5 seconds

\- Ticket creation: 3-7 seconds  

\- Invoice creation: 3-5 seconds

\- Wait for payment URL: 60 seconds (configurable)

\- Update WooCommerce: 2-3 seconds



\*\*Optimization tips\*\*:

\- Reduce wait times if AlternativePayments.io is fast

\- Batch multiple line items into single invoice

\- Use parallel step execution where possible

\- Cache frequently accessed data (client lists, product configs)



\### Rate Limiting



HaloPSA has API rate limits. For high-volume stores:

\- Add delays between rapid API calls

\- Implement queue/batch processing

\- Use HaloPSA's bulk endpoints where available

\- Monitor runbook execution frequency



\### Logging



\*\*Log retention\*\*: 30 days (default, configurable)



To adjust logging:

1\. Edit runbook settings

2\. Set `log\_retention\_policy\_days` value

3\. Enable/disable detailed logging per step

4\. Consider lightweight logs for high-volume scenarios



\## Security Best Practices



\### Webhook Security



1\. \*\*Use Webhook Signatures\*\*:

&nbsp;  - WooCommerce generates signature in `X-WC-Webhook-Signature` header

&nbsp;  - Configure secret in both WooCommerce and HaloPSA

&nbsp;  - HaloPSA validates signature before processing



2\. \*\*HTTPS Only\*\*:

&nbsp;  - Always use HTTPS for webhook URLs

&nbsp;  - Verify SSL certificates are valid

&nbsp;  - Don't disable SSL verification



3\. \*\*IP Whitelisting\*\* (optional):

&nbsp;  - Restrict webhook access to known IPs

&nbsp;  - Configure in web server or firewall

&nbsp;  - List WordPress server IPs



\### Data Protection



\- \*\*PII Handling\*\*: Minimize sensitive data in logs

\- \*\*API Keys\*\*: Store securely in HaloPSA credential vault

\- \*\*Payment Data\*\*: Never store credit card info in custom fields

\- \*\*Compliance\*\*: Ensure GDPR/PCI compliance if applicable



\## Advanced Customization



\### Adding Custom Fields



Map WooCommerce custom fields to HaloPSA:



1\. \*\*Add Custom Field Mapping\*\*:

&nbsp;  - Edit "Create Client" or "Create Ticket" steps

&nbsp;  - Add custom field mappings

&nbsp;  - Example: `<<request^meta\_data\[?(@.key=="custom\_field")]^value>>`



2\. \*\*Supported Custom Fields\*\*:

&nbsp;  - Client custom fields

&nbsp;  - Ticket custom fields

&nbsp;  - Invoice line item attributes

&nbsp;  - User/contact custom fields



\### Multi-Product Workflows



Extend logic to handle multiple products in single order:



1\. \*\*Loop Through Line Items\*\*:

&nbsp;  - Add loop step to iterate `request^line\_items`

&nbsp;  - Create ticket for each line item

&nbsp;  - Aggregate into single invoice



2\. \*\*Product Categories\*\*:

&nbsp;  - Use product category instead of specific IDs

&nbsp;  - Map categories to ticket types

&nbsp;  - Apply different SLAs by category



\### Integration with Other Systems



Connect additional services:



1\. \*\*CRM Integration\*\*:

&nbsp;  - Add API calls to your CRM (HubSpot, Salesforce)

&nbsp;  - Sync client data bidirectionally

&nbsp;  - Track opportunity/deal stages



2\. \*\*Accounting Systems\*\*:

&nbsp;  - Push invoice data to QuickBooks/Xero

&nbsp;  - Sync payment status

&nbsp;  - Generate financial reports



3\. \*\*Notification Services\*\*:

&nbsp;  - Slack notifications to internal teams

&nbsp;  - SMS alerts via Twilio

&nbsp;  - Microsoft Teams messages



\## Support \& Maintenance



\### Regular Maintenance Tasks



\- \*\*Monthly\*\*: Review execution logs for patterns/errors

\- \*\*Quarterly\*\*: Update product ID mappings as catalog changes

\- \*\*Annually\*\*: Review and optimize workflow efficiency



\### Monitoring



Set up monitoring for:

\- Failed executions (configure alerts in HaloPSA)

\- Execution time trends (identify slowdowns)

\- Success rate (should be >95%)

\- Payment URL generation time



\### Updates \& Versioning



When HaloPSA or WooCommerce updates:

1\. Test in development environment first

2\. Export current runbook as backup

3\. Review API compatibility

4\. Update authentication if needed

5\. Re-test complete workflow



\## Getting Help



\### Resources



\- \*\*HaloPSA Support\*\*: \[support.halopsa.com](https://support.halopsa.com)

\- \*\*HaloPSA Documentation\*\*: \[docs.halopsa.com](https://docs.halopsa.com)

\- \*\*WooCommerce Webhooks\*\*: \[woocommerce.com/document/webhooks](https://woocommerce.com/document/webhooks)



\### Professional Services



Need help customizing this runbook or building similar automations?



\*\*MSP Automator\*\* specializes in:

\- Custom HaloPSA runbook development

\- E-commerce to PSA integrations

\- Payment gateway automation

\- Multi-system workflow orchestration

\- Training and documentation



\*\*Contact\*\*: Christopher Scaminaci  

\*\*Website\*\*: \[MSPAutomator.com](https://mspautomator.com)  

\*\*Experience\*\*: 450+ HaloPSA implementations



\## Version History



\### Current Version (1.2)

\- Complete WooCommerce to HaloPSA order processing

\- AlternativePayments.io integration

\- Conditional product routing

\- Automated email notifications

\- Retry logic for payment URL retrieval

\- Error handling and logging



\### Planned Features



\- \[ ] Support for subscription products

\- \[ ] Partial payment handling

\- \[ ] Refund/cancellation webhook processing

\- \[ ] Multi-currency support

\- \[ ] Enhanced client matching algorithms

\- \[ ] Bulk order processing

\- \[ ] A/B testing support for email templates



\## License



Copyright 2025 Christopher Scaminaci / MSP Automator



This runbook is provided for use with HaloPSA. Free to use and modify for your organization's needs.



\## Disclaimer



This runbook is provided as-is. Always test thoroughly in a development environment before deploying to production. Webhook and API configurations may need adjustment based on your specific HaloPSA and WooCommerce setup.



---



\*\*Built by MSP Automator\*\* - Intelligent automation for modern MSPs.



Visit \[MSPAutomator.com](https://mspautomator.com) for training, consulting, and custom automation development.

