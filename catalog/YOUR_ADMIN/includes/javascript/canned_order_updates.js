function load_canned_message() {
    var messgageSelect = parseInt($('#canned_message_select').val());
    $.ajax({
        type: 'POST',
        url: 'canned_order_updates_ajax.php',
        dataType: "json",
        data: {cuID: messgageSelect},
        success: function (jsonData) {
            var cannedMessage = jsonData.cannedField;
            var orderStatus = JSON.stringify(cannedMessage.order_status).replace(/\"/g, "");
            var customerNotify = JSON.stringify(cannedMessage.customer_notify).replace(/\"/g, "");
            var orderComments = JSON.stringify(cannedMessage.update_text).replace(/\"/g, "");
            if (orderStatus !== 0) {
                $('select[name="status"]').val(orderStatus);
            }
            if (customerNotify !== 0) {
                $('input[name="notify"]').attr('checked', false);
                $('input[name="notify"][value="' + customerNotify + '"]').attr('checked', true);
            }
            $('textarea[name="comments"]').text(orderComments);
        }
    });
}

$(document).ready(function () {
    $("#canned_message_select").change(function () {
        $("#canned_message_select option[value='0']").remove();
        load_canned_message();
    });
});

