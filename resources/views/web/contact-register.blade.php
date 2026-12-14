@include('web.common.header')
<main class="container inner join-page">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / Join Us</div>
  <section class="inner-heading text-center">
    <div class="eyebrow">JOIN US / REGISTRATION</div>
    <h1>Join MBA NEWZ</h1>
    <p>Journalists, reporters, photographers and contributors: your voice matters. Register now.</p>
  </section>
  <section class="section row g-4">
    <div class="col-lg-9 mx-auto">
      <div class="join-form">
        <h2>Register with MBA NEWZ</h2>
        <p>Please complete the registration form below.</p>
        <form class="join-registration-form" action="{{ url('contact-register-submit') }}" method="post" id="join-registration-form" data-ajax="1" novalidate>
          @csrf
          <div class="row g-3">
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-full_name">Full Name *</label>
              <input class="form-control" id="join-full_name" name="full_name" required type="text" autocomplete="name"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-email">Email Address *</label>
              <input class="form-control" id="join-email" name="email" required type="email" autocomplete="email"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-phone">Mobile Number *</label>
              <input class="form-control" id="join-phone" name="phone" required type="tel" maxlength="10" minlength="10" inputmode="numeric" pattern="[0-9]{10}" autocomplete="tel"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-city">City *</label>
              <input class="form-control" id="join-city" name="city" required type="text"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-state">State</label>
              <input class="form-control" id="join-state" name="state" type="text"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-organisation">Current Organisation</label>
              <input class="form-control" id="join-organisation" name="organisation" type="text"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-experience">Years of Experience</label>
              <input class="form-control" id="join-experience" min="0" name="experience" type="number"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-md-6 ajax-field">
              <label class="form-label" for="join-portfolio">Portfolio / Website URL</label>
              <input class="form-control" id="join-portfolio" name="portfolio" type="url" placeholder="https://"/>
              <div class="ajax-error"></div>
            </div>
            <div class="col-12 ajax-field">
              <label class="form-label" for="join-role">Interested in joining as *</label>
              <select class="form-select" id="join-role" name="role" required>
                <option value="">Select your role</option>
                <option value="Journalist">Journalist</option>
                <option value="Reporter">Reporter</option>
                <option value="Photographer">Photographer</option>
                <option value="Videographer">Videographer</option>
                <option value="Writer / Contributor">Writer / Contributor</option>
                <option value="Other">Other</option>
              </select>
              <div class="ajax-error"></div>
            </div>
            <div class="col-12 ajax-field">
              <label class="form-label" for="join-message">Tell us about yourself *</label>
              <textarea class="form-control" id="join-message" name="message" required rows="5"></textarea>
              <div class="ajax-error"></div>
            </div>
            <div class="col-12 ajax-field">
              <div class="form-check">
                <input class="form-check-input" id="join-consent" name="consent" required type="checkbox" value="yes"/>
                <label class="form-check-label" for="join-consent">I agree to the <a href="{{ url('privacy-policy') }}">Privacy Policy</a> and consent to being contacted about my registration.</label>
              </div>
              <div class="ajax-error"></div>
            </div>
            <div class="col-12">
              <div class="register-msg meta mt-2" role="status" aria-live="polite"></div>
              <button class="btn red" type="submit" id="join-registration-submit">Submit Registration ↗</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>
@include('web.common.footer')
<script>
    function showAjaxFieldErrors($form, errorArray) {
        $form.find('.ajax-error').html('');
        $form.find('.form-control, .form-select, .form-check-input').removeClass('is-invalid');
        if (!errorArray) {
            return;
        }
        Object.keys(errorArray).forEach(function(key) {
            var $field = $form.find('[name="' + key + '"]').first();
            if (!$field.length) {
                return;
            }
            var $wrap = $field.closest('.ajax-field');
            if (!$wrap.length) {
                $wrap = $field.closest('label');
            }
            $wrap.find('.ajax-error').first().html(errorArray[key]);
            $field.addClass('is-invalid');
        });
    }

    $(document).ready(function() {
        var $form = $('#join-registration-form');
        var $submit = $('#join-registration-submit');

        $form.on('submit', function(e) {
            e.preventDefault();
            $submit.prop('disabled', true);
            showAjaxFieldErrors($form, null);
            $('.register-msg').removeClass('text-success text-danger').html('');

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                success: function(res) {
                    if (res && res.status == 1) {
                        $('.register-msg').css('color', 'green').html(res.msg || 'Submitted.');
                        $form[0].reset();
                    } else {
                        if (res && res.error_array && Object.keys(res.error_array).length) {
                            showAjaxFieldErrors($form, res.error_array);
                        } else {
                            $('.register-msg').css('color', 'red').html((res && res.error) ? res.error : 'Please check the form and try again.');
                        }
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong. Please try again.';
                    if (xhr.status === 419) {
                        msg = 'Session expired. Please refresh the page and submit again.';
                    }
                    $('.register-msg').css('color', 'red').html(msg);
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
    .join-page .ajax-field .ajax-error {
        display: block;
        color: #c20723;
        font-size: 0.875rem;
        margin-top: 0.35rem;
        line-height: 1.35;
    }
    .join-page .form-control.is-invalid,
    .join-page .form-select.is-invalid {
        border-color: #c20723;
    }
</style>