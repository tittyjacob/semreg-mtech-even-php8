
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=ISO-8859-1" />
<title>Model Engineering College, Thrikkakara</title>
<style type="text/css">
@media print {
input#btnPrint {
display: none;
}
}
</style>
</head>

<body>

<?php
  include 'opendb.php';
 $ano=$_POST['admno'];
#  $qr="select * from students where admno='$ano'";

  $qr="select * from registration where admno='$ano'";

 
  $st=db_query($qr) ;

if(db_num_rows($st)==0) { 

 
  echo " <br>";
  echo "<br>";
  echo "<br>";
  echo "<br>";
  echo " <script>
         alert(\"You have not Applied for Semester Registration\") 
                window.location.assign(\"http://www-mec.mec.ac.in/semreg-mtech/\")
                   </script>";        
                                  
                                    }

  $rs=db_fetch_array($st);
  
  $nam=$rs['name']; 
  $ano=$rs['admno'];
  $br=$rs['branch'];
  $sem=$rs['semester'];
  $cat=$rs['category'];
  $sc=$rs['scst'];
  $perm_add=$rs['permanent_address'];

  
  
  switch ($sem) {

    case "II" :
      $quf=0;
      $uusf=0;
      $mif=0;
      $saf=0;
      $si=0;
      $examfee=1500;
      
      switch ($cat) {
            case "GENERAL":
        	  if ( $sc == "Y") {
        	      $tf=0; 
        	      $quf=0;
        	      $uusf=0;
        	      $mif=0;
        	      $saf=0;
        	      $si=0;
        	      $examfee=0;
        	       }
        	      
        	  else 
        	      $tf=45000;    
        	
        	  break;
        	  
      
            case "SPONSORED":
        	  $tf=55000;
        	  break;
      
    	    case "IHRD SPONSORED":
        	  $tf=0;
        	  break;
      
    	    case "FEE WAIVER SCHEME":
        	  $tf=0;
        	  break;
           }
      break;



    case "IV" :
      $quf=0;
      $uusf=0;
      $mif=0;
      $saf=0;
      $si=0;
      $examfee=0;
      
      switch ($cat) {
            case "GENERAL":
        	  if ( $sc == "Y") {
        	      $tf=0; 
        	      $quf=0;
        	      $uusf=0;
        	      $mif=0;
        	      $saf=0;
        	      $si=0;
        	       }
        	      
        	  else 
        	      $tf=45000;    
        	
        	  break;
        	  
      
            case "SPONSORED":
        	  $tf=55000;
        	  break;
      
    	    case "IHRD SPONSORED":
        	  $tf=0;
        	  break;
      
    	    case "FEE WAIVER SCHEME":
        	  $tf=0;
        	  break;
           }
      break;






     } 
  
  


    
    $tot=$tf+$quf+$uusf+$mif+$saf+$si+$examfee;
    



    
?>
<table width="1110" border="2" align="center">
  <tr>
    <td  colspan="3" bordercolor="#000000"><div align="center" class="style28">
      <div align="center">
        <strong><img src="sbt.gif" alt="sbt" width="41" height="30" align="left" /><span class="style9"><font size="2">State Bank of Travancore </span></strong><em> &nbsp;&nbsp;&nbsp;</em>
      </div>
    </div></td>
    <td width="40" rowspan="28" border="0">      <div align="center"> </div>      </td>
   <td  colspan="3" bordercolor="#000000"><div align="center" class="style28">
      <div align="center">
        <strong><img src="sbt.gif" alt="sbt" width="41" height="30" align="left" /><span class="style9"><font size="2">State Bank of Travancore </span></strong>
      </div>
    </div></td>
    <td width="39" rowspan="28" bordercolor="#FFFFFF">      <div align="center" class="style22"><span class="style28"></span></div>      </td>
    <td  colspan="3" bordercolor="#000000"><div align="center" class="style28">
      <div align="center"><strong><img src="sbt.gif" alt="sbt" width="41" height="30" align="left" /></strong>
        <div align="center" class="style28">
          <div align="center">
            <strong><span class="style9"><font size="2">State Bank of Travancore </span></strong><em> &nbsp;</em>
          </div>
        </div>
      </div>
    </div></td>
  </tr>
  <tr>
    <td height="47" colspan="3" bordercolor="#000000"><div align="center" class="style37">
      <strong><img src="images/logo1.gif" alt="mec" width="37" height="35" align="left" /><font size="2">&nbsp;&nbsp;&nbsp;&nbsp;Model Engineering College &nbsp;&nbsp;&nbsp;&nbsp;Thrikkakara, Kerala 682021 </strong>
    </div></td>
    <td height="47" colspan="3" bordercolor="#000000"><div align="center" class="style37">
      <strong><img src="images/logo1.gif" alt="mec" width="37" height="35" align="left" /><font size="2">&nbsp;&nbsp;&nbsp;&nbsp;Model Engineering College &nbsp;&nbsp;&nbsp;&nbsp;Thrikkakara, Kerala 682021 </strong>
    </div></td>
    <td height="47" colspan="3" bordercolor="#000000"><div align="center" class="style37">
      <strong><img src="images/logo1.gif" alt="mec" width="37" height="35" align="left" /><font size="2">&nbsp;&nbsp;&nbsp;&nbsp;Model Engineering College &nbsp;&nbsp;&nbsp;&nbsp; Thrikkakara, Kerala 682021 </strong>
    </div></td>
  </tr>
  
  <tr>
    <td colspan="3" bordercolor="#000000" align="center"><strong><font size="2">Fee Payment Voucher<br>
      <u><font size="2">Student Copy</u></strong>
     <div align="justify" class="style31"> <font size="2">Paid to the Credit of Model Engineering College, Thrikkakara <strong>Account No 67150288237 </strong>with SBT Edappally Branch(Shakthi Scheme) Rupees &nbsp;<strong><?php echo $tot ?>/-</strong></p></td>
    <td colspan="3" bordercolor="#000000"align="center"><strong><font size="2">Fee Payment Voucher<br>
<u><font size="2">Institution Copy </u></strong>
      <div align="justify" class="style31"><font size="2">Paid to the Credit of Model Engineering College, Thrikkakara <strong>Account No 67150288237 </strong> with SBT Edappally Branch(Shakthi Scheme) Rupees&nbsp;<strong><?php echo $tot ?>/-</strong></p>    </td>
    <td colspan="3" bordercolor="#000000" align="center"><strong><font size="2">Fee Payment Voucher
      <br><u><font size="2">Bank Copy</u></strong>
      <div align="justify" class="style31"><font size="2">Paid to the Credit of Model Engineering College, Thrikkakara <strong>Account No 67150288237 </strong>with SBT Edappally Branch(Shakthi Scheme) Rupees&nbsp;<strong> <?php echo $tot ?>/-</strong></p>    </td>
  </tr>
  
  <tr>
    <td height="32" bordercolor="#000000" class="style32"><strong><font size="2">Name :&nbsp;</strong><span class="style50"> <?php echo $nam; ?></span></td>
    <td colspan="2" bordercolor="#000000"><strong><span class="style35"><font size="2">Admn No. :&nbsp;</span></strong> <span class="style43"><?php echo $ano; ?></span></td>
    <td bordercolor="#000000"><span class="style31"><strong><font size="2">Name :&nbsp;</strong></span><span class="style50"><?php echo $nam; ?></span></td>
    <td colspan="2" class="style35"><strong><font size="2">Admn No.:&nbsp;</strong> <span class="style43"><?php echo $ano; ?></span></td>
    <td bordercolor="#000000"><span class="style31"><strong><font size="2">Name :&nbsp;</strong></span><span class="style50"><?php echo $nam; ?></span></td>
    <td colspan="2"><strong><span class="style35"><font size="2">Admn No. :&nbsp;</span></strong> <span class="style43"><?php echo $ano; ?></span></td>
  </tr>
  <tr>
    <td height="30" bordercolor="#000000" class="style31"><strong><strong><font size="2">Branch :&nbsp;</strong></strong><span class="style39"><?php echo $br; ?></span></td>
    <td colspan="2" bordercolor="#000000" class="style31"><strong><font size="2">Semester :&nbsp;</strong> <span class="style27"><?php echo $sem; ?></span></td>
    <td bordercolor="#000000" class="style31"><strong><strong><font size="2">Branch :&nbsp;</strong></strong><span class="style39"><?php echo $br; ?></span></td>
    <td colspan="2" class="style31"><strong><font size="2">Semester :&nbsp;</strong> <span class="style27"><?php echo $sem; ?></span></td>
    <td bordercolor="#000000" class="style31"><strong><strong><font size="2">Branch :&nbsp;</strong></strong><span class="style39"><?php echo $br; ?></span></td>
    <td colspan="2" class="style31"><strong><font size="2">Semester :&nbsp;</strong> <span class="style27"><?php echo $sem; ?></span></td>
  </tr>
  
  <tr valign="center">
    <td width="216"  bordercolor="#000000"><div align="left" class="style31"><font size="2">Purpose of Remittance </div></td>
    <td width="109"><div align="center" class="style32">   <div align="right"><font size="2">Rs.</div>   </td>
    <td width="47"><div align="center" class="style31"><font size="2">Ps.</strong></div></td>
    <td width="214" bordercolor="#000000"><div align="left" class="style31"><font size="2">Purpose of Remittance </div></td>
    <td width="109"><div align="center" class="style32">
      <div align="right"><font size="2">Rs.</div>
    </div></td>
    <td width="49"><div align="center" class="style31">Ps.</strong></div></td>
    <td width="214" bordercolor="#000000"><div align="left" class="style31"><font size="2">Purpose of Remittance </div></td>
    <td width="109"><div align="center" class="style32">
      <div align="right"><font size="2">Rs.</div>
    </div></td>
    <td width="62"><div align="center" class="style32">
      <div align="right"><font size="2">Ps.</div>
    </div></td>
  </tr>

  <tr>
    <td bordercolor="#000000" ><font size="2">Tution Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $tf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Tution Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $tf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Tution Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $tf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
  </tr>




 <tr>
    <td bordercolor="#000000"><span class="style54"><font size="2">Examination Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $examfee; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><span class="style4"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Examination Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $examfee; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Examination Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $examfee; ?></div>
    </div></td>
 <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
  </tr>



 <tr>
    <td bordercolor="#000000"><span class="style54"><font size="2">Quasi-University Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $quf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><span class="style4"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Quasi-University Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $quf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Quasi-University Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $quf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
  </tr>
 
  <tr>
    <td bordercolor="#000000"><span class="style54"><font size="2">Univ. Union & Sports  Fee</span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $uusf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Univ. Union & Sports Fee</span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $uusf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Univ. Union & Sports  Fee</span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $uusf; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
  </tr>
 
    
  <tr>
    <td bordercolor="#000000"><span class="style54"><font size="2">Medical Inspection Fee</span></td>
    <td bordercolor="#000000"><div align="right"><span class="style22"><span class="style31"></span></span> <div align="right"><font size="2"><?php echo $mif; ?></div></div></td>
    <td bordercolor="#000000"><div align="right"><span class="style4"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Medical Inspection Fee</span></td>
    <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $mif; ?></div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Medical Inspection Fee</span></td>
    <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $mif; ?></div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
  </tr>
  <tr>
     <td bordercolor="#000000"><span class="style54"><font size="2">Students Aid Fund</span></td>
     <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $saf;?></div></td>
     <td bordercolor="#000000"><div align="right"><font size="2">00</td>
     <td bordercolor="#000000"><span class="style54"><font size="2">Students Aid Fund</span></td>
     <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $saf;?></div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</td>
     <td bordercolor="#000000"><span class="style54"><font size="2">Students Aid Fund</span></td>
     <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $saf;?></div></td>
     <td bordercolor="#000000"><div align="right"><font size="2">00</td>
   </tr>


   <tr>
     <td bordercolor="#000000"><span class="style54"><font size="2">Student's Insurance</span></td>
     <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $si;?></div></td>
     <td bordercolor="#000000"><div align="right"><font size="2">00</td>
     <td bordercolor="#000000"><span class="style54"><font size="2">Student's Insurance</span></td>
     <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $si;?></div></td>
     <td bordercolor="#000000"><div align="right"><font size="2">00</td>
     <td bordercolor="#000000"><span class="style54"><font size="2">Student's Insurance</span></td>
     <td bordercolor="#000000"><div align="right"><font size="2"><?php echo $si;?></div></td>
     <td bordercolor="#000000"><div align="right"><font size="2">00</td>
   </tr>
    

<!--
 <tr>
    <td bordercolor="#000000"><span class="style54"><font size="2">Sports Fee </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $rs3[2]; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><span class="style4"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Sports Fee  </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $rs3[2]; ?></div>
    </div></td>
    <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style54"><font size="2">Sports Fee   </span></td>
    <td bordercolor="#000000"><div align="center" class="style33"> 
      <div align="right"><font size="2"><?php echo $rs3[2]; ?></div>
    </div></td>
    
  <td bordercolor="#000000"><div align="right"><font size="2">00</div></td>
  </tr>
    
 <tr>
     <td bordercolor="#000000"><span class="style54"><font size="2">Fine</span></td>
     <td bordercolor="#000000"><div align="right"><strong></strong></div></td>
     <td bordercolor="#000000">&nbsp;</td>
     <td bordercolor="#000000"><span class="style54"><font size="2">Fine</span></td>
     <td bordercolor="#000000"><div align="right"><strong></strong></div></td>
     <td bordercolor="#000000">&nbsp;</td>
     <td bordercolor="#000000"><span class="style54"><font size="2">Fine</span></td>
     <td bordercolor="#000000"><div align="right"><strong></strong></div></td>
     <td bordercolor="#000000">&nbsp;</td>
   </tr>
     
 -->
   
  <tr>
    <td bordercolor="#000000"><span class="style31"><strong><font size="2">Total</strong></span></td>
    <td bordercolor="#000000"><div align="right" class="style48"><div align="right"><strong><font size="2"><?php echo $tot ?> </div></div></td>
    <td bordercolor="#000000"><div align="right"><strong><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style31"><strong><font size="2">Total</strong></span></td>
    <td><div align="right"><strong><font size="2"><?php echo $tot ?> </strong></div></td>
    <td><div align="right"><strong><font size="2">00</div></td>
    <td bordercolor="#000000"><span class="style31"><strong><font size="2">Total</strong></span></td>
    <td bordercolor="#000000"><div align="right"><strong><font size="2"><?php echo $tot ?> </strong></div></td>
    <td bordercolor="#000000"><div align="right"><strong><font size="2">00</div></td>
  </tr>
  <tr valign="top">
    <td colspan="3" bordercolor="#000000"><div class="style53"><font size="2">Name &amp; Address of Remitter</div>
      <p class="style53"><?php echo $nam; ?> &nbsp;</p>
      <p class="style53"><?php echo $perm_add; ?> &nbsp;</p>
      
      <div align="right" class="style53"><font size="2">Signature  of remitter </div></td>
    <td colspan="3" bordercolor="#000000"><div class="style53"><font size="2">Name &amp; Address of Remitter</div>
      <p class="style53"><?php echo $nam; ?> &nbsp;</p>
      <p class="style53"><?php echo $perm_add; ?> &nbsp;</p>
      <div align="right" class="style53"><font size="2">Signature  of remitter </div></td>
    <td colspan="3" bordercolor="#000000"><div class="style53"><font size="2">Name &amp; Address of Remitter</div>
      <p class="style53"><?php echo $nam; ?> &nbsp;</p>
      <p class="style53"><?php echo $perm_add; ?> &nbsp;</p>
      <div align="right" class="style53"><font size="2">Signature  of remitter </div></td>
  </tr>
  <tr>
    <td height="53" colspan="3" bordercolor="#000000" align="center"><strong><u><font size="2">For Bank's Use </u></strong>
      <div class="style54" align="left"> <font size="2">     Journal No. </td>
    <td colspan="3" bordercolor="#000000" align="center"><strong><u><font size="2">For Bank's Use </u></strong>
      <div class="style54" align="left"> <font size="2">Journal No. </div>      </td>
    <td colspan="3" bordercolor="#000000" align="center"><strong><u><font size="2">For Bank's Use </u></strong>
      <div align="left"  class="style54"> <font size="2">Journal No. </div>      </td>
  </tr>
</table>
<table width="897" border="0" align="center">
<!--
  <tr>
    <td width="891"><div align="center" class="style51">This Challan can be used for remittance at any branch of <strong>State Bank of Travancore</strong>. A  service charge of <strong>Rs. 20/-</strong> will be collected for the remittance except the remittance from Home Branch Edappally. Branches be guided by C&amp;I Circular No. 28/2009 dated 08th December,2009</div></td>
  </tr>
-->
  <tr>
    <td>
<div align="center">
<INPUT id="btnPrint"  type=button value="Print" name=Button1 onclick="window.print();"> 


<!--
      <div align="center">
        <SCRIPT LANGUAGE="JavaScript"> 
if (window.print) {
document.write('<form><input type=button name=print value="Print" onClick="window.print()"></form>');
}
      </script>

-->
      </div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
