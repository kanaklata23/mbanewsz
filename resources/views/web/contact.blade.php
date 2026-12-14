@include('web.common.header')
@php
    $phone = optional($contact_details)->phone ?? '+91-9152512355';
    $email = optional($contact_details)->email ?? 'info@mbanewsz.com';
    $address = optional($contact_details)->address ?? 'MBANewsz Media Limited S-59 Zoom Plaza, 2nd Floor, Gorai-1 Borivali West Mumbai 400092 MH';
@endphp
<main class="container inner">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / Contact Us</div>
  <section class="inner-heading">
    <div class="eyebrow">MBA NEWSZ / EXPLORE</div>
    <h1>Contact Us</h1>
  </section>
  <section class="section row g-4">
    <div class="col-md-5">
      <div class="side">
        <h2>Contact details</h2>
        <p><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></p>
        <p><a href="mailto:{{ $email }}">{{ $email }}</a></p>
        @if (!empty($address))
          <p>{{ $address }}</p>
        @endif
      </div>
    </div>
    <div class="col-md-7">
      <p>If you have any questions about the services we provide simply use the form below. We try and respond to all queries and comments.</p>
      <form action="{{ url('contact-form-submit') }}" method="post" class="side foam_section" id="contact-enquiry-form" data-ajax="1" novalidate>
        @csrf
        <label class="ajax-field">Name
          <input class="form-control" name="name" type="text" value="" required autocomplete="name"/>
          <span class="ajax-error"></span>
        </label>
        <label class="ajax-field">Your Email
          <input class="form-control" name="email" type="email" value="" required autocomplete="email"/>
          <span class="ajax-error"></span>
        </label>
        <label class="ajax-field">Phone
          <input class="form-control number" name="phone" type="tel" value="" required maxlength="10" minlength="10" inputmode="numeric" pattern="[0-9]{10}" autocomplete="tel"/>
          <span class="ajax-error"></span>
        </label>
        <label class="ajax-field">Message
          <textarea class="form-control" name="message" rows="5" required></textarea>
          <span class="ajax-error"></span>
        </label>
        <div class="comment-msg meta mt-2" role="status" aria-live="polite"></div>
        <button class="btn red" type="submit" id="contact-enquiry-submit">Submit</button>
      </form>
    </div>
  </section>
</main>
@include('web.common.footer')
<script>
    function showAjaxFieldErrors($form, errorArray) {
        $form.find('.ajax-error').html('');
        $form.find('.form-control').removeClass('is-invalid');
        if (!errorArray) {
            return;
        }
        Object.keys(errorArray).forEach(function(key) {
            var $field = $form.find('[name="' + key + '"]').first();
            if (!$field.length) {
                return;
            }
            var $wrap = $field.closest('.ajax-field');
            $wrap.find('.ajax-error').first().html(errorArray[key]);
            $field.addClass('is-invalid');
        });
    }

    $(document).ready(function() {
        var $form = $('#contact-enquiry-form');
        var $submit = $('#contact-enquiry-submit');

        $form.on('submit', function(e) {
            e.preventDefault();
            $submit.prop('disabled', true);
            showAjaxFieldErrors($form, null);
            $('.comment-msg').removeClass('text-success text-danger').html('');

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                success: function(res) {
                    if (res && res.status == 1) {
                        $('.comment-msg').addClass('text-success').css('color', 'green').html(res.msg || 'Submitted.');
                        $form[0].reset();
                    } else {
                        if (res && res.error_array && Object.keys(res.error_array).length) {
                            showAjaxFieldErrors($form, res.error_array);
                        } else {
                            $('.comment-msg').addClass('text-danger').css('color', 'red').html((res && res.error) ? res.error : 'Please check the form and try again.');
                        }
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong. Please try again.';
                    if (xhr.status === 419) {
                        msg = 'Session expired. Please refresh the page and submit again.';
                    }
                    $('.comment-msg').addClass('text-danger').css('color', 'red').html(msg);
                },
                complete: function() {
                    $submit.prop('disabled', false);
                }
            });
        });
    });
</script>
@include('web.common.end')
<style>
    .foam_section .ajax-field {
        display: block;
        margin-bottom: 1rem;
    }
    .foam_section .ajax-field .ajax-error {
        display: block;
        color: #c20723;
        font-size: 0.875rem;
        margin-top: 0.35rem;
        line-height: 1.35;
    }
    .foam_section .form-control.is-invalid {
        border-color: #c20723;
    }
</style>