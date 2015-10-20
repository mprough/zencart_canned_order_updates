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
require('includes/application_top.php');
if (isset($_GET['cuID']) && $_GET['cuID'] != '') {
    $canned_id = zen_db_prepare_input((int) $_GET['cuID']);
}

  // prepare order-status pulldown list
  $orders_status_array = array();
  $orders_statuses[] = array('id' => '0', 'text' => TEXT_ORDER_STATUS_NO_CHANGE);
  $orders_status_array[0] = TEXT_ORDER_STATUS_NO_CHANGE;
  $orders_status = $db->Execute("select orders_status_id, orders_status_name
                                 from " . TABLE_ORDERS_STATUS . "
                                 where language_id = '" . (int)$_SESSION['languages_id'] . "' order by orders_status_id");
  while (!$orders_status->EOF) {
    $orders_statuses[] = array('id' => $orders_status->fields['orders_status_id'],
                               'text' => $orders_status->fields['orders_status_name'] . ' [' . $orders_status->fields['orders_status_id'] . ']');
    $orders_status_array[$orders_status->fields['orders_status_id']] = $orders_status->fields['orders_status_name'];
    $orders_status->MoveNext();
  }

  // prepare customer_notify pulldown list
  $notify_customer_array[] = array( 'id' => '1', 'text' => 'Email Customer');
  $notify_customer_array[] = array( 'id' => '0', 'text' => 'No Email');
  $notify_customer_array[] = array( 'id' => '-1', 'text' => 'Hidden');
  
  $notify_customers_text_array['1'] = 'Email Customer';
  $notify_customers_text_array['0'] = 'No Email';
  $notify_customers_text_array['-1'] = 'Hidden';
  
$input_fields_array = array(
    'canned_update_id' => 0,
    'message_name' => '',
    'order_status' => '',
    'customer_notify' => 1,
    'update_text' => '',
);

$action = zen_db_prepare_input($_GET['action']);
$name = zen_db_prepare_input($_POST['name']);
$order_status = zen_db_prepare_input($_POST['order_status']);
$customer_notify = zen_db_prepare_input($_POST['notify']);
$messgage_text = zen_db_prepare_input($_POST['message_text']);
$sql_data_array = array(
    'message_name' => $name,
    'order_status' => $order_status,
    'customer_notify' => $customer_notify,
    'update_text' => $messgage_text,
);
$form_action = 'add';



switch ($action) {
    case 'add':
        zen_db_perform(TABLE_CANNED_ORDER_UPDATES, $sql_data_array);
        break;
    case 'update':
        zen_db_perform(TABLE_CANNED_ORDER_UPDATES, $sql_data_array, 'update'," canned_update_id='".$canned_id."'");
        break;
    case 'edit':
        $edit_query = $db->Execute("SELECT * FROM " . TABLE_CANNED_ORDER_UPDATES . " WHERE canned_update_id='" . $canned_id . "'");
        $input_fields_array = array(
            'canned_update_id' => $edit_query->fields['canned_update_id'],
            'message_name' => $edit_query->fields['message_name'],
            'order_status' => $edit_query->fields['order_status'],
            'customer_notify' => $edit_query->fields['customer_notify'],
            'update_text' => $edit_query->fields['update_text'],
        );
        $form_action = 'update';
        break;
    case 'delete':
        if ($canned_id > 0) {
            $db->Execute("DELETE FROM " . TABLE_CANNED_ORDER_UPDATES . " WHERE canned_update_id='" . $canned_id . "'");
        }
        break;
    default:
}

$canned_messages = $db->Execute("SELECT * FROM " . TABLE_CANNED_ORDER_UPDATES);
?>
<!doctype html public "-//W3C//DTD HTML 4.01 Transitional//EN">
<html <?php echo HTML_PARAMS; ?>>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=<?php echo CHARSET; ?>">
        <title><?php echo TITLE; ?></title>
        <link rel="stylesheet" type="text/css" href="includes/stylesheet.css">
        <link rel="stylesheet" type="text/css" href="includes/cssjsmenuhover.css" media="all" id="hoverJS">
        <link rel="stylesheet" type="text/css" href="includes/admin_access.css" />
        <script language="javascript" src="includes/menu.js"></script>
        <script language="javascript" src="includes/general.js"></script>
        <script type="text/javascript">
            <!--
          function init() {
                cssjsmenu('navbar');
            }
            // -->
        </script>
    </head>
    <body onload="init()">
        <!-- header //-->
        <?php require(DIR_WS_INCLUDES . 'header.php'); ?>
        <!-- header_eof //-->

        <!-- body //-->
        <div style="padding-left: 90px;">
            <h1><?php echo HEADING_TITLE ?></h1>
            <table style="margin-left: 40px;">
                <tr>
                    <th align="center"><?php echo TABLE_HEADING_ORDER_UPDATES_ID; ?></th>
                    <th align="center"><?php echo TABLE_HEADING_ORDER_UPDATES_NAME; ?></th>
                    <th align="center"><?php echo TABLE_HEADING_ORDER_UPDATES_NEW_STATUS; ?></th>
                    <th align="center"><?php echo TABLE_HEADING_ORDER_UPDATES_NOTIFY_CUSTOMER; ?></th>
                    <th align="center"><?php echo TABLE_HEADING_ORDER_UPDATES_TEXT; ?></th>
                    <th align="right"><?php echo TABLE_HEADING_ORDER_UPDATES_ACTION; ?></th>
                </tr>
                <?php
                while (!$canned_messages->EOF) {
                    ?>
                    <tr>
                        <td width="5%" align="center"><?php echo $canned_messages->fields['canned_update_id'] ?></td>
                        <td width="15%" align="center"><?php echo $canned_messages->fields['message_name'] ?></td>
                        <td width="10%" align="center"><?php echo $orders_status_array[$canned_messages->fields['order_status']] ?></td>
                        <td width="10%"><?php echo $notify_customers_text_array[$canned_messages->fields['customer_notify']] ?></td>
                        <td width="50%" align="center"><?php echo $canned_messages->fields['update_text'] ?></td>
                        <td width="10%" align="right"><?php echo '<a href="' . zen_href_link(FILENAME_CANNED_ORDER_UPDATES, 'cuID=' . $canned_messages->fields['canned_update_id'] . '&action=edit') . '">' . zen_image(DIR_WS_IMAGES . 'icon_edit.gif', ICON_EDIT) . '</a>' ?>
                            <?php echo '<a href="' . zen_href_link(FILENAME_CANNED_ORDER_UPDATES, 'cuID=' . $canned_messages->fields['canned_update_id'] . '&action=delete') . '">' . zen_image(DIR_WS_IMAGES . 'icon_delete.gif', ICON_DELETE) . '</a>' ?>
                        </td>
                    </tr>
                    <?php
                    $canned_messages->MoveNext();
                }
                ?>

            </table>
            <br/>
            <hr>
            <br/>
            <?php
            echo zen_draw_form('canned_message_form', FILENAME_CANNED_ORDER_UPDATES,'action='.$form_action.'&cuID='.$input_fields_array['canned_update_id'])
            ?>
<table border="0" cellspacing="0" cellpadding="2" class="noprint">
          <tr>
            <td>
                <table border="0" cellspacing="0" cellpadding="2">
                    <tr>
                        <td class="main">
                            <strong><?php echo ENTRY_CANNED_MESSAGE_NAME; ?></strong><?php echo zen_draw_input_field('name',$input_fields_array['message_name']); ?>
                        </td>
                    </tr>
              <tr>
                <td class="main"><strong><?php echo ENTRY_ORDER_STATUS; ?></strong> <?php echo zen_draw_pull_down_menu('order_status', $orders_statuses, $input_fields_array['order_status']); ?></td>
              </tr>
              <tr>
                <td class="main"><strong><?php echo ENTRY_NOTIFY_CUSTOMER; ?></strong> <?php echo zen_draw_pull_down_menu('notify', $notify_customer_array, $input_fields_array['customer_notify']); ?></td>
              </tr>
              <tr>
                <td class="main"><strong><?php echo ENTRY_MESSAGE_TEXT; ?></strong> <?php echo zen_draw_textarea_field('message_text', true, 80, 5, $input_fields_array['update_text']); ?></td>
              </tr>
              <tr><td><br /></td></tr>
            </table></td>
          </tr>
          <tr>
            <td><?php echo zen_image_submit('button_submit.gif', IMAGE_SUBMIT); ?></td>
          </tr>
        </table>
        </form>
        </div>
        <!-- body_eof //-->

        <!-- footer //-->
        <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
        <!-- footer_eof //-->
        <br>
    </body>
</html>
<?php require(DIR_WS_INCLUDES . 'application_bottom.php'); ?>
