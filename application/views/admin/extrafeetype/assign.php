<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i>Extra Fee
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i>
                            <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('admin/extrafeetype/assign/' . $id) ?>"
                            method="post" class="row">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('class'); ?></label>
                                    <select autofocus="" id="class_id" name="class_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($classlist as $class) {
                                            ?>
                                        <option value="<?php echo $class['id'] ?>"
                                            <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>>
                                            <?php echo $class['class'] ?></option>
                                        <?php
                                            $count++;
                                        }
                                        ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('section'); ?></label>
                                    <select id="section_id" name="section_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="submit" name="search" value="search_filter"
                                        class="btn btn-primary pull-right btn-sm checkbox-toggle"><i
                                            class="fa fa-search"></i>
                                        <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </form>

                    </div>

                    <form method="post" action="<?php echo site_url('admin/extrafeetype/create_extra_fee'); ?>"
                        id="assign_form">

                        <?php if (!empty($resultlist)) { ?>
                        <?php echo $this->customlib->getCSRF(); ?>

                        <!-- Extra Fee Type -->
                        <input type="hidden" name="extra_fee_type_id" value="<?php echo $id; ?>">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th width="40">
                                            <input type="checkbox" id="select_all">
                                        </th>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                        <th><?php echo $this->lang->line('student_name'); ?></th>
                                        <th><?php echo $this->lang->line('class'); ?></th>
                                        <th width="150">Extra Fee Amount</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php 
                    foreach ($resultlist as $student) {

                        $checked  = !empty($student['feetype_id']) ? 'checked' : '';
$paid     = (float) ($student['paid_amount'] ?? 0);
$assigned = (float) ($student['extra_fee_amount'] ?? 0);
$disabled = ($paid > 0 ? 'disabled' : '');

                ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="student-check" name="student_session_id[]"
                                                value="<?php echo $student['student_session_id']; ?>"
                                                <?php echo $checked; ?> <?php echo $disabled; ?>>
                                            <input type="hidden"
       name="student_ids[<?= $student['student_session_id'] ?>]"
       value="<?= $student['student_id'] ?>">

                                        </td>

                                        <td><?php echo $student['admission_no']; ?></td>

                                        <td>
                                            <?php
                            echo $this->customlib->getFullName(
                                $student['firstname'],
                                $student['middlename'],
                                $student['lastname'],
                                $sch_setting->middlename,
                                $sch_setting->lastname
                            );
                            ?>
                                        </td>

                                        <td><?php echo $student['class'].' ('.$student['section'].')'; ?></td>

                                        <td>
                                            <input type="number"
       class="form-control extra-fee-input"
       name="extra_fee_amount[<?= $student['student_session_id'] ?>]"
       value="<?= $assigned ?>"
       min="<?= $paid ?>"
       step="0.01">
       <small class="text-muted">
    Paid: <?= number_format($paid, 2) ?>
    <?php if ($student['due_amount'] > 0): ?>
        | Due: <?= number_format($student['due_amount'], 2) ?>
    <?php else: ?>
        | Fully Paid
    <?php endif; ?>
</small>

                                        </td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>

                        <button type="submit" class="btn btn-primary pull-right allot-fees"
                            data-loading-text="<i class='fa fa-spinner fa-spin'></i> Please wait...">
                            <?php echo $this->lang->line('save'); ?>
                        </button>
                        <?php } ?>
                    </form>

                </div>
            </div>

        </div>

    </section>
</div>

<script type="text/javascript">

function getSectionByClass(class_id, section_id) {
    if (class_id != "" && section_id != "") {
        $('#section_id').html("");
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "GET",
            url: base_url + "sections/getByClass",
            data: {
                'class_id': class_id
            },
            dataType: "json",
            success: function(data) {
                $.each(data, function(i, obj) {
                    var sel = "";
                    if (section_id == obj.section_id) {
                        sel = "selected";
                    }
                    div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section +
                        "</option>";
                });
                $('#section_id').append(div_data);
            }
        });
    }
}

$(document).ready(function() {
    var class_id = $('#class_id').val();
    var section_id = '<?php echo set_value('section_id') ?>';
    getSectionByClass(class_id, section_id);
    $(document).on('change', '#class_id', function(e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $.ajax({
            type: "GET",
            url: base_url + "sections/getByClass",
            data: {
                'class_id': class_id
            },
            dataType: "json",
            success: function(data) {
                $.each(data, function(i, obj) {
                    div_data += "<option value=" + obj.section_id + ">" + obj
                        .section + "</option>";
                });
                $('#section_id').append(div_data);
            }
        });
    });
});

// $("#assign_form").submit(function() {
//     return confirm('<?php echo $this->lang->line('are_you_sure'); ?>');
// });

$('#assign_form').on('submit', function (e) {
    e.preventDefault();

    if ($('.student-check:checked').length === 0) {
        alert('Please select at least one student.');
        return;
    }

    if (!confirm('<?php echo $this->lang->line('are_you_sure'); ?>')) {
        return;
    }

    var $btn = $('.allot-fees');
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

    $.ajax({
        url: $('#assign_form').attr('action'),
        type: 'POST',
        dataType: 'json',
        data: $('#assign_form').serialize(),

        success: function (res) {
            if (res.status === 'success') {
                successMsg(res.message);
            } else {
                errorMsg(res.message);
            }
        },

        error: function () {
            errorMsg('Something went wrong. Please try again.');
        },

        complete: function () {
            $btn.prop('disabled', false).html('<?php echo $this->lang->line('save'); ?>');
        }
    });
});
</script>
<script>
/* Select all */
$('#select_all').on('change', function() {
    $('.student-check:not(:disabled)').prop('checked', this.checked);
});

/* Auto-check when amount entered */
$(document).on('input', '.extra-fee-input', function() {
    let row = $(this).closest('tr');
    let checkbox = row.find('.student-check');

    if ($(this).val() > 0 && !checkbox.prop('disabled')) {
        checkbox.prop('checked', true);
    }
});

/* Prevent submit without any selection */
$('#assign_form').on('submit', function() {
    if ($('.student-check:checked').length === 0) {
        alert('Please select at least one student.');
        return false;
    }
});
</script>