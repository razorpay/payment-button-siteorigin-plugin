<?php

use Razorpay\Api\Api;
use Razorpay\Api\Errors;
use Razorpay\PaymentButtonSiteOrigin\Errors as BtnErrors;

/**
 * Class RZP_Button_Action_SiteOrigin
 */
class RZP_Button_Action_SiteOrigin
{
    public function __construct()
    {
        $this->razorpay = new RZP_Payment_Button_SiteOrigin_Loader();

        $this->api = $this->razorpay->get_razorpay_api_instance();
    }

    /**
     * Updates the button status
    **/
    function process()
    {
        // State-changing endpoint: require both a valid nonce and the
        // capability the plugin's own admin pages require.
        check_admin_referer('rzp_btn_siteorigin_action');

        if (!current_user_can('manage_options'))
        {
            wp_die('You do not have permission to perform this action.', 403);
        }

        $btn_id = isset($_POST['btn_id']) ? sanitize_text_field($_POST['btn_id']) : '';
        $action = isset($_POST['btn_action']) ? sanitize_text_field($_POST['btn_action']) : '';
        $paged = isset($_POST['paged']) ? absint($_POST['paged']) : 1;
        $type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';

        // The action selects an SDK method by name, so it must be an explicit
        // allowlist rather than any public method on PaymentPage.
        if (!in_array($action, array('activate', 'deactivate'), true))
        {
            wp_die('Invalid button action.', 400);
        }

        if (!rzp_is_valid_button_id($btn_id))
        {
            wp_die('Invalid payment button identifier.', 400);
        }

        if (!in_array($type, array('payment', 'subscription'), true))
        {
            $type = 'payment';
        }

        $page_url = admin_url('admin.php?page=rzp_button_view_siteorigin&btn=' . rawurlencode($btn_id) . '&type=' . $type . '&paged=' . $paged);

        try
        {
            $this->api->paymentPage->$action($btn_id);
        }
        catch (Exception $e)
        {
            $message = $e->getMessage();

            throw new Errors\Error(
                $message,
                BtnErrors\Payment_Button_SiteOrigin_Error_Code::API_PAYMENT_BUTTON_ACTION_FAILED,
                400
            );
        }
        wp_redirect($page_url);
    }
}
