<style>
    #uni_modal .modal-content>.modal-footer{
        display:none;
    }
</style>
<div class="container-fluid">
    <form action="" id="rate-review">
            <input name="package_id" type="hidden" value="<?php echo $_GET['id'] ?>" >
        <div class="form-group">
            <label for="" class="control-label">Rate</label>
            <div class="stars">
                   <input class="star star-1" id="star-1" type="radio" name="star" style="display: inline-block" <?php echo $rate == 1 ? "checked" : '' ?>/> <label style="display: none" class="star star-1" for="star-1"></label> 
							<input class="star star-2" id="star-2" type="radio" name="star" style="display: inline-block" <?php echo $rate == 2 ? "checked" : '' ?>/> <label style="display: none" class="star star-2" for="star-2"></label> 
							<input class="star star-3" id="star-3" type="radio" name="star" style="display: inline-block" <?php echo $rate == 3 ? "checked" : '' ?>/> <label style="display: none" class="star star-3" for="star-3"></label> 
							<input class="star star-4" id="star-4" type="radio" name="star" style="display: inline-block" <?php echo $rate == 4 ? "checked" : '' ?>/> <label style="display: none" class="star star-4" for="star-4"></label> 
							<input class="star star-5" id="star-5" type="radio" name="star" style="display: inline-block" <?php echo $rate == 5 ? "checked" : '' ?>/> <label style="display: none" class="star star-5" for="star-5"></label></div>
        </div>
        <div class="form-group">
            <label for="review" class="control-label">Feedback</label>
            <textarea name="review" id="review" cols="30" rows="10" class="form form-control summernote"></textarea>
        </div>

    </form>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Submit</button>
<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
</div>
<script>
   <textarea class="form-control" id="message" name="message" placeholder="Your Message *" required></textarea>
					</div>
				</div>
			</div>
			<div class="text-center"><button class="btn btn-primary btn-xl text-uppercase" id="submitButton" type="submit">Send Message</button></div>
		</form>
	</div>
</section>
<script>
$(function(){
	$('#contactForm').submit(function(e){
		e.preventDefault()
		$.ajax({
			url:_base_url_+"classes/Master.php?f=rate_review",
			method:"POST",
			data:$(this).serialize(),
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("an error occured",'error')
				end_loader()
			},
			success:function(resp){
				if(typeof resp == 'object' && resp.status == 'success'){
					alert_toast("Inquiry sent",'success')
					$('#contactForm').get(0).reset()
				}else{
					console.log(resp)
					alert_toast(" error occured",'error')
					end_loader()
				}
			}
		})
	})
})
        $('.summernote').summernote({
		        height: 200,
		        toolbar: [
		            [ 'style', [ 'style' ] ],
		            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
		            [ 'fontname', [ 'fontname' ] ],
		            [ 'fontsize', [ 'fontsize' ] ],
		            [ 'color', [ 'color' ] ],
		            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
		            [ 'table', [ 'table' ] ],
		            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
		        ]
		    })
    })
</script>