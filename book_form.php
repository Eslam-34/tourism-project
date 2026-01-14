<?php
// Assuming you have a function or method to retrieve the package name based on the package ID
function getPackageNameFromDatabase($package_id) {

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tourism_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Replace 'your_package_id' with the actual package_id you want to retrieve
$packageId = $_GET['package_id'];

// Query to fetch the package name based on package_id
$sql = "SELECT title FROM packages WHERE id = $packageId";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Fetch the package name
    $row = $result->fetch_assoc();
    $packageName = $row['title'];

    // Use $packageName in your code
    echo "Package Name: " . $packageName;
} else {
    echo "Package not found";
}

// Close the database connection
$conn->close();


}

// Fetch the package name
$packageName = getPackageNameFromDatabase($_GET['package_id']);
?>
<br> 
<br>

<div class="container-fluid">
    <form action="" id="book-form">
        <div class="form-group">
            <input name="package_id" type="hidden" value="<?php echo $_GET['package_id'] ?>" >
            <input type="date" class='form form-control' required name='schedule'>
        </div>
        
    </form>
</div>


<script>
   $(function(){
    $('#book-form').submit(function(e){
        e.preventDefault();

        // Get the selected date
        var selectedDate = $(this).find('[name="schedule"]').val();

        // Check if the selected date is empty
        if (!selectedDate) {
            alert("Please select a valid date.");
            return;
        }

        // Get the selected date as a Date object
        selectedDate = new Date(selectedDate);

        // Get the current date
        var currentDate = new Date();

        // Check if the selected date is earlier than the current date
        if (selectedDate < currentDate) {
            alert("Please select a date equal to or after the current date.");
            return;
        }

        // Continue with the rest of your code for form submission
        start_loader();
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=book_tour",
            method: "POST",
            data: $(this).serialize(),
            dataType: "json",
            error: err => {
                console.log(err);
                alert_toast("An error occurred", 'error');
                end_loader();
            },
            success: function(resp){
                if(typeof resp == 'object' && resp.status == 'success'){
                    alert_toast("Book Request Successfully sent.");
                    $('.modal').modal('hide');
                }else{
                    console.log(resp);
                    alert_toast("An error occurred", 'error');
                }
                end_loader();
            }
        });
    });
});



</script>
