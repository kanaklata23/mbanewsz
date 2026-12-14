function processAjaxResponse(res, time = 1500, el = undefined){
	var status = false;
	if(res['status'] == 1){
		if(el){
			$(el).find('.ajax-msg').html('<div class="alert alert-success" role="alert"><div class="alert-heading">'+res['msg']+'</div></div>');
		}else{
			$('.ajax-msg').html('<div class="alert alert-success" role="alert"><div class="alert-heading">'+res['msg']+'</div></div>');
		}
		if(res['redirect_url']){
			setTimeout(function(){
				window.location.href = res['redirect_url'];
			}, time);
		}
		status = true;
	}else if(res['status'] == 0){
		if(res['error'] && res['error'] != ''){
			if(el){
				$(el).find('.ajax-msg').html('<div class="alert alert-danger" role="alert"><span>'+res['error']+'</span></div>');
			} else{
				$('.ajax-msg').html('<div class="alert alert-danger" role="alert"><span>'+res['error']+'</span></div>');
			}
		}else if(res['error_array']){
			Object.keys(res['error_array']).map(function(key){
				$('[name="'+key+'"]').closest('.ajax-field').find('.ajax-error').html(res['error_array'][key]);
			});
		}
	}
	$('html, body').animate({
        scrollTop: 0
    }, 500);
    return status;
}

function clearAjaxErrors(el){
	if(el){
		$(el).find('.ajax-error').html('');
		$(el).find('.ajax-msg').html('');
	}else{
		$('.ajax-error').html('');
		$('.ajax-msg').html('');
	}
}

function fillAjaxForm(data){
	Object.keys(data).map(function(key){
		$('#ajax-form').find('[name="'+key+'"]').val(data[key]);
	});
}

function uploadFile(el, url){
	var form_data = new FormData();
	var totalfiles = el.files.length;
	for (var index = 0; index < totalfiles; index++) {
      	form_data.append("files[]", el.files[index]);
   	}

   	$.ajax({
	    url: url, 
	    type: 'POST',
	    data: form_data,
	    dataType: 'json',
	    cache: false,
	    contentType: false,
	    processData: false,
	    xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                	var percent = Math.round((evt.loaded / evt.total) * 100);
                	$(el).closest('.ajax-field').find('.ajax-error').html('<p style="color:green;">Upload progress : '+percent+'%');
                	if(percent == 100){
                		$(el).closest('.ajax-field').find('.ajax-error').html('');
                	}
                }
            }, false);
            return xhr;
        },
	    success: function (response) {

	    }
   });
}

function show_loader(){
	$('#custom-loader').css('display', 'flex');
}

function hide_loader(){
	$('#custom-loader').css('display', 'none');
}