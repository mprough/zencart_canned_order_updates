1.) Upload files Preserving Directory Structure
2.) Load Admin Module will self-install
3.) Modify YOUR_ADMIN/orders.php
    Below:
        <link rel="stylesheet" type="text/css" href="includes/cssjsmenuhover.css" media="all" id="hoverJS">
    Add:
        <script src="//code.jquery.com/jquery-1.11.0.min.js"></script>
        <script src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
        <script language="javascript" src="includes/javascript/canned_order_updates.js"></script>

    Above:
        <tr>
        <td class="main noprint"><br /><strong><?php echo TABLE_HEADING_COMMENTS; ?></strong></td>
        </tr>
    Add:
        <tr>
          <td>
            <?php
                // show canned update messages
                require(DIR_WS_MODULES . 'orders_canned_updates.php');
            ?>
          </td>
        </tr>

4.) To create your Canned Message, go to Tools-> Canned Order Updates Settings