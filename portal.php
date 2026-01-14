
<style>
	header.masthead{
		background-image: url('<?php echo validate_image($_settings->info('cover')) ?>') !important;
	}
	header.masthead .container{
		background:#0000006b;
	}
</style>
<!-- Masthead-->
<header class="masthead">
	<div class="container">
		<div class="masthead-subheading">Welcome To Our Graduation Project</div>
		<div class="masthead-heading text-uppercase">Explore our site </div>
		<a class="btn btn-primary btn-xl text-uppercase" href="#home">View Tours</a>
	    <a class="btn btn-warning btn-xl text-uppercase" href="#bookedPackages">Report</a>
  
	</div>
</header>
<!-- Services-->
<section class="page-section bg-dark" id="home" >
	<div class="container">
		<h2 class="text-center">Tour Packages</h2>
	<div class="d-flex w-100 justify-content-center">
		<hr class="border-warning" style="border:3px solid" width="15%">
	</div>
	<div class="row">
		<?php
		$packages = $conn->query("SELECT * FROM `packages` order by rand() limit 3");
			while($row = $packages->fetch_assoc() ):
				$cover='';
				if(is_dir(base_app.'uploads/package_'.$row['id'])){
					$img = scandir(base_app.'uploads/package_'.$row['id']);
					$k = array_search('.',$img);
					if($k !== false)
						unset($img[$k]);
					$k = array_search('..',$img);
					if($k !== false)
						unset($img[$k]);
					$cover = isset($img[2]) ? 'uploads/package_'.$row['id'].'/'.$img[2] : "";
				}
				$row['description'] = strip_tags(stripslashes(html_entity_decode($row['description'])));

				$review = $conn->query("SELECT * FROM `rate_review` where package_id='{$row['id']}'");
				$review_count =$review->num_rows;
				$rate = 0;
				while($r= $review->fetch_assoc()){
					$rate += $r['rate'];
				}
				if($rate > 0 && $review_count > 0)
				$rate = number_format($rate/$review_count,0,"");
		?>
			<div class="col-md-4 p-4 ">
				<div class="card w-100 rounded-0">
					<img class="card-img-top" src="<?php echo validate_image($cover) ?>" alt="<?php echo $row['title'] ?>" height="200rem" style="object-fit:cover">
					<div class="card-body">
					<h5 class="card-title truncate-1 w-100"><?php echo $row['title'] ?></h5><br>
					<div class=" w-100 d-flex justify-content-start">
						<div class="stars stars-small">
						    <input class="star star-1" id="star-1" type="radio" name="star" style="display: inline-block" <?php echo $rate == 1 ? "checked" : '' ?>/> <label style="display: none" class="star star-1" for="star-1"></label> 
							<input class="star star-2" id="star-2" type="radio" name="star" style="display: inline-block" <?php echo $rate == 2 ? "checked" : '' ?>/> <label style="display: none" class="star star-2" for="star-2"></label> 
							<input class="star star-3" id="star-3" type="radio" name="star" style="display: inline-block" <?php echo $rate == 3 ? "checked" : '' ?>/> <label style="display: none" class="star star-3" for="star-3"></label> 
							<input class="star star-4" id="star-4" type="radio" name="star" style="display: inline-block" <?php echo $rate == 4 ? "checked" : '' ?>/> <label style="display: none" class="star star-4" for="star-4"></label> 
							<input class="star star-5" id="star-5" type="radio" name="star" style="display: inline-block" <?php echo $rate == 5 ? "checked" : '' ?>/> <label style="display: none" class="star star-5" for="star-5"></label>						</div>
                    </div>
    				<p class="card-text truncate"><?php echo $row['description'] ?></p>
					<div class="w-100 d-flex justify-content-end">
						<a href="./?page=view_package&id=<?php echo md5($row['id']) ?>" class="btn btn-sm btn-flat btn-warning">View Package <i class="fa fa-arrow-right"></i></a>
					</div>
					</div>
				</div>
			</div>
		<?php endwhile; ?>
	</div>
	<div class="d-flex w-100 justify-content-end">
		<a href="./?page=packages" class="btn btn-flat btn-warning mr-4">Explore Package <i class="fa fa-arrow-right"></i></a>
	</div>
	</div>
	</section>
	<section class="page-section" id="about">
	<div class="container">
		<div class="text-center">
			<h2 class="section-heading text-uppercase">About Us</h2>
		</div>
		<div>
			<div class="card w-100">
				<div class="card-body">
					<?php echo file_get_contents(base_app.'about.html') ?>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Contact-->
<section class="page-section" id="contact">
	<div class="container">
		<div class="text-center">
			<h2 class="section-heading text-uppercase">Contact Us</h2>
			<h3 class="section-subheading text-muted">Send us a message for inquiries.</h3>
		</div>
		<!-- * * * * * * * * * * * * * * *-->
		<!-- * * SB Forms Contact Form * *-->
		<!-- * * * * * * * * * * * * * * *-->
		<!-- This form is pre-integrated with SB Forms.-->
		<!-- To make this form functional, sign up at-->
		<!-- https://startbootstrap.com/solution/contact-forms-->
		<!-- to get an API token!-->
		<form id="contactForm" >
			<div class="row align-items-stretch mb-5">
				<div class="col-md-6">
					<div class="form-group">
						<!-- Name input-->
						<input class="form-control" id="name" name="name" type="text" placeholder="Your Name *" required />
					</div>
					<div class="form-group">
						<!-- Email address input-->
						<input class="form-control" id="email" name="email" type="email" placeholder="Your Email *" data-sb-validations="required,email" />
					</div>
					<div class="form-group mb-md-0">
						<input class="form-control" id="subject" name="subject" type="subject" placeholder="Subject *" required />
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group form-group-textarea mb-md-0">
						<!-- Message input-->
						<textarea class="form-control" id="message" name="message" placeholder="Your Message *" required></textarea>
					</div>
				</div>
			</div>
			<div class="text-center"><button class="btn btn-primary btn-xl text-uppercase" id="submitButton" type="submit">Send Message</button></div>
		</form>
	</div>
</section>
<section class="page-section" id="bookedPackages">
    <div class="container">
        <div class="w-100 justify-content-between d-flex">
            <h4><b>Booked Packages</b></h4>
			<a class="btn btn-warning btn-xl text-uppercase" href="#bookedPackages" onclick="reportPackages()">Report</a>



        </div>
        <hr class="border-warning">
        <table class="table table-stripped text-dark" id="bookedPackagesTable">
            <colgroup>
                <col width="25%">
                <col width="25%">
                <col width="25%">
            </colgroup>
            <thead>
                <tr>
                    <th>Package</th>
                    <th>Booking Date</th>
                    <th>Number of People</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $qry = $conn->query("SELECT p.title AS package, date(b.date_created) AS booking_date, COUNT(b.id) AS people_count 
                    FROM book_list b 
                    INNER JOIN `packages` p ON p.id = b.package_id 
                    WHERE b.user_id ='".$_settings->userdata('id')."' 
                    GROUP BY b.package_id, date(b.date_created) 
                    ORDER BY date(b.date_created) DESC");

                while($row = $qry->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $row['package'] ?></td>
                        <td><?php echo $row['booking_date'] ?></td>
                        <td><?php echo $row['people_count'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<script>
   /*function reloadPage() {
        location.reload();
    }*/

    $(function(){
        $('#bookedPackagesTable').dataTable();
    })
	 function reportPackages() {
        // Make an AJAX request to fetch the report
        $.ajax({
			url: 'report_script.php',


            method: 'POST',
            dataType: 'json',
            success: function (data) {
                // Handle the data received from the server (e.g., display the report)
                console.log(data); // You can use console.log to inspect the data in the browser console
                alert('Report received. Check the console for details.');
            },
            error: function (error) {
                console.error(error);
                alert('Error while fetching the report.');
            }
        });
    }
    $(function(){
        $('#contactForm').submit(function(e){
            e.preventDefault()
            $.ajax({
                url: _base_url_+"classes/Master.php?f=save_inquiry",
                method: "POST",
                data: $(this).serialize(),
                dataType: "json",
                error: function(err){
                    console.log(err);
                    alert_toast("An error occurred", 'error');
                    end_loader();
                },
                success: function(resp){
                    if(typeof resp == 'object' && resp.status == 'success'){
                        alert_toast("Inquiry sent", 'success');
                        $('#contactForm').get(0).reset();
                    } else {
                        console.log(resp);
                        alert_toast("Error occurred", 'error');
                        end_loader();
                    }
                }
            });
        });
    });
</script>
