<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-bus"></i> <?php echo $this->lang->line('history'); ?></h1>
    </section>
    <section class="content">
        <div class="row">

            <div class="box box-primary" id="vehicle">
                <div class="box-header ptbnull">
                    <h3 class="box-title titlefix"><?php echo $this->lang->line('vehicle_list'); ?></h3>
                </div>
                <div class="box-body">
                    <div class="mailbox-controls">                         
                        <div class="pull-right">
                        </div>
                    </div>
                    <div class="mailbox-messages table-responsive">
                        <div class="download_label"><?php echo $this->lang->line('vehicle_list'); ?></div>
                        <table class="table table-striped table-bordered table-hover example">
                            <thead>
                                <tr>
                                    <th><?php echo $this->lang->line('event'); ?></th>
                                    <th><?php echo $this->lang->line('place'); ?></th>
                                    <th><?php echo $this->lang->line('Date'); ?></th>
                                    <th><?php echo $this->lang->line('time'); ?></th>
                                    <th class="text-right no-print"><?php echo $this->lang->line('action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                    
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>