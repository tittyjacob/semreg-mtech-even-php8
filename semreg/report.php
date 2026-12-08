<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
<!--	<link href="print.css" rel="stylesheet" type="text/css"> -->

	<title></title>
	<meta name="generator" content="LibreOffice 4.3.3.2 (Linux)"/>
	<meta name="author" content="mec "/>
	<meta name="created" content="2015-11-23T15:38:56.502179607"/>
	<meta name="changedby" content="mec "/>
	<meta name="changed" content="2015-11-23T16:08:26.818490415"/>
	<style type="text/css">
		@page { margin: 20mm }
		p { margin-bottom: 2.47mm; line-height: 120% }
		td p { margin-bottom: 0mm }
		a:link { so-language: zxx }
	</style>
</head>



<body lang="en-US" dir="ltr">

        
                
<?php



#echo "Check";
require_once __DIR__ . '/opendb.php';
$adno = isset($_POST['admno']) ? trim((string)$_POST['admno']) : '';
$semest=array("3"=>"III","5"=>"V","7"=>"VII");
$qry="select * from registration where admno='$adno'"; 
#$qry="select * from registration where admno='123/11'"; 
$st=db_query($qry) ;
if(db_num_rows($st)==0) { 

      ?>

 <div align="center">
           <br>
           <br>
           <br>
           <br>
           <script>
                  alert("You have not Applied for Semester Registration");
                   window.location.assign("../index.html");
          </script>
  </div>
                                                                                                                                                                                                                                                                                                                                               


<?php }
  




                $rs=db_fetch_row($st);
                $nam=$rs[1];
                $adn=$rs[2];
                $roll=$rs[3];
                $br=$rs[4];
                $batch=$rs[5];
                $sem=$rs[6];
                $cat=$rs[7];
                $crdate=$rs[8];
                $crdts=$rs[9];
		$hosteller=$rs[10];
		$hosteldues=$rs[11];
		$scst=$rs[12];
		$presentad=$rs[13];
		$phonepresent=$rs[14];
		$permad=$rs[15];
		$phoneparent=$rs[16];
		    




#                echo $nam,$adn,$roll,$br;
               $conn = db_close($conn);


?>







<div >


<p align="center" style="line-height: 100%"><font size="4" style="font-size: 14pt"><b>Model
Engineering College</b></font></p>
<p align="center" style="line-height: 100%">Cochin, Kerala, India,
Pin: 682 021</p>
<p align="center" style="line-height: 100%">Tel.91-484-2577379,url:
http: //www.mec.ac.in</p>
<p align="center"><u><b>Registration form</b></u></p>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="111*">
	<col width="128*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>1.</p>
		</td>
		<td width="43%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Name of Student ( In BLOCK Letters )</p>
		</td>
		<td width="50%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b> <?php echo $nam; ?> </b><br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="48*">
	<col width="89*">
	<col width="33*">
	<col width="69*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>2.</p>
		</td>
		<td width="19%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Admission No.</p>
		</td>
		<td width="35%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><b> <?php echo $adn; ?> </b><br/>

			</p>
		</td>
		<td width="13%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Roll No.</p>
		</td>
		<td width="27%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b> <?php echo $roll; ?> </b><br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="48*">
	<col width="89*">
	<col width="33*">
	<col width="69*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>3.</p>
		</td>
		<td width="19%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Branch</p>
		</td>
		<td width="35%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><b> <?php echo $br; ?> </b><br/>

			</p>
		</td>
		<td width="13%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Batch</p>
		</td>
		<td width="27%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b> <?php echo $batch; ?> </b><br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="138*">
	<col width="102*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>4.</p>
		</td>
		<td width="54%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Semester to which registration is sought for</p>
		</td>
		<td width="40%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b> <?php echo $sem; ?> </b><br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="48*">
	<col width="191*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>5.</p>
		</td>
		<td width="19%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Category</p>
		</td>
		<td width="75%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $cat; ?></b><br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="83*">
	<col width="55*">
	<col width="102*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>6.</p>
		</td>
		<td width="33%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Total Credits earned as on date</p>
		</td>
		<td width="21%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><b><?php echo $crdate; ?> </b><br/>

			</p>
		</td>
		<td width="40%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $crdts; ?> </b><br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="48*">
	<col width="64*">
	<col width="76*">
	<col width="51*">
	<tr valign="top">
		<td width="6%" height="19" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>7.</p>
		</td>
		<td width="19%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Hosteller</p>
		</td>
		<td width="25%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><b><?php echo $hosteller;?> </b> <br/>

			</p>
		</td>
		<td width="30%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>If yes, dues cleared ?</p>
		</td>
		<td width="20%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $hosteldues;?> </b> <br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="92*">
	<col width="148*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>8.</p>
		</td>
		<td width="36%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Whether Belongs to SC/ST/OEC</p>
		</td>
		<td width="58%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $scst;?> </b> <br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="239*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>9.</p>
		</td>
		<td width="94%" style="border: 1px solid #000000; padding: 0.97mm">
			<p>Present Address ( If hosteller write the full address of the
			hostel )</p>
		</td>
	</tr>
</table>

<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="239*">
	<tr valign="top">
		<td width="6%" style="border-top:1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p> <br/>
			</p>
		</td>
		<td width="94%" style="border:1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $presentad ?> </b><br/>

			</p>
		</td>
	</tr>
</table>

<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="46*">
	<col width="193*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><br/>

			</p>
		</td>
		<td width="18%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Phone</p>
		</td>
		<td width="75%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $phonepresent;?> </b> <br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="239*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>10.</p>
		</td>
		<td width="94%" style="border: 1px solid #000000; padding: 0.97mm">
			<p>Permanent Address</p>
		</td>
		
	</tr>
</table>

<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="239*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p> <br/>

			</p>
		</td>
		<td width="94%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $permad;?><br/>

			</p>
		</td>
	</tr>
</table>






<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="46*">
	<col width="193*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><br/>

			</p>
		</td>
		<td width="18%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Phone ( Parent )</p>
		</td>
		<td width="75%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><b><?php echo $phoneparent;?> </b> <br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="17*">
	<col width="239*">
	<tr valign="top">
		<td width="6%" height="30" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>11.</p>
		</td>
		<td width="50%" style="border: 1px solid #000000; padding: 0.97mm">
			<p>Signature of Student</p>
		</td>
		
		<td width="44%" style="border: 1px solid #000000; padding: 0.97mm">
			<p>&nbsp;&nbsp;Date</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="256*">
	<tr>
		<td width="100%" height="20" valign="top" style="border: 1px solid #000000; padding: 0.97mm">
			<p align="center">Clearance of Dues</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="16*">
	<col width="83*">
	<col width="157*">
	<tr valign="top">
		<td width="6%" height="30" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>1.</p>
		</td>
		<td width="33%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Library</p>
		</td>
		<td width="61%" style="border: 1px solid #000000; padding: 0.97mm">
			<p><br/>

			</p>
		</td>
	</tr>
	<tr valign="top">
		<td width="6%" height="30" style="border-top: none; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>2.</p>
		</td>
		<td width="33%" style="border-top: none; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Hostel</p>
		</td>
		<td width="61%" style="border-top: none; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000; padding-top: 0mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0.97mm">
			<p><br/>

			</p>
		</td>
	</tr>
	<tr valign="top">
		<td width="6%" height="30" style="border-top: none; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>3.</p>
		</td>
		<td width="33%" style="border-top: none; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Accounts ( A4 Section )</p>
		</td>
		<td width="61%" style="border-top: none; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000; padding-top: 0mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0.97mm">
			<p><br/>

			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="16*">
	<col width="83*">
	<col width="85*">
	<col width="72*">
	<tr valign="top">
		<td width="6%" height="30" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>4.</p>
		</td>
		<td width="33%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p>Fee Receipt No. &amp; Date</p>
		</td>
		<td width="33%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><br/>

			</p>
		</td>
		<td width="28%" style="border: 1px solid #000000; padding: 0.97mm">
			<p>Rs. 
			</p>
		</td>
	</tr>
</table>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="256*">
	<tr>
		<td width="100%" valign="top" style="border: 0px solid #000000; padding: 0.97mm">
			<p align="center">For Office Use</p>
		</td>
	</tr>
</table>
<p style="margin-bottom: 0mm; line-height: 100%">	</p>
<table width="100%" cellpadding="4" cellspacing="0">
	<col width="16*">
	<col width="240*">
	<tr valign="top">
		<td width="6%" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><br/>

			</p>
		</td>  
		<td width="94%" style="border: 1px solid #000000; padding: 0.97mm">
			<p>

			</p>
			<p>Eligible for registration to......................semester</p>
			<p>

			</p>
		</td>
	</tr>
</table>
<p><br/>


</p>
<table width="800" cellpadding="4" cellspacing="0">
	<col width="400">
	<col width="400">
	<tr valign="top">
		<td width="400" style="border: 0px solid #000000; border-bottom: 0px solid #000000; border-left: 0px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p><b>Signature of Staff Advisor</b></p>
		</td>
			<td width="400" style="border: 0px solid #000000; border-bottom: 0px solid #000000; border-left: 0px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
		         </td><td width="400">
			<p ><b>Head of Department</b></p>
	</td></tr>
	
	
	<tr valign="top">
		<td width="400" style="border: 0px solid #000000; border-bottom: 0px solid #000000; border-left: 0px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
			<p></p>
			<p><b>Date</b></p>
		</td>
			<td width="400" style="border: 0px solid #000000; border-bottom: 0px solid #000000; border-left: 0px solid #000000; border-right: none; padding-top: 0.97mm; padding-bottom: 0.97mm; padding-left: 0.97mm; padding-right: 0mm">
		         
		         </td><td>
		         <p></p>
			<p><b>Date</b></p>
	</td></tr>	
</table>
<p style="margin-bottom: 0mm; line-height: 100%"><br/>

</p>
<p align="right" style="margin-bottom: 0mm; line-height: 100%"><br/>

</p>
<p align="right" style="margin-bottom: 0mm; line-height: 100%"><font size="3" style="font-size: 13pt"><b>PRINCIPAL</b></font></p>

</div>




<!--    <p  align="center" style="vertical-align: top; text-align: center;"><font face="Verdana"><input id="btnPrint" name="btnPrint" value="Print" style="border: 1px solid rgb(0, 0, 0); width: 100px; height: 36px; background-color: rgb(220, 220, 255); font-weight: bold; font-size: 15px;" onclick="window.print();" type="button"></font> </p> -->

<p  align="center" style="vertical-align: top; text-align: center;"><font face="Verdana"><input id="printpagebutton" name="btnPrint" value="Print" style="border: 1px solid rgb(0, 0, 0); width: 100px; height: 36px; background-color: rgb(220, 220, 255); font-weight: bold; font-size: 15px;" onclick="printpage();" type="button"></font> </p> 
                                           
<script type="text/javascript">
    function printpage() {
    //Get the print button and put it into a variable
    var printButton = document.getElementById("printpagebutton");
    //Set the print button visibility to 'hidden' 
    printButton.style.visibility = 'hidden';
    //Print the page content
    window.print()
    //Set the print button to 'visible' again 
    //[Delete this line if you want it to stay hidden after printing]
    printButton.style.visibility = 'visible';
    }
</script>






</body>
</html>
