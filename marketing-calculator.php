<?php
/**
 * Plugin Name: Marketing Calculator Pro - Customizable
 * Plugin URI: https://example.com
 * Description: Fully customizable marketing calculator with admin settings panel
 * Version: 2.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: marketing-calculator
 */

if (!defined('ABSPATH')) exit;

class Marketing_Calculator_Customizable {
    
    private $options;
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_shortcode('marketing_calculator', array($this, 'render_calculator'));
        add_action('wp_footer', array($this, 'inline_styles'), 999);
        add_action('wp_footer', array($this, 'inline_scripts'), 999);
        
        // Set default options
        $this->set_default_options();
    }
    
    private function set_default_options() {
        $defaults = array(
            // Colors
            'primary_color' => '#5B8DEF',
            'secondary_color' => '#f1f5f9',
            'text_color' => '#0f172a',
            'success_color' => '#10b981',
            'danger_color' => '#ef4444',
            'background_color' => '#ffffff',
            
            // Typography
            'font_family' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif',
            'font_size' => '16px',
            'heading_size' => '22px',
            
            // ROI Calculator Settings
            'roi_title' => 'ROI Calculator',
            'roi_results_title' => 'Results',
            'roi_field_1_label' => 'Ad Spend ($)',
            'roi_field_2_label' => 'Revenue (৳ BDT)',
            'roi_field_3_label' => 'Exchange Rate (BDT per USD)',
            'roi_field_4_label' => 'Cost of Goods Sold ($)',
            'roi_field_5_label' => 'Other Costs ($)',
            'roi_result_1_label' => 'ROAS',
            'roi_result_2_label' => 'Net Profit',
            'roi_result_3_label' => 'Profit Margin',
            'roi_result_4_label' => 'Break-even ROAS',
            
            // Budget Planner Settings
            'budget_title' => 'Budget Planner',
            'budget_results_title' => 'Planning Results',
            'budget_field_1_label' => 'Cost Per Order (USD)',
            'budget_field_2_label' => 'Order Goal',
            'budget_field_3_label' => 'Conversion Rate (%)',
            'budget_field_4_label' => 'USD to BDT Rate',
            'budget_result_1_label' => 'Total Ad Spend (USD)',
            'budget_result_2_label' => 'Total Ad Spend (BDT)',
            'budget_result_3_label' => 'Traffic Needed',
            
            // Funnel Calculator Settings
            'funnel_title' => 'Funnel Calculator',
            'funnel_results_title' => 'Funnel Analysis Results',
            'funnel_field_1_label' => 'Impressions',
            'funnel_field_2_label' => 'Clicks',
            'funnel_field_3_label' => 'Add to Carts (ATC)',
            'funnel_field_4_label' => 'Initiate Checkouts (IC)',
            'funnel_field_5_label' => 'Purchases',
            'funnel_result_1_label' => 'Overall Conversion',
            'funnel_result_2_label' => 'Impression → Purchase',
            'funnel_result_3_label' => 'CTR',
            'funnel_result_4_label' => 'ATC Rate',
            'funnel_result_5_label' => 'IC Rate',
            'funnel_result_6_label' => 'Purchase Rate',
            
            // Button Text
            'reset_button_text' => '↻ Reset',
            'copy_button_text' => '📋 Copy Results',
            
            // General Settings
            'enable_roi' => '1',
            'enable_budget' => '1',
            'enable_funnel' => '1',
        );
        
        foreach ($defaults as $key => $value) {
            if (get_option('mktcalc_' . $key) === false) {
                add_option('mktcalc_' . $key, $value);
            }
        }
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Marketing Calculator Settings',
            'Calculator Settings',
            'manage_options',
            'marketing-calculator',
            array($this, 'admin_page'),
            'dashicons-calculator',
            65
        );
    }
    
    public function register_settings() {
        register_setting('mktcalc_options', 'mktcalc_primary_color');
        register_setting('mktcalc_options', 'mktcalc_secondary_color');
        register_setting('mktcalc_options', 'mktcalc_text_color');
        register_setting('mktcalc_options', 'mktcalc_success_color');
        register_setting('mktcalc_options', 'mktcalc_danger_color');
        register_setting('mktcalc_options', 'mktcalc_background_color');
        register_setting('mktcalc_options', 'mktcalc_font_family');
        register_setting('mktcalc_options', 'mktcalc_font_size');
        register_setting('mktcalc_options', 'mktcalc_heading_size');
        
        // ROI Fields
        for ($i = 1; $i <= 5; $i++) {
            register_setting('mktcalc_options', 'mktcalc_roi_field_' . $i . '_label');
        }
        for ($i = 1; $i <= 4; $i++) {
            register_setting('mktcalc_options', 'mktcalc_roi_result_' . $i . '_label');
        }
        register_setting('mktcalc_options', 'mktcalc_roi_title');
        register_setting('mktcalc_options', 'mktcalc_roi_results_title');
        
        // Budget Fields
        for ($i = 1; $i <= 4; $i++) {
            register_setting('mktcalc_options', 'mktcalc_budget_field_' . $i . '_label');
        }
        for ($i = 1; $i <= 3; $i++) {
            register_setting('mktcalc_options', 'mktcalc_budget_result_' . $i . '_label');
        }
        register_setting('mktcalc_options', 'mktcalc_budget_title');
        register_setting('mktcalc_options', 'mktcalc_budget_results_title');
        
        // Funnel Fields
        for ($i = 1; $i <= 5; $i++) {
            register_setting('mktcalc_options', 'mktcalc_funnel_field_' . $i . '_label');
        }
        for ($i = 1; $i <= 6; $i++) {
            register_setting('mktcalc_options', 'mktcalc_funnel_result_' . $i . '_label');
        }
        register_setting('mktcalc_options', 'mktcalc_funnel_title');
        register_setting('mktcalc_options', 'mktcalc_funnel_results_title');
        
        // Buttons
        register_setting('mktcalc_options', 'mktcalc_reset_button_text');
        register_setting('mktcalc_options', 'mktcalc_copy_button_text');
        
        // Enable/Disable
        register_setting('mktcalc_options', 'mktcalc_enable_roi');
        register_setting('mktcalc_options', 'mktcalc_enable_budget');
        register_setting('mktcalc_options', 'mktcalc_enable_funnel');
    }
    
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>🎨 Marketing Calculator Settings</h1>
            <p>Customize your calculator appearance, labels, and functionality.</p>
            
            <form method="post" action="options.php">
                <?php settings_fields('mktcalc_options'); ?>
                
                <div style="background: white; padding: 20px; border-radius: 8px; margin-top: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    
                    <!-- Colors Tab -->
                    <h2>🎨 Colors</h2>
                    <table class="form-table">
                        <tr>
                            <th>Primary Color</th>
                            <td><input type="color" name="mktcalc_primary_color" value="<?php echo esc_attr(get_option('mktcalc_primary_color', '#5B8DEF')); ?>" /></td>
                        </tr>
                        <tr>
                            <th>Secondary Color</th>
                            <td><input type="color" name="mktcalc_secondary_color" value="<?php echo esc_attr(get_option('mktcalc_secondary_color', '#f1f5f9')); ?>" /></td>
                        </tr>
                        <tr>
                            <th>Text Color</th>
                            <td><input type="color" name="mktcalc_text_color" value="<?php echo esc_attr(get_option('mktcalc_text_color', '#0f172a')); ?>" /></td>
                        </tr>
                        <tr>
                            <th>Success Color</th>
                            <td><input type="color" name="mktcalc_success_color" value="<?php echo esc_attr(get_option('mktcalc_success_color', '#10b981')); ?>" /></td>
                        </tr>
                        <tr>
                            <th>Danger Color</th>
                            <td><input type="color" name="mktcalc_danger_color" value="<?php echo esc_attr(get_option('mktcalc_danger_color', '#ef4444')); ?>" /></td>
                        </tr>
                        <tr>
                            <th>Background Color</th>
                            <td><input type="color" name="mktcalc_background_color" value="<?php echo esc_attr(get_option('mktcalc_background_color', '#ffffff')); ?>" /></td>
                        </tr>
                    </table>
                    
                    <hr style="margin: 30px 0;">
                    
                    <!-- Typography -->
                    <h2>✍️ Typography</h2>
                    <table class="form-table">
                        <tr>
                            <th>Font Family</th>
                            <td>
                                <input type="text" name="mktcalc_font_family" value="<?php echo esc_attr(get_option('mktcalc_font_family', '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif')); ?>" style="width: 500px;" />
                                <p class="description">Example: Arial, Helvetica, sans-serif</p>
                            </td>
                        </tr>
                        <tr>
                            <th>Base Font Size</th>
                            <td>
                                <input type="text" name="mktcalc_font_size" value="<?php echo esc_attr(get_option('mktcalc_font_size', '16px')); ?>" />
                                <p class="description">Example: 16px, 1rem, 14pt</p>
                            </td>
                        </tr>
                        <tr>
                            <th>Heading Size</th>
                            <td>
                                <input type="text" name="mktcalc_heading_size" value="<?php echo esc_attr(get_option('mktcalc_heading_size', '22px')); ?>" />
                            </td>
                        </tr>
                    </table>
                    
                    <hr style="margin: 30px 0;">
                    
                    <!-- ROI Calculator -->
                    <h2>💰 ROI Calculator Labels</h2>
                    <label>
                        <input type="checkbox" name="mktcalc_enable_roi" value="1" <?php checked(get_option('mktcalc_enable_roi', '1'), '1'); ?> />
                        Enable ROI Calculator
                    </label>
                    <table class="form-table">
                        <tr>
                            <th>Tab Title</th>
                            <td><input type="text" name="mktcalc_roi_title" value="<?php echo esc_attr(get_option('mktcalc_roi_title', 'ROI Calculator')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <tr>
                            <th>Results Title</th>
                            <td><input type="text" name="mktcalc_roi_results_title" value="<?php echo esc_attr(get_option('mktcalc_roi_results_title', 'Results')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <tr>
                            <th>Input Field <?php echo $i; ?></th>
                            <td><input type="text" name="mktcalc_roi_field_<?php echo $i; ?>_label" value="<?php echo esc_attr(get_option('mktcalc_roi_field_' . $i . '_label')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php endfor; ?>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                        <tr>
                            <th>Result <?php echo $i; ?> Label</th>
                            <td><input type="text" name="mktcalc_roi_result_<?php echo $i; ?>_label" value="<?php echo esc_attr(get_option('mktcalc_roi_result_' . $i . '_label')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php endfor; ?>
                    </table>
                    
                    <hr style="margin: 30px 0;">
                    
                    <!-- Budget Planner -->
                    <h2>📊 Budget Planner Labels</h2>
                    <label>
                        <input type="checkbox" name="mktcalc_enable_budget" value="1" <?php checked(get_option('mktcalc_enable_budget', '1'), '1'); ?> />
                        Enable Budget Planner
                    </label>
                    <table class="form-table">
                        <tr>
                            <th>Tab Title</th>
                            <td><input type="text" name="mktcalc_budget_title" value="<?php echo esc_attr(get_option('mktcalc_budget_title', 'Budget Planner')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <tr>
                            <th>Results Title</th>
                            <td><input type="text" name="mktcalc_budget_results_title" value="<?php echo esc_attr(get_option('mktcalc_budget_results_title', 'Planning Results')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                        <tr>
                            <th>Input Field <?php echo $i; ?></th>
                            <td><input type="text" name="mktcalc_budget_field_<?php echo $i; ?>_label" value="<?php echo esc_attr(get_option('mktcalc_budget_field_' . $i . '_label')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php endfor; ?>
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                        <tr>
                            <th>Result <?php echo $i; ?> Label</th>
                            <td><input type="text" name="mktcalc_budget_result_<?php echo $i; ?>_label" value="<?php echo esc_attr(get_option('mktcalc_budget_result_' . $i . '_label')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php endfor; ?>
                    </table>
                    
                    <hr style="margin: 30px 0;">
                    
                    <!-- Funnel Calculator -->
                    <h2>📈 Funnel Calculator Labels</h2>
                    <label>
                        <input type="checkbox" name="mktcalc_enable_funnel" value="1" <?php checked(get_option('mktcalc_enable_funnel', '1'), '1'); ?> />
                        Enable Funnel Calculator
                    </label>
                    <table class="form-table">
                        <tr>
                            <th>Tab Title</th>
                            <td><input type="text" name="mktcalc_funnel_title" value="<?php echo esc_attr(get_option('mktcalc_funnel_title', 'Funnel Calculator')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <tr>
                            <th>Results Title</th>
                            <td><input type="text" name="mktcalc_funnel_results_title" value="<?php echo esc_attr(get_option('mktcalc_funnel_results_title', 'Funnel Analysis Results')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <tr>
                            <th>Input Field <?php echo $i; ?></th>
                            <td><input type="text" name="mktcalc_funnel_field_<?php echo $i; ?>_label" value="<?php echo esc_attr(get_option('mktcalc_funnel_field_' . $i . '_label')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php endfor; ?>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                        <tr>
                            <th>Result <?php echo $i; ?> Label</th>
                            <td><input type="text" name="mktcalc_funnel_result_<?php echo $i; ?>_label" value="<?php echo esc_attr(get_option('mktcalc_funnel_result_' . $i . '_label')); ?>" style="width: 300px;" /></td>
                        </tr>
                        <?php endfor; ?>
                    </table>
                    
                    <hr style="margin: 30px 0;">
                    
                    <!-- Button Text -->
                    <h2>🔘 Button Text</h2>
                    <table class="form-table">
                        <tr>
                            <th>Reset Button</th>
                            <td><input type="text" name="mktcalc_reset_button_text" value="<?php echo esc_attr(get_option('mktcalc_reset_button_text', '↻ Reset')); ?>" /></td>
                        </tr>
                        <tr>
                            <th>Copy Button</th>
                            <td><input type="text" name="mktcalc_copy_button_text" value="<?php echo esc_attr(get_option('mktcalc_copy_button_text', '📋 Copy Results')); ?>" /></td>
                        </tr>
                    </table>
                </div>
                
                <?php submit_button('💾 Save All Settings'); ?>
            </form>
            
            <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-top: 20px;">
                <h3>📝 Usage</h3>
                <p>Use this shortcode in any page or post:</p>
                <code style="background: white; padding: 10px; display: inline-block; border-radius: 4px;">[marketing_calculator]</code>
            </div>
        </div>
        <?php
    }
    
    public function inline_styles() {
        $primary = get_option('mktcalc_primary_color', '#5B8DEF');
        $secondary = get_option('mktcalc_secondary_color', '#f1f5f9');
        $text = get_option('mktcalc_text_color', '#0f172a');
        $success = get_option('mktcalc_success_color', '#10b981');
        $danger = get_option('mktcalc_danger_color', '#ef4444');
        $bg = get_option('mktcalc_background_color', '#ffffff');
        $font = get_option('mktcalc_font_family', '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif');
        $fontSize = get_option('mktcalc_font_size', '16px');
        $headingSize = get_option('mktcalc_heading_size', '22px');
        ?>
        <style>
        .marketing-calculator-wrapper {
            max-width: 1200px;
            margin: 30px auto;
            font-family: <?php echo esc_attr($font); ?>;
            font-size: <?php echo esc_attr($fontSize); ?>;
        }
        .calculator-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            background: <?php echo esc_attr($secondary); ?>;
            padding: 12px;
            border-radius: 10px;
        }
        .calculator-tab {
            padding: 14px 28px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            color: #64748b;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .calculator-tab.active {
            background: <?php echo esc_attr($bg); ?>;
            color: <?php echo esc_attr($primary); ?>;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .calculator-content {
            display: none;
        }
        .calculator-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .calculator-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 35px;
            background: <?php echo esc_attr($bg); ?>;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }
        .calculator-input-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .input-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .input-group label {
            font-size: 14px;
            font-weight: 600;
            color: <?php echo esc_attr($text); ?>;
        }
        .input-group input {
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: <?php echo esc_attr($fontSize); ?>;
            transition: all 0.2s;
            background: #fafbfc;
        }
        .input-group input:focus {
            outline: none;
            border-color: <?php echo esc_attr($primary); ?>;
            background: <?php echo esc_attr($bg); ?>;
            box-shadow: 0 0 0 3px <?php echo esc_attr($primary); ?>33;
        }
        .reset-btn {
            padding: 14px 24px;
            background: <?php echo esc_attr($bg); ?>;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            color: #64748b;
            transition: all 0.2s;
            margin-top: 10px;
        }
        .reset-btn:hover {
            background: <?php echo esc_attr($secondary); ?>;
        }
        .calculator-results-section {
            background: linear-gradient(135deg, #f8fafc 0%, <?php echo esc_attr($secondary); ?> 100%);
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .calculator-results-section h2 {
            font-size: <?php echo esc_attr($headingSize); ?>;
            font-weight: 700;
            margin: 0 0 28px 0;
            color: <?php echo esc_attr($text); ?>;
        }
        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 20px;
            background: <?php echo esc_attr($bg); ?>;
            border-radius: 8px;
            margin-bottom: 12px;
            transition: all 0.2s;
        }
        .result-item:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }
        .result-label {
            font-size: 15px;
            color: <?php echo esc_attr($primary); ?>;
            font-weight: 600;
        }
        .result-value {
            font-size: 22px;
            font-weight: 700;
            color: <?php echo esc_attr($text); ?>;
        }
        .result-value.blue {
            color: <?php echo esc_attr($primary); ?>;
        }
        .result-value.red {
            color: <?php echo esc_attr($danger); ?>;
        }
        .copy-btn {
            width: 100%;
            padding: 16px;
            background: <?php echo esc_attr($primary); ?>;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.2s;
        }
        .copy-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px <?php echo esc_attr($primary); ?>66;
        }
        @media (max-width: 768px) {
            .calculator-container {
                grid-template-columns: 1fr;
                padding: 25px;
            }
            .calculator-tabs {
                flex-direction: column;
            }
        }
        </style>
        <?php
    }
    
    public function inline_scripts() {
        ?>
        <script>
        (function() {
            if (typeof window.marketingCalcInit !== 'undefined') return;
            window.marketingCalcInit = true;
            
            document.addEventListener('DOMContentLoaded', function() {
                const wrapper = document.querySelector('.marketing-calculator-wrapper');
                if (!wrapper) return;
                
                const tabs = wrapper.querySelectorAll('.calculator-tab');
                const contents = wrapper.querySelectorAll('.calculator-content');
                
                tabs.forEach(function(tab, index) {
                    tab.addEventListener('click', function() {
                        tabs.forEach(function(t) { t.classList.remove('active'); });
                        contents.forEach(function(c) { c.classList.remove('active'); });
                        tab.classList.add('active');
                        contents[index].classList.add('active');
                    });
                });
                
                // ROI Calculator
                const roiInputs = {
                    adSpend: wrapper.querySelector('#roi-ad-spend'),
                    revenue: wrapper.querySelector('#roi-revenue'),
                    exchangeRate: wrapper.querySelector('#roi-exchange-rate'),
                    cogs: wrapper.querySelector('#roi-cogs'),
                    otherCosts: wrapper.querySelector('#roi-other-costs')
                };
                
                const roiResults = {
                    roas: wrapper.querySelector('#roi-roas'),
                    netProfit: wrapper.querySelector('#roi-net-profit'),
                    profitMargin: wrapper.querySelector('#roi-profit-margin'),
                    breakEven: wrapper.querySelector('#roi-break-even')
                };
                
                function calculateROI() {
                    const adSpend = parseFloat(roiInputs.adSpend.value) || 0;
                    const revenue = parseFloat(roiInputs.revenue.value) || 0;
                    const exchangeRate = parseFloat(roiInputs.exchangeRate.value) || 1;
                    const cogs = parseFloat(roiInputs.cogs.value) || 0;
                    const otherCosts = parseFloat(roiInputs.otherCosts.value) || 0;
                    
                    const revenueUSD = revenue / exchangeRate;
                    const totalCosts = adSpend + cogs + otherCosts;
                    const netProfit = revenueUSD - totalCosts;
                    const roas = adSpend > 0 ? revenueUSD / adSpend : 0;
                    const profitMargin = revenueUSD > 0 ? (netProfit / revenueUSD) * 100 : 0;
                    const breakEven = revenueUSD > 0 ? (totalCosts / revenueUSD) : 0;
                    
                    roiResults.roas.textContent = roas.toFixed(2) + 'x';
                    roiResults.netProfit.textContent = '৳' + netProfit.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    roiResults.profitMargin.textContent = profitMargin.toFixed(1) + '%';
                    roiResults.breakEven.textContent = breakEven.toFixed(2) + 'x';
                }
                
                Object.values(roiInputs).forEach(function(input) {
                    if (input) input.addEventListener('input', calculateROI);
                });
                
                // Budget Planner
                const budgetInputs = {
                    costPerOrder: wrapper.querySelector('#budget-cost-per-order'),
                    orderGoal: wrapper.querySelector('#budget-order-goal'),
                    conversionRate: wrapper.querySelector('#budget-conversion-rate'),
                    exchangeRate: wrapper.querySelector('#budget-exchange-rate')
                };
                
                const budgetResults = {
                    totalAdSpendUSD: wrapper.querySelector('#budget-total-usd'),
                    totalAdSpendBDT: wrapper.querySelector('#budget-total-bdt'),
                    trafficNeeded: wrapper.querySelector('#budget-traffic-needed')
                };
                
                function calculateBudget() {
                    const costPerOrder = parseFloat(budgetInputs.costPerOrder.value) || 0;
                    const orderGoal = parseFloat(budgetInputs.orderGoal.value) || 0;
                    const conversionRate = parseFloat(budgetInputs.conversionRate.value) || 0;
                    const exchangeRate = parseFloat(budgetInputs.exchangeRate.value) || 1;
                    
                    const totalAdSpendUSD = costPerOrder * orderGoal;
                    const totalAdSpendBDT = totalAdSpendUSD * exchangeRate;
                    const trafficNeeded = conversionRate > 0 ? (orderGoal / conversionRate) * 100 : 0;
                    
                    budgetResults.totalAdSpendUSD.textContent = '$' + totalAdSpendUSD.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    budgetResults.totalAdSpendBDT.textContent = '৳' + totalAdSpendBDT.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    budgetResults.trafficNeeded.textContent = trafficNeeded.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                }
                
                Object.values(budgetInputs).forEach(function(input) {
                    if (input) input.addEventListener('input', calculateBudget);
                });
                
                // Funnel Calculator
                const funnelInputs = {
                    impressions: wrapper.querySelector('#funnel-impressions'),
                    clicks: wrapper.querySelector('#funnel-clicks'),
                    atc: wrapper.querySelector('#funnel-atc'),
                    ic: wrapper.querySelector('#funnel-ic'),
                    purchases: wrapper.querySelector('#funnel-purchases')
                };
                
                const funnelResults = {
                    overallConversion: wrapper.querySelector('#funnel-overall'),
                    impressionToPurchase: wrapper.querySelector('#funnel-imp-purchase'),
                    ctr: wrapper.querySelector('#funnel-ctr'),
                    atcRate: wrapper.querySelector('#funnel-atc-rate'),
                    icRate: wrapper.querySelector('#funnel-ic-rate'),
                    purchaseRate: wrapper.querySelector('#funnel-purchase-rate')
                };
                
                function calculateFunnel() {
                    const impressions = parseFloat(funnelInputs.impressions.value) || 0;
                    const clicks = parseFloat(funnelInputs.clicks.value) || 0;
                    const atc = parseFloat(funnelInputs.atc.value) || 0;
                    const ic = parseFloat(funnelInputs.ic.value) || 0;
                    const purchases = parseFloat(funnelInputs.purchases.value) || 0;
                    
                    const overallConv = impressions > 0 ? (purchases / impressions * 100) : 0;
                    const impToPurch = impressions > 0 ? (purchases / impressions * 100) : 0;
                    const ctrValue = impressions > 0 ? (clicks / impressions * 100) : 0;
                    const atcRateValue = clicks > 0 ? (atc / clicks * 100) : 0;
                    const icRateValue = atc > 0 ? (ic / atc * 100) : 0;
                    const purchaseRateValue = ic > 0 ? (purchases / ic * 100) : 0;
                    
                    funnelResults.overallConversion.textContent = overallConv.toFixed(2) + '%';
                    funnelResults.impressionToPurchase.textContent = impToPurch.toFixed(2) + '%';
                    funnelResults.ctr.textContent = ctrValue.toFixed(2) + '%';
                    funnelResults.atcRate.textContent = atcRateValue.toFixed(2) + '%';
                    funnelResults.icRate.textContent = icRateValue.toFixed(2) + '%';
                    funnelResults.purchaseRate.textContent = purchaseRateValue.toFixed(2) + '%';
                }
                
                Object.values(funnelInputs).forEach(function(input) {
                    if (input) input.addEventListener('input', calculateFunnel);
                });
                
                // Reset buttons
                var resetBtns = wrapper.querySelectorAll('.reset-btn');
                resetBtns.forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        var section = btn.closest('.calculator-content');
                        var inputs = section.querySelectorAll('input[type="number"]');
                        inputs.forEach(function(input) { input.value = 0; });
                        if (section.querySelector('#roi-ad-spend')) calculateROI();
                        if (section.querySelector('#budget-cost-per-order')) calculateBudget();
                        if (section.querySelector('#funnel-impressions')) calculateFunnel();
                    });
                });
                
                // Copy buttons
                var copyBtns = wrapper.querySelectorAll('.copy-btn');
                copyBtns.forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        var section = btn.closest('.calculator-results-section');
                        var items = section.querySelectorAll('.result-item');
                        var text = section.querySelector('h2').textContent + ':\n';
                        items.forEach(function(item) {
                            var label = item.querySelector('.result-label').textContent;
                            var value = item.querySelector('.result-value').textContent;
                            text += label + ': ' + value + '\n';
                        });
                        
                        if (navigator.clipboard) {
                            navigator.clipboard.writeText(text).then(function() {
                                var original = btn.textContent;
                                btn.textContent = '✓ Copied!';
                                setTimeout(function() { btn.textContent = original; }, 2000);
                            });
                        }
                    });
                });
                
                calculateROI();
                calculateBudget();
                calculateFunnel();
            });
        })();
        </script>
        <?php
    }
    
    public function render_calculator() {
        $enable_roi = get_option('mktcalc_enable_roi', '1');
        $enable_budget = get_option('mktcalc_enable_budget', '1');
        $enable_funnel = get_option('mktcalc_enable_funnel', '1');
        
        ob_start();
        ?>
        <div class="marketing-calculator-wrapper">
            <div class="calculator-tabs">
                <?php if ($enable_roi): ?>
                <button class="calculator-tab active"><?php echo esc_html(get_option('mktcalc_roi_title', 'ROI Calculator')); ?></button>
                <?php endif; ?>
                <?php if ($enable_budget): ?>
                <button class="calculator-tab <?php echo !$enable_roi ? 'active' : ''; ?>"><?php echo esc_html(get_option('mktcalc_budget_title', 'Budget Planner')); ?></button>
                <?php endif; ?>
                <?php if ($enable_funnel): ?>
                <button class="calculator-tab <?php echo !$enable_roi && !$enable_budget ? 'active' : ''; ?>"><?php echo esc_html(get_option('mktcalc_funnel_title', 'Funnel Calculator')); ?></button>
                <?php endif; ?>
            </div>
            
            <?php if ($enable_roi): ?>
            <!-- ROI Calculator -->
            <div class="calculator-content active">
                <div class="calculator-container">
                    <div class="calculator-input-section">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div class="input-group">
                            <label><?php echo esc_html(get_option('mktcalc_roi_field_' . $i . '_label')); ?></label>
                            <input type="number" id="roi-<?php echo $i == 1 ? 'ad-spend' : ($i == 2 ? 'revenue' : ($i == 3 ? 'exchange-rate' : ($i == 4 ? 'cogs' : 'other-costs'))); ?>" value="<?php echo $i == 1 ? 1000 : ($i == 2 ? 500000 : ($i == 3 ? 110 : ($i == 4 ? 2000 : 500))); ?>" min="0">
                        </div>
                        <?php endfor; ?>
                        <button class="reset-btn"><?php echo esc_html(get_option('mktcalc_reset_button_text', '↻ Reset')); ?></button>
                    </div>
                    
                    <div class="calculator-results-section">
                        <h2><?php echo esc_html(get_option('mktcalc_roi_results_title', 'Results')); ?></h2>
                        <?php 
                        $roi_results = array('roi-roas', 'roi-net-profit', 'roi-profit-margin', 'roi-break-even');
                        $roi_classes = array('blue', 'blue', '', 'blue');
                        for ($i = 1; $i <= 4; $i++): 
                        ?>
                        <div class="result-item">
                            <span class="result-label"><?php echo esc_html(get_option('mktcalc_roi_result_' . $i . '_label')); ?></span>
                            <span class="result-value <?php echo $roi_classes[$i-1]; ?>" id="<?php echo $roi_results[$i-1]; ?>">-</span>
                        </div>
                        <?php endfor; ?>
                        <button class="copy-btn"><?php echo esc_html(get_option('mktcalc_copy_button_text', '📋 Copy Results')); ?></button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($enable_budget): ?>
            <!-- Budget Planner -->
            <div class="calculator-content <?php echo !$enable_roi ? 'active' : ''; ?>">
                <div class="calculator-container">
                    <div class="calculator-input-section">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="input-group">
                            <label><?php echo esc_html(get_option('mktcalc_budget_field_' . $i . '_label')); ?></label>
                            <input type="number" id="budget-<?php echo $i == 1 ? 'cost-per-order' : ($i == 2 ? 'order-goal' : ($i == 3 ? 'conversion-rate' : 'exchange-rate')); ?>" value="<?php echo $i == 1 ? 2 : ($i == 2 ? 5000 : ($i == 3 ? 2.5 : 120)); ?>" min="0" step="<?php echo $i == 1 || $i == 3 ? '0.01' : '1'; ?>">
                        </div>
                        <?php endfor; ?>
                        <button class="reset-btn"><?php echo esc_html(get_option('mktcalc_reset_button_text', '↻ Reset')); ?></button>
                    </div>
                    
                    <div class="calculator-results-section">
                        <h2><?php echo esc_html(get_option('mktcalc_budget_results_title', 'Planning Results')); ?></h2>
                        <?php 
                        $budget_results = array('budget-total-usd', 'budget-total-bdt', 'budget-traffic-needed');
                        $budget_classes = array('blue', 'blue', '');
                        for ($i = 1; $i <= 3; $i++): 
                        ?>
                        <div class="result-item">
                            <span class="result-label"><?php echo esc_html(get_option('mktcalc_budget_result_' . $i . '_label')); ?></span>
                            <span class="result-value <?php echo $budget_classes[$i-1]; ?>" id="<?php echo $budget_results[$i-1]; ?>">-</span>
                        </div>
                        <?php endfor; ?>
                        <button class="copy-btn"><?php echo esc_html(get_option('mktcalc_copy_button_text', '📋 Copy Results')); ?></button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($enable_funnel): ?>
            <!-- Funnel Calculator -->
            <div class="calculator-content <?php echo !$enable_roi && !$enable_budget ? 'active' : ''; ?>">
                <div class="calculator-container">
                    <div class="calculator-input-section">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div class="input-group">
                            <label><?php echo esc_html(get_option('mktcalc_funnel_field_' . $i . '_label')); ?></label>
                            <input type="number" id="funnel-<?php echo $i == 1 ? 'impressions' : ($i == 2 ? 'clicks' : ($i == 3 ? 'atc' : ($i == 4 ? 'ic' : 'purchases'))); ?>" value="<?php echo $i == 1 ? 342 : ($i == 2 ? 2000 : ($i == 3 ? 200 : ($i == 4 ? 80 : 20))); ?>" min="0">
                        </div>
                        <?php endfor; ?>
                        <button class="reset-btn"><?php echo esc_html(get_option('mktcalc_reset_button_text', '↻ Reset')); ?></button>
                    </div>
                    
                    <div class="calculator-results-section">
                        <h2><?php echo esc_html(get_option('mktcalc_funnel_results_title', 'Funnel Analysis Results')); ?></h2>
                        <?php 
                        $funnel_results = array('funnel-overall', 'funnel-imp-purchase', 'funnel-ctr', 'funnel-atc-rate', 'funnel-ic-rate', 'funnel-purchase-rate');
                        $funnel_classes = array('', '', 'blue', 'red', 'red', 'red');
                        for ($i = 1; $i <= 6; $i++): 
                        ?>
                        <div class="result-item">
                            <span class="result-label"><?php echo esc_html(get_option('mktcalc_funnel_result_' . $i . '_label')); ?></span>
                            <span class="result-value <?php echo $funnel_classes[$i-1]; ?>" id="<?php echo $funnel_results[$i-1]; ?>">-</span>
                        </div>
                        <?php endfor; ?>
                        <button class="copy-btn"><?php echo esc_html(get_option('mktcalc_copy_button_text', '📋 Copy Results')); ?></button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
}

new Marketing_Calculator_Customizable();