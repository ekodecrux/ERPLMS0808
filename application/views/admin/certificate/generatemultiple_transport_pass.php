<style>
@media print{
    .pagebreak{ page-break-before:always; }
}

body{
    font-family: Arial, sans-serif;
    font-size:14px;
}

.pass-card{
    width:700px;
    border:2px solid #222;
    margin:15px auto;
    padding:0;
}

.header{
    text-align:center;
    border-bottom:2px solid #222;
    padding:10px;
}

.header h2{
    margin:0;
    color:#c40000;
    font-size:30px;
}

.header p{
    margin:5px 0 0;
    color:#c40000;
    font-size:18px;
    font-weight:bold;
}

.title{
    text-align:center;
    font-size:26px;
    font-weight:bold;
    padding:10px;
}

.content{
    padding:15px;
}

.left{
    width:72%;
    float:left;
}

.right{
    width:25%;
    float:right;
    text-align:center;
}

.right img{
    width:110px;
    height:110px;
    border-radius:6px;
    border:1px solid #999;
}

.row{
    margin-bottom:10px;
    clear:both;
}

.label{
    width:180px;
    display:inline-block;
    font-weight:bold;
}

.value{
    border-bottom:1px solid #000;
    min-width:250px;
    display:inline-block;
}

.smallbox{
    border:1px solid #000;
    padding:5px 20px;
    display:inline-block;
    min-width:70px;
    text-align:center;
}

.note{
    margin-top:20px;
    font-size:15px;
}

.footer{
    text-align:right;
    padding:25px 15px 10px;
    font-weight:bold;
    clear:both;
}
</style>

<?php foreach($students as $student){ ?>

<div class="pass-card pagebreak">

    <div class="header">
        <h2><?php echo $sch_settingdata->name; ?></h2>
        <p><?php echo $sch_settingdata->address; ?></p>
    </div>

    <div class="title">
        Transport Pass Session :- <?php echo $this->setting_model->getCurrentSessionName(); ?>
    </div>

    <div class="content">

        <div class="left">

            <div class="row">
    <span class="label">Route Station :</span>
    <span class="value"><?php echo $student['route_title']; ?></span>
</div>

<div class="row">
    <span class="label">Pickup Point :</span>
    <span class="value"><?php echo $student['pickup_name']; ?></span>
</div>

            <div class="row">
                <span class="label">Student Name :</span>
                <span class="value"><?php echo $student['firstname'].' '.$student['lastname']; ?></span>
            </div>

            <div class="row">
                <span class="label">Father Name :</span>
                <span class="value"><?php echo $student['father_name']; ?></span>
            </div>

            <div class="row">
                <span class="label">Mobile No :</span>
                <span class="value"><?php echo $student['mobileno']; ?></span>
            </div>

            <div class="row">
                <span class="label">Valid Up To :</span>
                <span class="value"><?php echo $valid_upto; ?></span>
            </div>

        </div>

        <div class="right">
            <img src="<?php echo base_url().$student['image']; ?>">
        </div>

        <div style="clear:both"></div>

        <div class="row" style="margin-top:20px;">
            <span class="label">Class :</span>
            <span class="smallbox"><?php echo $class['class']; ?></span>

            <span style="margin-left:10px;" class="label">Section :</span>
            <span class="smallbox"><?php echo $section['section']; ?></span>
        </div>

        <div class="note">
            <b>Note :-</b> Student must carry this pass daily while using school transport.
        </div>

    </div>

    <div class="footer">
        Signature 
    </div>

</div>

<?php } ?>