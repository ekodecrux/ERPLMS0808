<style type="text/css">
    .lead_template {

        font-size: 16px;
        font-weight: 300;
        line-height: 1.4;
        padding: 0px;
        margin-bottom: 5px;
    }
    .lead_template_variable {
        font-size: 16px;
        font-weight: 300;
        line-height: 1.4;
        padding: 0px;
        margin-bottom: 5px;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <p class="lead_template"><?php echo $this->lang->line($record->type); ?></p>
        <input type="hidden" name="temp_id" value="<?php echo $record->id; ?>">
        <div class="form-group">
            <label for="template_id"><?php echo $this->lang->line('template_id'); ?></label>
            <input id="template_id" name="template_id" class="form-control" value="<?php echo $record->template_id; ?>">
           
            
        </div>
        <div class="form-group">
            <label for="form_message"><?php echo $this->lang->line('template'); ?></label>
            <textarea id="form_message" name="template_message" class="form-control" rows="7"><?php echo $record->template; ?></textarea>
            <div class="text text-danger template_message_error"></div>
            <div class="hide_in_read">
                <p class="lead_template_variable"><?php echo $this->lang->line('you_can_use_variables'); ?></p>

                <b>
                    <?php echo $record->variables; ?>
                </b>
            </div>
        </div>
        <br>
<h3>    For Meta SMS Only</h3>
        <!-- Priority -->
        <div class="form-group">
            <label for="temp_header">Temp Header</label>
            <input id="temp_header" name="temp_header" class="form-control"
                   value="<?php echo $record->temp_header; ?>">
        </div>
        
        <!-- Variables -->
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Variable 1</label>
                    <input name="variable_1" class="form-control"
                           value="<?php echo $record->variable_1; ?>">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Variable 2</label>
                    <input name="variable_2" class="form-control"
                           value="<?php echo $record->variable_2; ?>">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Variable 3</label>
                    <input name="variable_3" class="form-control"
                           value="<?php echo $record->variable_3; ?>">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Variable 4</label>
                    <input name="variable_4" class="form-control"
                           value="<?php echo $record->variable_4; ?>">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Variable 5</label>
                    <input name="variable_5" class="form-control"
                           value="<?php echo $record->variable_5; ?>">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Variable 6</label>
                    <input name="variable_6" class="form-control"
                           value="<?php echo $record->variable_6; ?>">
                </div>
            </div>
        </div>
    </div>

</div>