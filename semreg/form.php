<?php
include 'config.inc.php';
$conn = db_connect($db_host, $db_user, $db_pass) or die('Error connecting to mysql');
db_select_db($db_name, $conn);

$adno = isset($_POST['admno']) ? db_real_escape_string($_POST['admno'], $conn) : '';
$result = db_query("SELECT * FROM registration WHERE admno='$adno'", $conn);
$row = $result ? db_fetch_row($result) : false;
$nam = $row ? $row[1] : '';
$adn = $row ? $row[2] : $adno;
$roll = $row ? $row[3] : '';
$br = $row ? $row[4] : '';
$batch = $row ? $row[5] : '';
$sem = $row ? $row[6] : '';
$cat = $row ? $row[7] : '';
$crdate = $row ? $row[8] : '';
$crdts = $row ? $row[9] : '0';
$hosteller = $row ? $row[10] : '';
$hosteldues = $row ? $row[11] : '';
$scst = $row ? $row[12] : '';
$presentad = $row ? $row[13] : '';
$phonepresent = $row ? $row[14] : '';
$permad = $row ? $row[15] : '';
$phoneparent = $row ? $row[16] : '';
db_close($conn);
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function sel($actual,$option){ return (string)$actual === (string)$option ? ' selected="selected"' : ''; }
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#2a2a53">
<title>Semester Registration Form | Model Engineering College</title>
<link rel="stylesheet" href="calendar/calendar-blue2.css"><script src="calendar/calendar.js"></script><script src="calendar/calendar-en.js"></script><script src="calendar/calendar-setup.js"></script>
<style>
:root{--navy:#2a2a53;--blue:#3b3b75;--red:#c92d49;--ink:#25253e;--muted:#66677d;--line:#e5e5ed;--bg:#f7f7fa;--white:#fff}*{box-sizing:border-box}body{margin:0;color:var(--ink);background:var(--bg);font:15px/1.5 Roboto,"Segoe UI",Arial,sans-serif}.top{height:38px;background:#202044;color:#ededf5;font-size:12px}.top-in,.head-in,.main,.foot-in{width:min(1080px,calc(100% - 40px));margin:auto}.top-in{height:100%;display:flex;align-items:center;justify-content:space-between}.head{background:#fff;border-bottom:1px solid var(--line)}.head-in{height:84px;display:flex;align-items:center;gap:15px}.logo{width:55px;height:55px;object-fit:contain}.brand strong{display:block;color:var(--navy);font-size:15px;letter-spacing:.045em}.brand span{display:block;color:var(--muted);font-size:12px}.head a{margin-left:auto;color:var(--blue);font-size:13px;font-weight:700;text-decoration:none}.main{padding:32px 0 60px}.crumb{font-size:13px;color:var(--muted);margin-bottom:18px}.crumb a{color:var(--blue);text-decoration:none}.intro{margin:0 0 20px}.eyebrow{text-transform:uppercase;letter-spacing:.14em;font-size:11px;font-weight:800;color:var(--red)}h1{font-size:29px;line-height:1.2;letter-spacing:-.03em;color:var(--navy);margin:5px 0 7px}.intro p{margin:0;color:var(--muted);font-size:14px}.term{display:inline-flex;align-items:center;gap:9px;margin-top:14px;padding:8px 12px;background:#f0eff7;border-radius:8px;color:var(--navy);font-size:12px;font-weight:750}.term i{width:7px;height:7px;background:var(--red);border-radius:50%}.layout{display:grid;grid-template-columns:minmax(0,1fr) 255px;gap:18px;align-items:start}.form-card,.side-card{background:var(--white);border:1px solid var(--line);border-radius:12px;box-shadow:0 8px 24px #28284e09}.form-card{padding:0 26px 26px}.group{padding:24px 0 25px;border-bottom:1px solid var(--line)}.group:last-of-type{border-bottom:0}.group h2{font-size:15px;color:var(--navy);font-weight:800;margin:0 0 16px;display:flex;align-items:center;gap:10px}.group h2:before{content:"";width:3px;height:18px;background:var(--red);border-radius:2px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px 18px}.field.full{grid-column:1/-1}.label{display:block;color:#34344f;font-size:13px;font-weight:700;margin:0 0 6px}.star{color:var(--red);padding-left:2px}.control{width:100%;height:43px;border:1px solid #d4d4df;border-radius:7px;background:#fff;padding:0 12px;color:var(--ink);font:14px Roboto,"Segoe UI",Arial,sans-serif;outline:0;transition:border-color .16s,box-shadow .16s}.control:focus{border-color:var(--blue);box-shadow:0 0 0 3px #3b3b7518}.control::placeholder{color:#9697a7}.area{height:86px;padding:10px 12px;resize:vertical}.credits{display:grid;grid-template-columns:minmax(160px,1.2fr) minmax(110px,.8fr) auto;gap:10px;align-items:end}.date-row{display:flex;gap:8px}.date-row .control{min-width:0}.calendar-button{width:43px;height:43px;flex:none;border:1px solid #d4d4df;border-radius:7px;background:#f4f3f8;cursor:pointer;color:var(--blue);font-size:18px}.unit{font-size:12px;color:var(--muted);padding-bottom:11px}.side-card{padding:20px;position:sticky;top:16px}.side-card h2{font-size:14px;color:var(--navy);margin:0 0 12px}.side-card p{font-size:12px;color:var(--muted);margin:0 0 12px}.side-card ul{padding-left:17px;margin:0;color:#585971;font-size:12px}.side-card li+li{margin-top:8px}.actions{display:flex;align-items:center;justify-content:space-between;gap:16px;padding-top:20px;border-top:1px solid var(--line)}.actions small{color:var(--muted);font-size:12px}.submit{min-width:190px;height:46px;display:flex;align-items:center;justify-content:center;gap:10px;border:0;border-radius:8px;background:var(--navy);color:white;font:700 14px Roboto,"Segoe UI",Arial,sans-serif;cursor:pointer;transition:background .16s,transform .16s}.submit:hover{background:var(--blue);transform:translateY(-1px)}.error{border-color:var(--red)!important;box-shadow:0 0 0 3px #c92d4918!important}.foot{border-top:1px solid var(--line);background:white;color:#747589;font-size:12px}.foot-in{min-height:52px;display:flex;align-items:center;justify-content:space-between;gap:12px}.foot strong{color:#4d4d6a}
@media(max-width:850px){.layout{grid-template-columns:1fr}.side-card{position:static;grid-row:1}.side-card ul{display:grid;grid-template-columns:repeat(2,1fr);gap:7px 20px}.side-card li+li{margin:0}}
@media(max-width:600px){.top-in,.head-in,.main,.foot-in{width:calc(100% - 30px)}.top-in span:first-child{max-width:60%;font-size:10px}.head-in{height:74px;gap:10px}.logo{width:46px;height:46px}.brand strong{font-size:12px}.brand span{font-size:11px}.head a{font-size:11px}.main{padding:25px 0 42px}.form-card{padding:0 18px 19px}.grid{grid-template-columns:1fr;gap:14px}.field.full{grid-column:auto}.group{padding:20px 0}.credits{grid-template-columns:1fr 1fr}.unit{grid-column:1/-1;padding:0}.actions{align-items:stretch;flex-direction:column}.submit{width:100%}.side-card ul{grid-template-columns:1fr}.foot-in{padding:12px 0;align-items:flex-start;flex-direction:column;gap:3px}h1{font-size:25px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
<script>
function validatePage1(){
 var ids=['name','admno','rollno','branch','batch','semester','category','hostlier','scst','present_address','present_phone','permanent_address','parent_phone'], valid=true,first=null;
 ids.forEach(function(id){var el=document.getElementById(id);var empty=el.tagName==='SELECT'?el.selectedIndex===0:el.value.trim()==='';el.classList.toggle('error',empty);if(empty){valid=false;if(!first)first=el;}});
 var d=document.getElementById('credit_date');if(d.value.trim()&&!/^\d{2}\/\d{2}\/\d{4}$/.test(d.value.trim())){d.classList.add('error');valid=false;if(!first)first=d;}
 if(!valid){alert('Please correct the errors. Fields marked with an asterisk (*) are required.');if(first)first.focus();}return valid;
}
document.addEventListener('DOMContentLoaded',function(){
 document.querySelectorAll('.control').forEach(function(el){['input','change'].forEach(function(ev){el.addEventListener(ev,function(){el.classList.remove('error');});});});
 if(window.Calendar&&Calendar.setup)Calendar.setup({inputField:'credit_date',ifFormat:'%d/%m/%Y',showsTime:false,button:'fieldDateTrigger_8',singleClick:true,step:1});
});
</script></head>
<body>
<div class="top"><div class="top-in"><span>Government of Kerala · Department of Technical Education</span><span>Thrikkakara · Kochi</span></div></div>
<header class="head"><div class="head-in"><img class="logo" src="../images/logo1.gif" alt="Model Engineering College logo"><div class="brand"><strong>MODEL ENGINEERING COLLEGE</strong><span>Excellence in Engineering Education</span></div><a href="../index.html">← Registration home</a></div></header>
<main class="main"><div class="crumb"><a href="../index.html">Student services</a> &nbsp;/&nbsp; <a href="getstudent.html">Semester registration</a> &nbsp;/&nbsp; Application details</div>
<div class="intro"><div class="eyebrow">M.Tech · Student portal</div><h1>Semester registration form</h1><p>Complete your details below. Fields marked <span class="star">*</span> must be filled before submitting.</p><div class="term"><i></i>For Semesters II &amp; IV</div></div>
<div class="layout"><form class="form-card" method="post" enctype="multipart/form-data" action="processor.php" onsubmit="return validatePage1();">
<section class="group"><h2>Student details</h2><div class="grid">
<div class="field full"><label class="label" for="name">Name of student (in block letters) <span class="star">*</span></label><input class="control" type="text" name="name" id="name" value="<?php echo h($nam); ?>" style="text-transform:uppercase"></div>
<div class="field"><label class="label" for="admno">Admission number <span class="star">*</span></label><input class="control" type="text" name="admno" id="admno" value="<?php echo h($adn); ?>"></div>
<div class="field"><label class="label" for="rollno">Roll number <span class="star">*</span></label><input class="control" type="text" name="rollno" id="rollno" value="<?php echo h($roll); ?>"></div>
<div class="field"><label class="label" for="branch">Branch <span class="star">*</span></label><select class="control" name="branch" id="branch"><option value=""></option><?php foreach(array('DS'=>'Data Science','VLSI'=>'VLSI & Embedded Systems','SP'=>'Signal Processing','EM'=>'Energy Management') as $v=>$label){ ?><option value="<?php echo h($v); ?>"<?php echo sel($br,$v); ?>><?php echo h($label); ?></option><?php } ?></select></div>
<div class="field"><label class="label" for="batch">Batch <span class="star">*</span></label><select class="control" name="batch" id="batch"><option value=""></option><?php foreach(array('A') as $o){ ?><option value="<?php echo h($o); ?>"<?php echo sel($batch,$o); ?>><?php echo h($o); ?></option><?php } ?></select></div>
<div class="field"><label class="label" for="semester">Semester to which registration is sought <span class="star">*</span></label><select class="control" name="semester" id="semester"><option value=""></option><?php foreach(array('II','IV') as $o){ ?><option value="<?php echo h($o); ?>"<?php echo sel($sem,$o); ?>><?php echo h($o); ?></option><?php } ?></select></div>
<div class="field"><label class="label" for="category">Category <span class="star">*</span></label><select class="control" name="category" id="category"><option value=""></option><?php $cats=array('GENERAL'=>'General','SPONSORED'=>'Sponsored','IHRD SPONSORED'=>'IHRD Sponsored'); foreach($cats as $v=>$label){ ?><option value="<?php echo h($v); ?>"<?php echo sel($cat,$v); ?>><?php echo h($label); ?></option><?php } ?></select></div>
</div></section>
<section class="group"><h2>Academic information</h2><div class="credits"><div class="field"><label class="label" for="credit_date">Total credits earned as on date</label><div class="date-row"><input class="control" type="text" name="credit_date" id="credit_date" value="<?php echo h($crdate); ?>" placeholder="DD/MM/YYYY"><button type="button" class="calendar-button" id="fieldDateTrigger_8" aria-label="Choose date">▦</button></div></div><div class="field"><label class="label" for="credits">Credits earned</label><input class="control" type="text" name="credits" id="credits" value="<?php echo h($crdts); ?>"></div><span class="unit">total credits</span></div></section>
<section class="group"><h2>Hostel &amp; category information</h2><div class="grid">
<div class="field"><label class="label" for="hostlier">Hosteller? <span class="star">*</span></label><select class="control" name="hostlier" id="hostlier"><option value=""></option><?php foreach(array('Y','N') as $o){ ?><option value="<?php echo h($o); ?>"<?php echo sel($hosteller,$o); ?>><?php echo h($o); ?></option><?php } ?></select></div>
<div class="field"><label class="label" for="hostel_dues">If hosteller, dues cleared?</label><select class="control" name="hostel_dues" id="hostel_dues"><option value=""></option><?php foreach(array('Y','N') as $o){ ?><option value="<?php echo h($o); ?>"<?php echo sel($hosteldues,$o); ?>><?php echo h($o); ?></option><?php } ?></select></div>
<div class="field"><label class="label" for="scst">Whether belongs to SC/ST/OEC <span class="star">*</span></label><select class="control" name="scst" id="scst"><option value=""></option><?php foreach(array('Y','N') as $o){ ?><option value="<?php echo h($o); ?>"<?php echo sel($scst,$o); ?>><?php echo h($o); ?></option><?php } ?></select></div>
</div></section>
<section class="group"><h2>Contact &amp; address</h2><div class="grid">
<div class="field full"><label class="label" for="present_address">Present address (hostellers: enter full hostel address) <span class="star">*</span></label><textarea class="control area" name="present_address" id="present_address"><?php echo h($presentad); ?></textarea></div>
<div class="field"><label class="label" for="present_phone">Phone (present address / hostel) <span class="star">*</span></label><input class="control" type="text" name="present_phone" id="present_phone" value="<?php echo h($phonepresent); ?>"></div>
<div class="field full"><label class="label" for="permanent_address">Permanent address <span class="star">*</span></label><textarea class="control area" name="permanent_address" id="permanent_address"><?php echo h($permad); ?></textarea></div>
<div class="field"><label class="label" for="parent_phone">Phone (parent) <span class="star">*</span></label><input class="control" type="text" name="parent_phone" id="parent_phone" value="<?php echo h($phoneparent); ?>"></div>
</div></section>
<div class="actions"><small>Please review your details before submitting.</small><input id="saveForm" class="submit" type="submit" value="Submit registration →"></div>
</form><aside class="side-card"><h2>Before you submit</h2><p>Check that your student details are correct and your selected semester and branch match your records.</p><ul><li>Enter your name in block letters.</li><li>Use a current phone number.</li><li>Hostellers should enter their full hostel address.</li><li>Enter the credit date as DD/MM/YYYY.</li></ul></aside></div></main>
<footer class="foot"><div class="foot-in"><strong>Model Engineering College, Thrikkakara</strong><span>Kochi, Kerala · PIN 682021</span></div></footer>
</body></html>