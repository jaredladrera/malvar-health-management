<!DOCTYPE html>
<html>
<head>
	<title>Drag and drop of image</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

	<script type="text/javascript" src="jquery-3.3.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div class="container">
		<h3 class="text-center text-primary">Drag and Drop image</h3>
		<center>
		<div class="file_drag_area">
			Drag and Drop here...
		</div>
		<div id="uploaded_file"></div>
	</center>
	</div>
</body>
</html>
<script>
	
	$(document).ready(function(){
		$('.file_drag_area').on('dragover', function(){
			$(this).addClass('file_drag_over');
			return false;
		});

		$('.file_drag_area').on('dragleave', function(){
			$(this).removeClass('file_drag_over');
		});

		$('.file_drag_area').on('drop', function(e){
			e.preventDefault();
			$(this).removeClass('file_drag_over');
			var formData = new FormData();
			var files_list = e.originalEvent.dataTransfer.files;
			// console.log(files_list);

			for(var i = 0; i < files_list.length; i++){
				formData.append('file[]', files_list[i]);
			}
			// console.log(formData);

			$.ajax({
				url: 'upload.php',
				method: 'post',
				data: formData,
				contentType: false,
				cache: false,
				processData: false,
				success: function(data){
					$('#uploaded_file').html(data);
				}
			});


		});

	});
</script>