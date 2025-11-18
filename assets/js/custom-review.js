jQuery(document).ready(function($) {
    $('#ctp-review-form').on('submit', function(e) {
        e.preventDefault();
        console.log('Form submitted'); // Log form submission
        var formData = new FormData(this);
        
        $.ajax({
            url: ctp_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log('AJAX Response:', response); // Log response
                if (response.success) {
                    console.log('Success: Showing confirmation message');
                    $('#ctp-review-form').hide(); // Hide the form
                    $('#ctp-form-message')
                        .text(response.data.message)
                        .css({'color': 'green', 'display': 'block', 'visibility': 'visible'})
                        .addClass('visible')
                        .show(); // Explicitly show the message
                } else {
                    console.log('Error: Showing error message');
                    $('#ctp-form-message')
                        .text(response.data.message || 'Error submitting review.')
                        .css({'color': 'red', 'display': 'block', 'visibility': 'visible'})
                        .addClass('visible')
                        .show();
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', status, error, xhr.responseText);
                $('#ctp-form-message')
                    .text('Error submitting review: ' + error)
                    .css({'color': 'red', 'display': 'block', 'visibility': 'visible'})
                    .addClass('visible')
                    .show();
            }
        });
    });

    // Star rating interaction
    $('.ctp-star-rating-input label').on('click', function() {
        console.log('Star clicked:', $(this).prev('input').val());
        var $input = $(this).prev('input');
        $input.prop('checked', true);
        $('.ctp-star-rating-input label').css('color', '#ddd');
        $(this).css('color', '#f4d03f');
        $(this).prevAll('label').css('color', '#f4d03f');
    });

    // Initialize Slick Slider
    $('.ctp-review-slider').slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        dots: false,
        prevArrow: false,
        nextArrow: false,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});