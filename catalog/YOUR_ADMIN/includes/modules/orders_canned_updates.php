<?php
/*
 * 
 * @package admin
 * @copyright Copyright 2003-2015 ZenCart.Codes a Pro-Webs Company
 * @copyright Copyright 2003-2015 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * 
 */

if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}
$canned_mesage_array[] = array(
    'id' => 0,
    'text' => 'Select a Canned Message',
);
$canned_messages = $db->Execute("SELECT * FROM " . TABLE_CANNED_ORDER_UPDATES);
while(!$canned_messages->EOF){
    $canned_mesage_array[] = array(
        'id' => $canned_messages->fields['canned_update_id'],
        'text' => $canned_messages->fields['message_name'],
        );
    $canned_messages->MoveNext();
}

echo TEXT_CANNED_MESSAGES.zen_draw_pull_down_menu('canned_messages', $canned_mesage_array, '','id="canned_message_select"');