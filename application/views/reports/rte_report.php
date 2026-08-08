<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>

<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-bus"></i> <?php echo $this->lang->line('transport'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
       

                    <div class="">
                        <div class="box-header ptbnull"></div>
                        <div class="row" >
                            <div class="col-md-12" >
                                <a href="<?php base_url() ?>generate_rte_report" class="btn btn-primary" > Generate RTE Report </a>
                            </div>
                        </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>   
</div>  
</section>
</div>

<script>
<?php
if ($search_type == 'period') {
    ?>

        $(document).ready(function () {
            showdate('period');
        });

    <?php
}
?>

</script>