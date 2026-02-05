<form class="form-container" id="contactUploadForm"  action="" method="post" enctype="multipart/form-data">
	<div class="upload-files-container">
		<div class="drag-file-area">
			<span class="material-icons-outlined upload-icon"> <i class="fa fa-upload" aria-hidden="true"></i> </span>
			<h3 class="dynamic-message"> Drag & drop any file here </h3>
			<label class="label"> or <span class="browse-files"> <input type="file" class="default-file-input"/> <span class="browse-files-text">browse file</span> <span>from device</span> </span> </label>
		</div>
		<span class="cannot-upload-message"> <span class="material-icons-outlined"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></span> Please select a file first <span class="material-icons-outlined cancel-alert-button"><i class="fa fa-times" aria-hidden="true"></i></span> </span>
		<div class="file-block">
			<div class="file-info"> <span class="material-icons-outlined file-icon"><i class="fa fa-file" aria-hidden="true"></i> </span> <span class="file-name"> </span> | <span class="file-size">  </span> </div>
			<span class="material-icons remove-file-icon"><i class="fa fa-trash" aria-hidden="true"></i></span>
			<div class="progress-bar"> </div>
		</div>
		
		<div class="form-row upload_contact_groups">
			<div class="col-sm-12 col-xl-12"><h2 style="font-size: 20px;color: #333 !important;text-decoration: underline;">Groups</h2></div>
		<?php 
			$all_groups = $this->query_model->getByTable('bulk_sms_groups');
			if(!empty($all_groups)){
				foreach($all_groups as $group){
		?>
		
			<div class="col-sm-2 col-xl-2 single_box">
			  <input class="form-check-input" type="checkbox" name="contact_groups[]" value="<?php echo $group->id; ?>" id="flexCheckDefault_<?php echo $group->unique_id; ?>">
			  <label class="form-check-label" for="flexCheckDefault_<?php echo $group->unique_id; ?>">
				<?php echo $group->name; ?>
			  </label>
			</div>
			<?php } }  ?>
		</div>	
		<button type="button" class="upload-button"> Upload </button>
	</div>
</form>

<script>
	
var isAdvancedUpload = function() {
  var div = document.createElement('div');
  return (('draggable' in div) || ('ondragstart' in div && 'ondrop' in div)) && 'FormData' in window && 'FileReader' in window;
}();

let draggableFileArea = document.querySelector(".drag-file-area");
let browseFileText = document.querySelector(".browse-files");
let uploadIcon = document.querySelector(".upload-icon");
let dragDropText = document.querySelector(".dynamic-message");
let fileInput = document.querySelector(".default-file-input");
let cannotUploadMessage = document.querySelector(".cannot-upload-message");
let cancelAlertButton = document.querySelector(".cancel-alert-button");
let uploadedFile = document.querySelector(".file-block");
let fileName = document.querySelector(".file-name");
let fileSize = document.querySelector(".file-size");
let progressBar = document.querySelector(".progress-bar");
let removeFileButton = document.querySelector(".remove-file-icon");
let uploadButton = document.querySelector(".upload-button");
let fileFlag = 0;

fileInput.addEventListener("click", () => {
	fileInput.value = '';
	console.log('fileInput===>'+fileInput.value);
});

fileInput.addEventListener("change", e => {
	console.log(" > " + fileInput.value)
	uploadIcon.innerHTML = '<i class="fa fa-check-circle" aria-hidden="true"></i>';
	dragDropText.innerHTML = 'File Dropped Successfully!';
	document.querySelector(".label").innerHTML = 'drag & drop or <span class="browse-files"> <input type="file" class="default-file-input" name="upload_file" style=""/> <span class="browse-files-text" style="top: 0;"> browse file</span></span>';
	uploadButton.innerHTML = `Upload`;
	fileName.innerHTML = fileInput.files[0].name;
	fileSize.innerHTML = (fileInput.files[0].size/1024).toFixed(1) + " KB";
	uploadedFile.style.cssText = "display: flex;";
	progressBar.style.width = 0;
	fileFlag = 0;
});

uploadButton.addEventListener("click", () => {
  let isFileUploaded = fileInput.value;
  
  if (isFileUploaded != '') {
    if (fileFlag == 0) {
      fileFlag = 1;
      var width = 0;
      var id = setInterval(frame, 50);
      
      function frame() {
        if (width >= 390) {
          clearInterval(id);
          uploadButton.innerHTML = '<span class="material-icons-outlined upload-button-icon"> <i class="fa fa-check-circle" aria-hidden="true"></i> </span> Uploaded';
        } else {
          width += 5;
          progressBar.style.width = width + "px";
        }
      }
      
      // Create a new FormData object
      var formData = new FormData();
      formData.append('upload_file', fileInput.files[0]);
      formData.append('action', 'upload_contacts');
	  $('input[name="contact_groups[]"]:checked').each(function() {
		formData.append('contact_groups[]', $(this).val());
	});
      
      // Start the AJAX request to upload the file
      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'admin/bulk-sms/ajax-request', true); // Replace 'your-server-endpoint' with your actual server URL

      // Optional: show progress (if needed)
      xhr.upload.addEventListener('progress', function(event) {
        if (event.lengthComputable) {
          var percentComplete = (event.loaded / event.total) * 100;
          progressBar.style.width = percentComplete + '%';
		 // console.log(progressBar.style.width);
        }
      });
      
      xhr.onload = function() {
        if (xhr.status === 200) {
          // Handle success
		  
          console.log('File uploaded successfully');
          uploadButton.innerHTML = '<span class="material-icons-outlined upload-button-icon"> <i class="fa fa-check-circle" aria-hidden="true"></i> </span> Uploaded';
		  
		  var response = JSON.parse(xhr.responseText);
          
          if (response.res === 1) {
            // Hide the .myclass div if res === 1
				$('.custom-alert.success').show();
				$('.custom-alert.success').html('Successfully updated contact');
						
				
				setTimeout(function() {
					
						ajaxGetContacts();
						$('.custom-alert.success').hide();
						$('#uploadContactPopup').modal('hide');
						
				}, 6000);
				
				
          }
		  
        } else {
          // Handle error
          console.log('Upload failed: ' + xhr.statusText);
        }
      };

      // Optional: Handle error
      xhr.onerror = function() {
        console.error('An error occurred during the upload');
      };

      // Send the FormData with the file to the server
      xhr.send(formData);
    }
  } else {
    cannotUploadMessage.style.cssText = "display: flex; animation: fadeIn linear 1.5s;";
  }
});


cancelAlertButton.addEventListener("click", () => {
	cannotUploadMessage.style.cssText = "display: none;";
});

if(isAdvancedUpload) {
	["drag", "dragstart", "dragend", "dragover", "dragenter", "dragleave", "drop"].forEach( evt => 
		draggableFileArea.addEventListener(evt, e => {
			e.preventDefault();
			e.stopPropagation();
		})
	);

	["dragover", "dragenter"].forEach( evt => {
		draggableFileArea.addEventListener(evt, e => {
			e.preventDefault();
			e.stopPropagation();
			uploadIcon.innerHTML = '<i class="fa fa-download" aria-hidden="true"></i>';
			dragDropText.innerHTML = 'Drop your file here!';
		});
	});

	draggableFileArea.addEventListener("drop", e => {
		uploadIcon.innerHTML = '<i class="fa fa-check-circle" aria-hidden="true"></i>';
		dragDropText.innerHTML = 'File Dropped Successfully!';
		document.querySelector(".label").innerHTML = 'drag & drop or <span class="browse-files"> <input type="file" class="default-file-input"  name="upload_file"  accept=".csv, .xlsx, .xls" style=""/> <span class="browse-files-text" style="top: -23px; left: -20px;"> browse file</span> </span>';
		uploadButton.innerHTML = 'Upload';
		
		let files = e.dataTransfer.files;
		fileInput.files = files;
		console.log(files[0].name + " " + files[0].size);
		console.log(document.querySelector(".default-file-input").value);
		fileName.innerHTML = files[0].name;
		fileSize.innerHTML = (files[0].size/1024).toFixed(1) + " KB";
		uploadedFile.style.cssText = "display: flex;";
		progressBar.style.width = 0;
		fileFlag = 0;
	});
}

removeFileButton.addEventListener("click", () => { 
	uploadedFile.style.cssText = "display: none;";
	fileInput.value = '';
	uploadIcon.innerHTML = '<i class="fa fa-upload" aria-hidden="true"></i>';
	dragDropText.innerHTML = 'Drag & drop any file here';
	document.querySelector(".label").innerHTML = 'or <span class="browse-files"> <input type="file" class="default-file-input" accept=".csv, .xlsx, .xls" /> <span class="browse-files-text">browse file</span> <span>from device</span> </span>';
	uploadButton.innerHTML = 'Upload';
});
</script>