<?php
/**
 * Plugin Name: AlternativePayments.io External Payment Gateway
 * Description: Redirects to AlternativePayments.io payment URL after processing order through CRM
 * Version: 1.2
 * Author: Ceej the MSP Automator / Christopher Scaminaci - MSPAutomator.com
 * Copyright 2025 Christopher Scaminaci
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Initialize the payment gateway
add_action('plugins_loaded', 'init_external_payment_gateway');

function init_external_payment_gateway() {
    if (!class_exists('WC_Payment_Gateway')) return;

    class WC_External_Payment_Gateway extends WC_Payment_Gateway {
        
        public function __construct() {
            $this->id = 'external_payment';
            $this->icon = plugin_dir_url(__FILE__) . 'aplogo.png';
            $this->has_fields = false;
            $this->method_title = 'AlternativePayments.io';
            $this->method_description = 'Processes payment through external system after webhook';
            
            // Load settings
            $this->init_form_fields();
            $this->init_settings();
            
            $this->title = $this->get_option('title');
            $this->description = $this->get_option('description');
            $this->enabled = $this->get_option('enabled');
            
            // Save settings
            add_action('woocommerce_update_options_payment_gateways_' . $this->id, 
                      array($this, 'process_admin_options'));
        }
        
        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title' => 'Enable/Disable',
                    'type' => 'checkbox',
                    'label' => 'Enable External Payment Gateway',
                    'default' => 'yes'
                ),
                'title' => array(
                    'title' => 'Title',
                    'type' => 'text',
                    'default' => 'AlternativePayments.io',
                    'desc_tip' => true,
                    'description' => 'This controls the title which the user sees during checkout.',
                ),
                'description' => array(
                    'title' => 'Description',
                    'type' => 'textarea',
                    'default' => 'You will be redirected to complete your payment securely.',
                    'desc_tip' => true,
                    'description' => 'This controls the description which the user sees during checkout.',
                )
            );
        }
        
        public function process_payment($order_id) {
            $order = wc_get_order($order_id);
            
            // Mark order as pending payment
            $order->update_status('pending', 'Awaiting external payment processing');
            
            // Clear cart
            WC()->cart->empty_cart();
            
            // Redirect to custom payment processing page
            $processing_url = add_query_arg(array(
                'order_id' => $order_id
            ), home_url('/external-payment-processing/'));
            
            return array(
                'result' => 'success',
                'redirect' => $processing_url
            );
        }
    }
    
    // Register the gateway
    add_filter('woocommerce_payment_gateways', function($gateways) {
        $gateways[] = 'WC_External_Payment_Gateway';
        return $gateways;
    });
}

// Create custom page for payment processing
add_action('init', 'create_payment_processing_endpoint');

function create_payment_processing_endpoint() {
    add_rewrite_rule('^external-payment-processing/?', 'index.php?external_payment_processing=1', 'top');
    add_rewrite_tag('%external_payment_processing%', '([^&]+)');
}

// Handle the custom payment processing page
add_action('template_redirect', 'handle_payment_processing_page');

function handle_payment_processing_page() {
    global $wp_query;
    
    if (!isset($wp_query->query_vars['external_payment_processing'])) {
        return;
    }
    
    // Just check order exists
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    
    if (!$order_id) {
        wp_redirect(home_url());
        exit;
    }
    
    $order = wc_get_order($order_id);
    
    if (!$order) {
        wp_redirect(home_url());
        exit;
    }
    
    // Display the payment processing page
    ?>
    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Processing Payment - <?php bloginfo('name'); ?></title>
        <?php wp_head(); ?>
        <style>
            body {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
                padding: 20px;
            }
            .payment-container {
                background: white;
                border-radius: 12px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                padding: 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
            }
            .logo-container {
                margin-bottom: 30px;
            }
            .logo-container img {
                max-width: 200px;
                max-height: 80px;
                width: auto;
                height: auto;
            }
            .payment-header {
                margin-bottom: 30px;
            }
            .payment-header h1 {
                color: #333;
                font-size: 28px;
                margin: 0 0 10px 0;
            }
            .payment-header p {
                color: #666;
                font-size: 16px;
                margin: 0;
            }
            .time-notice {
                background: #fff3cd;
                border: 1px solid #ffc107;
                border-radius: 8px;
                padding: 15px 20px;
                margin-bottom: 25px;
                display: flex;
                align-items: center;
                gap: 15px;
            }
            .time-notice .icon {
                font-size: 24px;
                color: #f39c12;
            }
            .time-notice .text {
                text-align: left;
                flex: 1;
            }
            .time-notice .text strong {
                color: #856404;
                display: block;
                margin-bottom: 5px;
            }
            .time-notice .text span {
                color: #856404;
                font-size: 14px;
                line-height: 1.4;
            }
            .progress-steps {
                background: #f8f9fa;
                border-radius: 8px;
                padding: 20px;
                margin-bottom: 25px;
                text-align: left;
            }
            .progress-steps h3 {
                color: #555;
                font-size: 14px;
                margin: 0 0 15px 0;
                text-transform: uppercase;
                letter-spacing: 1px;
                text-align: center;
            }
            .step {
                display: flex;
                align-items: center;
                margin-bottom: 12px;
                position: relative;
            }
            .step:last-child {
                margin-bottom: 0;
            }
            .step .step-icon {
                width: 24px;
                height: 24px;
                border-radius: 50%;
                background: #e0e0e0;
                margin-right: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                color: white;
                flex-shrink: 0;
            }
            .step.active .step-icon {
                background: #667eea;
                animation: pulse 2s infinite;
            }
            .step.completed .step-icon {
                background: #28a745;
                font-size: 14px;
            }
            .step.completed .step-icon::before {
                content: '✓';
            }
            .step:not(.completed) .step-icon::before {
                content: attr(data-step);
            }
            .step .step-text {
                color: #999;
                font-size: 14px;
            }
            .step.active .step-text {
                color: #333;
                font-weight: 500;
            }
            .step.completed .step-text {
                color: #666;
            }
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.6; }
            }
            .order-info {
                background: #f8f9fa;
                border-radius: 8px;
                padding: 20px;
                margin-bottom: 30px;
            }
            .order-info h2 {
                color: #555;
                font-size: 18px;
                margin: 0 0 15px 0;
            }
            .order-info p {
                color: #666;
                margin: 5px 0;
                font-size: 14px;
            }
            .order-info .amount {
                font-size: 24px;
                color: #667eea;
                font-weight: bold;
                margin: 10px 0;
            }
            .spinner {
                border: 3px solid #f3f3f3;
                border-top: 3px solid #667eea;
                border-radius: 50%;
                width: 50px;
                height: 50px;
                animation: spin 1s linear infinite;
                margin: 30px auto;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            .status-message {
                color: #666;
                font-size: 14px;
                margin-top: 20px;
                line-height: 1.5;
            }
            .status-message.error {
                color: #e74c3c;
                padding: 15px;
                background: #ffe0e0;
                border-radius: 6px;
                margin-top: 20px;
            }
            .retry-button {
                display: none;
                background: #667eea;
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 6px;
                font-size: 16px;
                cursor: pointer;
                margin-top: 20px;
                transition: background 0.3s;
            }
            .retry-button:hover {
                background: #764ba2;
            }
            .dots {
                display: inline-block;
            }
            .dots::after {
                content: '';
                animation: dots 1.5s steps(4, end) infinite;
            }
            @keyframes dots {
                0%, 20% { content: ''; }
                40% { content: '.'; }
                60% { content: '..'; }
                80%, 100% { content: '...'; }
            }
        </style>
        <script>
            let pollCount = 0;
            const maxPolls = 120; // Increased to 4 minutes to account for processing time
            const pollInterval = 2000; // Poll every 2 seconds
            let isPolling = true;
            let currentStep = 1;
            
            // Status messages that rotate
            const statusMessages = [
                "Creating your account profile<span class='dots'></span>",
                "Setting up your service agreement<span class='dots'></span>",
                "Generating your invoice<span class='dots'></span>",
                "Preparing secure payment session<span class='dots'></span>",
                "Finalizing payment details<span class='dots'></span>",
                "Almost ready<span class='dots'></span>"
            ];

            function updateProgressSteps() {
                // Progress through steps based on poll count
                if (pollCount >= 5 && currentStep < 2) {
                    currentStep = 2;
                    document.getElementById('step-1').classList.add('completed');
                    document.getElementById('step-2').classList.add('active');
                } else if (pollCount >= 15 && currentStep < 3) {
                    currentStep = 3;
                    document.getElementById('step-2').classList.remove('active');
                    document.getElementById('step-2').classList.add('completed');
                    document.getElementById('step-3').classList.add('active');
                } else if (pollCount >= 25 && currentStep < 4) {
                    currentStep = 4;
                    document.getElementById('step-3').classList.remove('active');
                    document.getElementById('step-3').classList.add('completed');
                    document.getElementById('step-4').classList.add('active');
                }
                
                // Mark first step as active immediately
                if (pollCount === 1) {
                    document.getElementById('step-1').classList.add('active');
                }
            }

            function checkPaymentUrl() {
                if (!isPolling) return;
                
                pollCount++;
                updateProgressSteps();
                
                // Update status message periodically
                const messageIndex = Math.floor((pollCount / 10) % statusMessages.length);
                updateStatus(statusMessages[messageIndex]);
                
                // Add estimated time remaining after 30 seconds
                if (pollCount > 15 && pollCount < 60) {
                    const estimatedSeconds = Math.max(120 - (pollCount * 2), 30);
                    const minutes = Math.floor(estimatedSeconds / 60);
                    const seconds = estimatedSeconds % 60;
                    const timeText = minutes > 0 ? `${minutes}:${seconds.toString().padStart(2, '0')} remaining` : `${seconds} seconds remaining`;
                    document.getElementById('status-message').innerHTML += `<br><small style="color: #999;">Estimated time: ${timeText}</small>`;
                }
                
                if (pollCount > maxPolls) {
                    showError('This is taking longer than expected. Your payment session may still be processing. You can wait a bit longer or contact support for assistance.');
                    return;
                }
                
                // Add timestamp to prevent caching
                const timestamp = new Date().getTime();
                const url = '<?php echo admin_url('admin-ajax.php'); ?>?action=check_payment_url&order_id=<?php echo $order_id; ?>&t=' + timestamp;
                
                fetch(url, {
                    method: 'GET',
                    cache: 'no-cache',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Poll #' + pollCount + ' response:', data);
                        
                        // Check if we have a payment URL anywhere in the response
                        let paymentUrl = null;
                        
                        // The URL should be in data.data.payment_url based on wp_send_json_success
                        if (data && data.success === true && data.data && data.data.payment_url) {
                            paymentUrl = data.data.payment_url;
                        }
                        
                        if (paymentUrl && paymentUrl !== false && paymentUrl !== '') {
                            console.log('PAYMENT URL FOUND! Redirecting to:', paymentUrl);
                            
                            // Complete all steps
                            document.getElementById('step-1').classList.add('completed');
                            document.getElementById('step-2').classList.add('completed');
                            document.getElementById('step-3').classList.add('completed');
                            document.getElementById('step-4').classList.remove('active');
                            document.getElementById('step-4').classList.add('completed');
                            
                            updateStatus('✓ Payment link ready! Redirecting now...');
                            isPolling = false;
                            
                            // Small delay to show completion
                            setTimeout(() => {
                                window.location.href = paymentUrl;
                            }, 500);
                        } else {
                            // Continue polling
                            setTimeout(checkPaymentUrl, pollInterval);
                        }
                    })
                    .catch(error => {
                        console.error('Error in poll #' + pollCount + ':', error);
                        if (pollCount < maxPolls) {
                            updateStatus('Connection issue, retrying<span class="dots"></span>');
                            setTimeout(checkPaymentUrl, pollInterval * 2); // Wait longer on error
                        } else {
                            showError('Connection error. Please check your internet connection and try again.');
                        }
                    });
            }
            
            function updateStatus(message) {
                document.getElementById('status-message').innerHTML = message;
            }
            
            function showError(message) {
                isPolling = false;
                document.getElementById('spinner').style.display = 'none';
                document.getElementById('status-message').innerHTML = message;
                document.getElementById('status-message').classList.add('error');
                document.getElementById('retry-button').style.display = 'inline-block';
            }
            
            function retryPayment() {
                isPolling = true;
                pollCount = 0;
                currentStep = 1;
                
                // Reset all steps
                document.querySelectorAll('.step').forEach(step => {
                    step.classList.remove('active', 'completed');
                });
                
                document.getElementById('spinner').style.display = 'block';
                document.getElementById('status-message').classList.remove('error');
                document.getElementById('retry-button').style.display = 'none';
                checkPaymentUrl();
            }
            
            // Start polling when page loads
            document.addEventListener('DOMContentLoaded', function() {
                console.log('Starting payment URL polling for order <?php echo $order_id; ?>');
                checkPaymentUrl();
            });
        </script>
    </head>
    <body>
        <div class="payment-container">
            <div class="payment-header">
                <h1>Setting Up Your Payment</h1>
                <p>We're preparing your secure payment session</p>
            </div>
            
            <div class="time-notice">
                <div class="icon">⏱️</div>
                <div class="text">
                    <strong>This process typically takes 2-3 minutes</strong>
                    <span>We're creating your account, generating your invoice, and setting up secure payment processing. Please don't close this window.</span>
                </div>
            </div>
            
            <div class="order-info">
                <h2>Order Details</h2>
                <p><strong>Order Number:</strong> #<?php echo $order->get_order_number(); ?></p>
                <p><strong>Customer:</strong> <?php echo $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(); ?></p>
                <p class="amount"><?php echo $order->get_formatted_order_total(); ?></p>
            </div>
            
            <div class="progress-steps">
                <h3>Processing Status</h3>
                <div class="step" id="step-1">
                    <div class="step-icon" data-step="1"></div>
                    <div class="step-text">Creating your account profile</div>
                </div>
                <div class="step" id="step-2">
                    <div class="step-icon" data-step="2"></div>
                    <div class="step-text">Generating service invoice</div>
                </div>
                <div class="step" id="step-3">
                    <div class="step-icon" data-step="3"></div>
                    <div class="step-text">Setting up payment session</div>
                </div>
                <div class="step" id="step-4">
                    <div class="step-icon" data-step="4"></div>
                    <div class="step-text">Redirecting to payment processor</div>
                </div>
            </div>
            
            <div class="spinner" id="spinner"></div>
            <div class="status-message" id="status-message">Please wait while we process your request<span class="dots"></span></div>
            <button class="retry-button" id="retry-button" onclick="retryPayment()">Retry Payment</button>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// AJAX handler to check for payment URL - register for both logged in and non-logged in users
add_action('wp_ajax_check_payment_url', 'handle_check_payment_url');
add_action('wp_ajax_nopriv_check_payment_url', 'handle_check_payment_url');

function handle_check_payment_url() {
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    
    error_log('External Payment AJAX: Checking order ' . $order_id);
    
    if (!$order_id) {
        wp_send_json_error('Invalid request');
        exit;
    }
    
    // Clear any WordPress object cache for this meta key
    wp_cache_delete($order_id, 'post_meta');
    
    // Get fresh data directly from database
    global $wpdb;
    $payment_url = $wpdb->get_var($wpdb->prepare(
        "SELECT meta_value FROM {$wpdb->postmeta} 
         WHERE post_id = %d AND meta_key = '_external_payment_url' 
         ORDER BY meta_id DESC LIMIT 1",
        $order_id
    ));
    
    error_log('External Payment AJAX: Payment URL from DB: ' . ($payment_url ?: 'empty'));
    
    if ($payment_url && !empty($payment_url)) {
        error_log('External Payment AJAX: Sending payment URL: ' . $payment_url);
        wp_send_json_success(array(
            'payment_url' => $payment_url,
            'message' => 'Payment URL found'
        ));
        exit;
    } else {
        wp_send_json_success(array(
            'payment_url' => false,
            'message' => 'Waiting for payment URL'
        ));
        exit;
    }
}

// REST API endpoint for your automation platform to set the payment URL
add_action('rest_api_init', function() {
    register_rest_route('external-payment/v1', '/set-payment-url', array(
        'methods' => 'POST',
        'callback' => 'handle_set_payment_url',
        'permission_callback' => function($request) {
            // Check API key
            $api_key = $request->get_header('X-API-Key');
            if (!$api_key) {
                $api_key = $request->get_header('x-api-key');
            }
            $stored_key = get_option('external_payment_api_key', 'your-secret-api-key-here');
            
            error_log('External Payment API: Auth check - received key: ' . substr($api_key, 0, 10));
            
            return $api_key === $stored_key;
        }
    ));
});

function handle_set_payment_url($request) {
    $order_id = $request->get_param('order_id');
    $payment_url = $request->get_param('payment_url');
    
    error_log('External Payment API: Received request for order ' . $order_id);
    error_log('External Payment API: Payment URL: ' . $payment_url);
    
    if (!$order_id) {
        return new WP_Error('missing_order_id', 'Order ID is required', array('status' => 400));
    }
    
    if (!$payment_url || empty(trim($payment_url))) {
        return new WP_Error('missing_payment_url', 'Payment URL is required', array('status' => 400));
    }
    
    // Clear any caches
    wp_cache_delete($order_id, 'post_meta');
    
    // Delete any existing payment URL first to ensure clean state
    delete_post_meta($order_id, '_external_payment_url');
    
    // Store the payment URL
    $result = add_post_meta($order_id, '_external_payment_url', $payment_url, true);
    
    error_log('External Payment API: Meta add result: ' . ($result ? 'success' : 'failed'));
    
    // Verify it was stored by reading directly from database
    global $wpdb;
    $stored_url = $wpdb->get_var($wpdb->prepare(
        "SELECT meta_value FROM {$wpdb->postmeta} 
         WHERE post_id = %d AND meta_key = '_external_payment_url' 
         ORDER BY meta_id DESC LIMIT 1",
        $order_id
    ));
    
    error_log('External Payment API: Verification - stored URL: ' . ($stored_url ?: 'empty'));
    
    // Clear cache again to ensure fresh reads
    wp_cache_delete($order_id, 'post_meta');
    clean_post_cache($order_id);
    
    if ($stored_url === $payment_url) {
        error_log('External Payment API: SUCCESS - URL stored and verified');
        return array(
            'success' => true,
            'message' => 'Payment URL set successfully',
            'order_id' => $order_id,
            'stored_url' => $stored_url
        );
    } else {
        error_log('External Payment API: ERROR - URL storage failed');
        return new WP_Error('storage_failed', 'Failed to store payment URL', array('status' => 500));
    }
}

// Handle payment completion callback
add_action('rest_api_init', function() {
    register_rest_route('external-payment/v1', '/payment-callback', array(
        'methods' => 'POST',
        'callback' => 'handle_payment_callback',
        'permission_callback' => function($request) {
            // Verify webhook signature or API key
            $api_key = $request->get_header('X-API-Key');
            if (!$api_key) {
                $api_key = $request->get_header('x-api-key');
            }
            $stored_key = get_option('external_payment_api_key', 'your-secret-api-key-here');
            return $api_key === $stored_key;
        }
    ));
});

function handle_payment_callback($request) {
    $order_id = $request->get_param('order_id');
    $status = $request->get_param('status');
    $transaction_id = $request->get_param('transaction_id');
    $error_message = $request->get_param('error_message');
    
    if (!$order_id || !$status) {
        return new WP_Error('missing_params', 'Order ID and status are required', array('status' => 400));
    }
    
    $order = wc_get_order($order_id);
    if (!$order) {
        return new WP_Error('invalid_order', 'Invalid order ID', array('status' => 404));
    }
    
    switch ($status) {
        case 'success':
        case 'completed':
            $order->payment_complete($transaction_id);
            $order->add_order_note('Payment completed via external processor. Transaction ID: ' . $transaction_id);
            break;
            
        case 'failed':
            $order->update_status('failed', 'Payment failed: ' . ($error_message ?: 'Unknown error'));
            break;
            
        case 'pending':
            $order->update_status('on-hold', 'Payment pending confirmation');
            break;
            
        default:
            return new WP_Error('invalid_status', 'Invalid payment status', array('status' => 400));
    }
    
    return array(
        'success' => true,
        'message' => 'Payment status updated',
        'order_id' => $order_id,
        'status' => $status
    );
}

// Add admin page for API key configuration
add_action('admin_menu', function() {
    add_submenu_page(
        'woocommerce',
        'External Payment Settings',
        'External Payment API',
        'manage_woocommerce',
        'external-payment-settings',
        'external_payment_settings_page'
    );
});

function external_payment_settings_page() {
    if (isset($_POST['submit'])) {
        update_option('external_payment_api_key', sanitize_text_field($_POST['api_key']));
        echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
    }
    
    // Test direct database access
    if (isset($_POST['test_db'])) {
        $test_order_id = intval($_POST['test_order_id']);
        if ($test_order_id) {
            global $wpdb;
            $payment_url = $wpdb->get_var($wpdb->prepare(
                "SELECT meta_value FROM {$wpdb->postmeta} 
                 WHERE post_id = %d AND meta_key = '_external_payment_url' 
                 ORDER BY meta_id DESC LIMIT 1",
                $test_order_id
            ));
            
            echo '<div class="notice notice-info">';
            echo '<p><strong>Direct DB Test for Order #' . $test_order_id . ':</strong></p>';
            echo '<p>Payment URL: <code>' . ($payment_url ?: '(empty)') . '</code></p>';
            if ($payment_url) {
                echo '<p><a href="' . esc_url($payment_url) . '" target="_blank">Test Payment URL</a></p>';
            }
            echo '</div>';
        }
    }
    
    // Manual URL set
    if (isset($_POST['manual_set'])) {
        $order_id = intval($_POST['manual_order_id']);
        $url = sanitize_text_field($_POST['manual_url']);
        if ($order_id && $url) {
            // Clear cache and set URL
            wp_cache_delete($order_id, 'post_meta');
            delete_post_meta($order_id, '_external_payment_url');
            add_post_meta($order_id, '_external_payment_url', $url, true);
            clean_post_cache($order_id);
            
            echo '<div class="notice notice-success"><p>Payment URL manually set for order #' . $order_id . '</p></div>';
        }
    }
    
    $api_key = get_option('external_payment_api_key', 'your-secret-api-key-here');
    ?>
    <div class="wrap">
        <h1>External Payment API Settings</h1>
        
        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="api_key">API Key</label></th>
                    <td>
                        <input type="text" id="api_key" name="api_key" value="<?php echo esc_attr($api_key); ?>" class="regular-text" />
                        <p class="description">This key will be used to authenticate requests from your automation platform</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        
        <hr>
        
        <h2>Test Database Access</h2>
        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="test_order_id">Order ID</label></th>
                    <td>
                        <input type="number" id="test_order_id" name="test_order_id" class="small-text" />
                        <?php submit_button('Test DB Access', 'secondary', 'test_db', false); ?>
                        <p class="description">Check if payment URL exists in database for this order</p>
                    </td>
                </tr>
            </table>
        </form>
        
        <hr>
        
        <h2>Manually Set Payment URL</h2>
        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="manual_order_id">Order ID</label></th>
                    <td><input type="number" id="manual_order_id" name="manual_order_id" class="small-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="manual_url">Payment URL</label></th>
                    <td><input type="url" id="manual_url" name="manual_url" class="regular-text" placeholder="https://..." /></td>
                </tr>
            </table>
            <?php submit_button('Set Payment URL', 'secondary', 'manual_set'); ?>
        </form>
        
        <hr>
        
        <h2>API Endpoint</h2>
        <table class="widefat">
            <tr>
                <td><strong>Set Payment URL:</strong></td>
                <td><code><?php echo home_url('/wp-json/external-payment/v1/set-payment-url'); ?></code></td>
            </tr>
            <tr>
                <td><strong>Payment Callback:</strong></td>
                <td><code><?php echo home_url('/wp-json/external-payment/v1/payment-callback'); ?></code></td>
            </tr>
        </table>
        
        <h3>Test with cURL:</h3>
        <pre style="background: #f0f0f0; padding: 10px; overflow-x: auto;">
curl -X POST <?php echo home_url('/wp-json/external-payment/v1/set-payment-url'); ?> \
  -H "Content-Type: application/json" \
  -H "X-API-Key: <?php echo esc_html($api_key); ?>" \
  -d '{"order_id": "ORDER_ID", "payment_url": "https://example.com/pay"}'
        </pre>
    </div>
    <?php
}

// Flush rewrite rules on activation
register_activation_hook(__FILE__, function() {
    create_payment_processing_endpoint();
    flush_rewrite_rules();
});

// Flush rewrite rules on deactivation
register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});