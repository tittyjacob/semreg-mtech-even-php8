<?php
/*
 * bus.php
 * 
 * Copyright 2015 Anne Jacob Silja <silja@hp-HP-15-Notebook-PC>
 * 
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 * 
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * 
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston,
 * MA 02110-1301, USA.
 * 
 * 
 */

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
	<title>Bus service</title>
	<meta http-equiv="content-type" content="text/html;charset=utf-8" />
	<meta name="generator" content="Geany 1.23.1" />
	 <style type="text/css">
@media print {
input#btnPrint {
display: none;
}
}
  </style>
 
</head>

<body>
	
	<form name="print" >
<?php

    include("connect.php");
    db_connect();
   $admno=$_POST["admno"];
   $q="select * from `registration` where admno='$admno' ";
//echo $q;
$rs=db_query($q);
 

if(db_num_rows($rs)==0)
{ ?>
<div align="center">
<br>
<br>
<br>
<br>
<script>
	alert("You have not Applied for Semester Registration");
	window.location.assign("../index.html")
</script>
</div>
<?php


}
else
{
	$r=db_fetch_row($rs);
   ?>
  <br>
   <table style="border-collapse: collapse; width: 760px; height: 754px;" align="center" border="0" bordercolor="#e8e8e8" cellpadding="3" cellspacing="1">
                            <tbody>
                              <tr>
                                <td colspan="6"  height="1" width="680">
                                <p align="center"><font color="#000033"><b><font face="Verdana" size="4">MODEL ENGINEERING COLLEGE, THRIKKAKARA</font></b></font><font face="Verdana"><font color="#000033" size="3"><br>
                                </font><font size="3"><br>
                                <span style="font-weight: bold;font-size: 12pt;"><u>APPLICATION FOR SEMESTER REGISTRATION</u></span>

<b><font face="Verdana" size="2"><br>
<br>
       <tr >
                                <td colspan="3" align="left" height="40" ><font face="Verdana"> <span style="font-size: 11pt;">Application No. :
                                </span></font></td>
                                <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 11pt;">
                                <?php echo $r[7]; ?></td></tr>
                                   <tr rowspan="2" >
                                <td colspan="3"  align="left" height="40"><font face="Verdana"> <span style="font-size: 10pt;">Bus route requested :
                                </span></font></td>
                                <td colspan="3"  align="left"> <font face="Verdana"> <span style="font-size: 10pt;">
                                <?php echo $r[0]; ?> </td></tr>
<tr>
                                      <td colspan="3" align="left" height="40" ><font face="Verdana"> <span style="font-size: 10pt;"><font face="Verdana"> <span style="font-size: 10pt;">Name of student : </span></font><br>
                                      </td>
                                      <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;"> <?php echo $r[1]; ?></span></font></td>
                                     </tr>
                                       <tr>
	                                       <td colspan="3" align="left" height="40" height="40"><font face="Verdana"> <span style="font-size: 10pt;"><font face="Verdana"> <span style="font-size: 10pt;">Admission No. :</span></font><br>
                                      </td>
                                      <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;"> <?php echo $r[2]; ?></span></font></td>
                                     </tr>
                                      <tr> 
                                    <td colspan="3" align="left" height="40"><font face="Verdana" height="40"> <span style="font-size: 10pt;"><font face="Verdana"> <span style="font-size: 10pt;">Class of study : <br>(During July-Nov, 2015) </span></font><br>
                                      </td>
                                      
                               <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">        
                                     <?php echo $r[3]; ?> 
					                  
                                      
                                      
                                      
                                      <tr>
                                    <td colspan="3" align="left" height="40"><font face="Verdana" height="40"> <span style="font-size: 10pt;"><font face="Verdana"> <span style="font-size: 10pt;">Rollno :</span></font><br> 
                                      </td>
                                      <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;"> <?php echo $r[4]; ?></span></font></td>
                                     </tr>
                                      <tr>
                                    <td colspan="3" align="left" height="40"><font face="Verdana" height="40"> <span style="font-size: 10pt;"><font face="Verdana"> <span style="font-size: 10pt;">Boarding Bus Stop :</span></font><br>
                                      </td>
                                      <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;"> <?php echo $r[5]; ?></span></font></td>
                                     </tr>
                                      <tr>
                                    <td colspan="3" align="left" height="40"><font face="Verdana" height="40"> <span style="font-size: 10pt;"><font face="Verdana"> <span style="font-size: 10pt;">In case of route rescheduled, <br> alternate bus stop prefered , if any </span></font><br>
                                      </td>
                                      <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;"> <?php echo $r[6]; ?></span></font></td>
                                     </tr>
                              <tr>
								  
								  <td colspan="6" align="left" height="60"> <font face="Verdana"> <span style="font-size: 10pt;"><br> <p> I hereby declare that the balance amount, if any in excess of the advance amount of Rs. 1800/- 
								                  to meet the running expenditure will be remitted by me separately on intimation from the college authorities. </p></span></font></td>
                                     </tr>
                                     <tr>
                                     <td colspan="3" align="left" height="40"> <font face="Verdana"> <span style="font-size: 10pt;">Place : </span></font></td>
                                    <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Signature :</span> </span></font></td>
                                     </tr>
                                     <tr>
                                     <td colspan="3" align="left" > <font face="Verdana"> <span style="font-size: 10pt;">Date : </span></font></td>
                                    <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Name :</span> </span></font></td>
                                                                      
                                     </tr>
                                      <tr>
                                     <td colspan="6" align="center"> <font face="Verdana"> <span style="font-size: 10pt;">_________________________________________________________________________________________________________________ </span></font></td>
                                   </tr>
								   
                                     
								    <tr>
                                     <td colspan="6" align="center"> <font face="Verdana"> <span style="font-size: 10pt;">(For Office user only) </span></font></td>
                                   </tr>
								    <tr>
                                     <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Receipt No : </span></font></td>
                                    <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Bus Pass No. :</span> </span></font></td>
                                  </tr>
								      <tr>
                                     <td colspan="6" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Bus Trip No : </span></font></td>
                                    </tr>
                                    <tr>
                                    <td colspan="6" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Boarding Bus Stop :</span> </span></font></td>
                                  </tr>
								    <tr>
                                    <td colspan="6" align="right"> <font face="Verdana"> <span style="font-size: 10pt;"> (Bus Committee Convenor) </span> </span></font></td>
                                  </tr>
                                  
                                  <tr>
                                     <td colspan="6" align="center"> <font face="Verdana"> <span style="font-size: 10pt;">_________________________________________________________________________________________________________________ </span></font></td>
                                   </tr>
								   
								    <tr>
                                     <td colspan="2" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Received Bus Pass : </span></font></td>
                                    <td colspan="4" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Dated Signature :</span> </span></font></td>
                                  </tr>
								    <tr>
                                     <td colspan="2" align="left"> <font face="Verdana"> <span style="font-size: 10pt;"> </span></font></td>
                                    <td colspan="3" align="left"> <font face="Verdana"> <span style="font-size: 10pt;">Name :</span> </span></font></td>
                                  </tr>
								 
                                <tr>
      <td colspan="6" rowspan="1" align="center" style="vertical-align: top; text-align: center;"><font face="Verdana"><input id="btnPrint" name="btnPrint" value="Print" style="border: 1px solid rgb(0, 0, 0); width: 100px; height: 36px; background-color: rgb(220, 220, 255); font-weight: bold; font-size: 15px;" onclick="window.print();" type="button"></font> </td>
    </tr>
                         </tbody>
                          </table>
                          
  <?php
}
?>

</body>

</html>
