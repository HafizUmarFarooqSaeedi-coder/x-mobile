jQuery(document).ready(function ($) {
    // Navigation Logic
    $('.nav-links li').on('click', function () {
        $('.nav-links li').removeClass('active');
        $(this).addClass('active');

        var target = $(this).data('target');
        $('.app-section').removeClass('active-section');
        $('#' + target).addClass('active-section');
    });

    // Repair Form Submission
    $('#repair-form').on('submit', function (e) {
        e.preventDefault();

        var data = {
            action: 'save_repair_job',
            nonce: shop_x_ajax.nonce,
            customer: $('#r_customer').val(),
            model: $('#r_model').val(),
            fault: $('#r_fault').val(),
            cost: $('#r_cost').val(),
            advance: $('#r_advance').val(),
            technician: $('#r_technician').val(),
            status: $('#r_status').val()
        };

        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i> Saving...').prop('disabled', true);

        $.post(shop_x_ajax.ajax_url, data, function (response) {
            if (response.success) {
                alert(response.data);
                closeModal('add-repair-modal');
                $('#repair-form')[0].reset();
            } else {
                alert('An error occurred.');
            }
        }).fail(function () {
            alert('Request failed.');
        }).always(function () {
            $btn.html(originalText).prop('disabled', false);
        });
    });

    // Billing Form Submission
    $('#billing-form').on('submit', function (e) {
        e.preventDefault();

        var data = {
            action: 'process_sale',
            nonce: shop_x_ajax.nonce,
            customer: $('#b_customer').val(),
            total: $('#b_total').val(),
            discount: $('#b_discount').val(),
            tax: $('#b_tax').val()
        };

        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);

        $.post(shop_x_ajax.ajax_url, data, function (response) {
            if (response.success) {
                alert(response.data.message);
                // In a real scenario, we would trigger PDF download here
                $('#billing-form')[0].reset();
            } else {
                alert('An error occurred.');
            }
        }).fail(function () {
            alert('Request failed.');
        }).always(function () {
            $btn.html(originalText).prop('disabled', false);
        });
    });
});

// Global Modal Functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function (event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
