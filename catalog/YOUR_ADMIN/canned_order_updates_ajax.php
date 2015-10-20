<?php
/**
 *  ajax_canned_order_updates.php
 *
 * @package
 * @copyright Copyright 2003-2012 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version GIT: $Id: Author: bislewl  8/4/2015 1:58 PM Modified in swimming_pool
 */

require('includes/application_top.php');

$canned_id = zen_db_prepare_input($_POST['cuID']);

$edit_query = $db->Execute("SELECT * FROM " . TABLE_CANNED_ORDER_UPDATES . " WHERE canned_update_id='" . $canned_id . "'");
        $canned_fields_array = array(
            'canned_update_id' => $edit_query->fields['canned_update_id'],
            'message_name' => $edit_query->fields['message_name'],
            'order_status' => $edit_query->fields['order_status'],
            'customer_notify' => $edit_query->fields['customer_notify'],
            'update_text' => $edit_query->fields['update_text'],
        );

header('Content-Type: application/json; charset=utf-8');
$json_output_array = array('cannedField' => $canned_fields_array);
$json_out = json_encode($json_output_array);
echo $json_out;