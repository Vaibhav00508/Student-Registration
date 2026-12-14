
$(document).ready(function () {

    const $form = $('#registrationForm');
    const $message = $('#message');
    const $submitBtn = $('#submitBtn');

    // Set today's date as the maximum date of birth
    const today = new Date();
    const localToday = new Date(
        today.getTime() - today.getTimezoneOffset() * 60000
    ).toISOString().split('T')[0];

    $('#dob').attr('max', localToday);

    // Allow only 10 digits in phone number
    $('#phone').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    // Display error message
    function showError(message) {
        $message.removeClass('success')
                .addClass('error')
                .text(message);
    }

    // Form submission
    $form.on('submit', function (event) {

        event.preventDefault();

        $message.removeClass('error success').text('');

        const phone = $('#phone').val().trim();

        if (phone.length !== 10) {
            showError('Phone number must contain exactly 10 digits.');
            $('#phone').trigger('focus');
            return;
        }

        // Browser validation
        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }

        $submitBtn.prop('disabled', true)
                  .text('Submitting...');

        // AJAX request
        $.ajax({
            url: 'submit.php',
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json'

        })

        .done(function (response) {

            if (!response.success) {
                showError(response.message || 'Unable to submit application.');
                return;
            }

            // Display submitted details
            const $details = $('#submittedDetails').empty();

            $.each(response.data, function (label, value) {

                const isWide = label === 'Address';

                const $item = $('<div>')
                    .addClass('detail-item' + (isWide ? ' wide' : ''));

                $('<span>')
                    .addClass('detail-label')
                    .text(label)
                    .appendTo($item);

                $('<div>')
                    .addClass('detail-value')
                    .text(value)
                    .appendTo($item);

                $details.append($item);
            });

            // Show result section
            $('#resultCard').prop('hidden', false);

            $('#resultCard')[0].scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

            // Reset the form
            $form[0].reset();

        })

        .fail(function (xhr) {

            const response = xhr.responseJSON;

            showError(
                response && response.message
                    ? response.message
                    : 'Server error. Please try again.'
            );

        })

        .always(function () {

            $submitBtn.prop('disabled', false)
                .html('Submit application <span aria-hidden="true">→</span>');

        });

    });

    // PRINT REGISTRATION
    $('#printRegistration').on('click', function () {
        window.print();
    });

    // REGISTER ANOTHER STUDENT
    $('#newRegistration').on('click', function () {

        $('#resultCard').prop('hidden', true);

        $message.removeClass('error success').text('');

        $('#full_name').trigger('focus');

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    });

});
