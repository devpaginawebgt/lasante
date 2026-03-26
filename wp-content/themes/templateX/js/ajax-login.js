(function($) {
	$(document).on('submit','#login-form', function(e){
		e.preventDefault();
		var form={
			_wpnoncekey: 	$('#_wpnonce').val(), 
			action: 		'a_login_panel',
			id_post: 		atulado_obj.info_post,
			user: 			$('#inputEmail').val(),
			pass: 			$('#inputPassword').val()
		};
		$.post(atulado_obj.ajax_url,form).always(function(data){
			if(data.status==2){
				location.href=atulado_obj.page_redirect;
			}else if(data.status==3){
				location.href=data.url_redirect;
			}else{
				alert(data.mensaje);
			}
		});
	})
})(jQuery);
