<?php
require 'vendor/autoload.php';
//$val= var_dump($_POST);
//echo $val;

/*$servername = "localhost";
$username = "u971274140_rwyr";
$password = "7*5s]iNegxUk";
$database = "u971274140_rwyr";


$con = new mysqli($servername, $username, $password, $database);


if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$name = mysqli_real_escape_string($con, $_POST['pname']);
$email = mysqli_real_escape_string($con, $_POST['pemail']);
$mobile = mysqli_real_escape_string($con, $_POST['pmobile']);
$source = mysqli_real_escape_string($con, $_POST['utm_source']);
$campaignname = mysqli_real_escape_string($con, $_POST['utm_campaign_name']);
$campaignid = mysqli_real_escape_string($con, $_POST['utm_campaign_id']);
$campaigncity = mysqli_real_escape_string($con, $_POST['utm_campaign_city']);

$project = "Project Name";

// Check for duplicate phone number
$check_query = "SELECT * FROM lead_info WHERE mobile_no = ?";
$stmt = $con->prepare($check_query);
$stmt->bind_param("s", $mobile);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Duplicate phone number found. Data not inserted.";
} else {
    
    $query = "INSERT INTO lead_info (name, email, mobile_no, age, message, source, capaignname, capaignid, capaigncity) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ssssssss", $name, $email, $mobile, $age, $message, $source, $campaignname, $campaignid, $campaigncity);


    if ($stmt->execute()) {
        //echo "New record inserted successfully.";
    } else {
        //echo "Error: " . $con->error;
    }
}


$stmt->close();
$con->close(); */


/*// send data to crm start

if(isset($_POST['pname']) && isset($_POST['pemail']) && isset($_POST['pmobile'])) {
$name = $_POST['pname'];
$phone = $_POST['pmobile'];
 $email = $_POST['pemail'];
// $msg=$_POST['form_message']; 
$Location ='Marunji Hinjewadi';
$PropertyFor ='Buy';
$Property='Flat';
$Propertytype='2 BHK';
$Project='Life Republic R13';

//Code for Contact Information CMR Push - Start
$url = "https://yourfirst.leadpluss.com/Services/api/TenantLeads/Submit";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);;
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array();
$headers["Content-Type"] = "application/x-www-form-urlencoded";

curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

$data = "vendor_key=49BC10D0-2EBD-4BFF-93FE-BEFDAB9D522C&PropertyFor=$PropertyFor&Property=$Property&PropertyType=$Propertytype&Project=$Project&Location=$Location&Phone=$phone&FirstName=$name&EmailId=$email";


curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$resp = curl_exec($curl);
curl_close($curl);
//var_dump($resp);
}else{
	echo 50016;
}


*/
	
function getUserIP()
{
    //Get real visitor IP behind CloudFlare network
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
              $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
              $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = $_SERVER['REMOTE_ADDR'];

    if(filter_var($client, FILTER_VALIDATE_IP))
    {
        $ip = $client;
    }
    elseif(filter_var($forward, FILTER_VALIDATE_IP))
    {
        $ip = $forward;
    }
    else
    {
        $ip = $remote;
    }

    return $ip;
}


  $servername="localhost";
	$username="u971274140_rwyr";
	$password="7*5s]iNegxUk";
	$database="u971274140_rwyr";


	$con=mysqli_connect($servername,$username,$password,$database);


	$name=$_POST['name'];
	$email=$_POST['email'];
	$phone=$_POST['mobile'];
	$message=$_POST['message'];
	$age=$_POST['age'];
//	$selectedValue=$_POST['fav_language'];
   /* $message=$_POST['pmessage'];*/
	$source=$_POST['utm_source'];
	$capaignname=$_POST['utm_campaign_name'];
	$capaignid=$_POST['utm_campaign_id'];
	$capaigncity=$_POST['utm_campaign_city'];


$user_ip = getUserIP();


 $query = "INSERT INTO lead_info(name,email,mobile_no,message,age,source,capaignname,capaignid,capaigncity,ip) VALUES('$name','$email','$phone','$message','$age','$source','$capaignname','$capaignid','$capaigncity','$user_ip')";


    $query_run = mysqli_query($con,$query);
//echo $user_ip; // Output IP address [Ex: 177.87.193.134]

// send data to crm end


if(isset($_POST['utm_source']) && !empty($_POST['utm_source']) &&
isset($_POST['utm_campaign_name']) && !empty($_POST['utm_campaign_name']) &&
isset($_POST['utm_campaign_id']) && !empty($_POST['utm_campaign_id']) &&
isset($_POST['name']) && isset($_POST['email']) && isset($_POST['mobile']) &&
!empty($_POST['name']) && !empty($_POST['mobile'])){
    

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['mobile']; 



			$mail = new PHPMailer;
			$mail->isSMTP();
		    $mail->Host = 'smtp.gmail.com';
			
			$mail->SMTPAuth = true;
			$mail->Username = 'leadsrisewhileyouraise@gmail.com';
			$mail->Password = 'tezjddnqemhqhyvy';
			$mail->SMTPSecure = 'ssl';
			$mail->Port = 465;
			$mail->setFrom('support@risewhileyouraise.com', 'Rise While You Raise');
			
		    $mail->addAddress('risewhileyouraise@gmail.com');

            // $mail->addAddress('supriya.w@digitaltokri.com');
           //  $mail->addAddress('bharatee.p@digitaltokri.com');
		
			$mail->addBCC('iradigital15@gmail.com'); 
            $mail->addBCC('sadhan.m@digitaltokri.com');
            $mail->addBCC('supriya.w@digitaltokri.com');
             $mail->addBCC('aquib.j@digitaltokri.com');

		
			$mail->isHTML(true);
			$mail->Subject = 'Rise While You Raise | Landing Page Enquiry';
			$mail->Body    = '<h2>Enquiry Generated by</h2>
    			<p>Name : '.$_POST['name'].'</p>
    			<p>Email : '.$_POST['email'].'</p>
    			<p>Contact No. : '.$_POST['mobile'].'</p>
    		    <p>Source : '.$_POST['utm_source'].'</p>
    			<p>Sub Source : '.$_POST['utm_campaign_name'].'</p>
    			<p>Client IP : '.$user_ip.'</p>';
    			
			
			if($mail->send()) {
				echo 200;
			} else {
			    echo $mail->ErrorInfo;
				echo 5001;
			}

}else{
	echo 5004;	
}
?>




