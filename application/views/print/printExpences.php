<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<style type="text/css">
     .page-break	{ display: block; page-break-before: always; }
    @media print {
         .page-break	{ display: block; page-break-before: always; }
        .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
            float: left;
        }
        .col-sm-12 {
            width: 100%;
        }
        .col-sm-11 {
            width: 91.66666667%;
        }
        .col-sm-10 {
            width: 83.33333333%;
        }
        .col-sm-9 {
            width: 75%;
        }
        .col-sm-8 {
            width: 66.66666667%;
        }
        .col-sm-7 {
            width: 58.33333333%;
        }
        .col-sm-6 {
            width: 50%;
        }
        .col-sm-5 {
            width: 41.66666667%;
        }
        .col-sm-4 {
            width: 33.33333333%;
        }
        .col-sm-3 {
            width: 25%;
        }
        .col-sm-2 {
            width: 16.66666667%;
        }
        .col-sm-1 {
            width: 8.33333333%;
        }
        .col-sm-pull-12 {
            right: 100%;
        }
        .col-sm-pull-11 {
            right: 91.66666667%;
        }
        .col-sm-pull-10 {
            right: 83.33333333%;
        }
        .col-sm-pull-9 {
            right: 75%;
        }
        .col-sm-pull-8 {
            right: 66.66666667%;
        }
        .col-sm-pull-7 {
            right: 58.33333333%;
        }
        .col-sm-pull-6 {
            right: 50%;
        }
        .col-sm-pull-5 {
            right: 41.66666667%;
        }
        .col-sm-pull-4 {
            right: 33.33333333%;
        }
        .col-sm-pull-3 {
            right: 25%;
        }
        .col-sm-pull-2 {
            right: 16.66666667%;
        }
        .col-sm-pull-1 {
            right: 8.33333333%;
        }
        .col-sm-pull-0 {
            right: auto;
        }
        .col-sm-push-12 {
            left: 100%;
        }
        .col-sm-push-11 {
            left: 91.66666667%;
        }
        .col-sm-push-10 {
            left: 83.33333333%;
        }
        .col-sm-push-9 {
            left: 75%;
        }
        .col-sm-push-8 {
            left: 66.66666667%;
        }
        .col-sm-push-7 {
            left: 58.33333333%;
        }
        .col-sm-push-6 {
            left: 50%;
        }
        .col-sm-push-5 {
            left: 41.66666667%;
        }
        .col-sm-push-4 {
            left: 33.33333333%;
        }
        .col-sm-push-3 {
            left: 25%;
        }
        .col-sm-push-2 {
            left: 16.66666667%;
        }
        .col-sm-push-1 {
            left: 8.33333333%;
        }
        .col-sm-push-0 {
            left: auto;
        }
        .col-sm-offset-12 {
            margin-left: 100%;
        }
        .col-sm-offset-11 {
            margin-left: 91.66666667%;
        }
        .col-sm-offset-10 {
            margin-left: 83.33333333%;
        }
        .col-sm-offset-9 {
            margin-left: 75%;
        }
        .col-sm-offset-8 {
            margin-left: 66.66666667%;
        }
        .col-sm-offset-7 {
            margin-left: 58.33333333%;
        }
        .col-sm-offset-6 {
            margin-left: 50%;
        }
        .col-sm-offset-5 {
            margin-left: 41.66666667%;
        }
        .col-sm-offset-4 {
            margin-left: 33.33333333%;
        }
        .col-sm-offset-3 {
            margin-left: 25%;
        }
        .col-sm-offset-2 {
            margin-left: 16.66666667%;
        }
        .col-sm-offset-1 {
            margin-left: 8.33333333%;
        }
        .col-sm-offset-0 {
            margin-left: 0%;
        }
        .visible-xs {
            display: none !important;
        }
        .hidden-xs {
            display: block !important;
        }
        table.hidden-xs {
            display: table;
        }
        tr.hidden-xs {
            display: table-row !important;
        }
        th.hidden-xs,
        td.hidden-xs {
            display: table-cell !important;
        }
        .hidden-xs.hidden-print {
            display: none !important;
        }
        .hidden-sm {
            display: none !important;
        }
        .visible-sm {
            display: block !important;
        }
        table.visible-sm {
            display: table;
        }
        tr.visible-sm {
            display: table-row !important;
        }
        th.visible-sm,
        td.visible-sm {
            display: table-cell !important;
        }
    }
         .voucher-wrapper{
    border:2px solid #000;
    border-radius:15px;
    overflow:hidden;
}

.voucher-table{
    width:100%;
    border-collapse:collapse;
}

.voucher-table td{
    border:1px solid #000;
    padding:8px;
    font-size:16px;
}

.debit-box{
    height:120px;
    vertical-align:top;
}

.amount-box{
    text-align:right;
    font-size:20px;
    font-weight:bold;
    vertical-align:top;
}

.sign-box{
    height:100px;
    text-align:center;
    vertical-align:bottom;
    font-weight:bold;
}
</style>

<html lang="en">
    <head>
        <title>Invoice</title>
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/AdminLTE.min.css">
    </head>
    <body>       
    <!--i have removed old code from here added in dev file you want check dev file same file changed due to proper vochar and added styles also 12-06-26-->
        <div class="container">
    <div class="row">
        <div id="content" class="col-lg-12 col-sm-12">

            <?php
            $img = $this->setting_model->get_receiptheader();
            ?>

            <div class="voucher-wrapper">

                <table class="voucher-table">

                    <!-- SCHOOL HEADER -->
                    <tr>
                        <td colspan="3" style="padding:0;">
                            <img src="<?php echo base_url(); ?>/uploads/print_headerfooter/student_receipt/<?php echo $img; ?>"
                                 style="width:100%;height:100px;">
                        </td>
                    </tr>

                    <!-- VOUCHER NO / DATE -->
                    <tr>
                        <td width="50%">
                            <strong>Voucher No :</strong>
                            <?php echo $expences['invoice_no']; ?>
                        </td>

                        <td colspan="2" align="center">
                            <strong>Date :</strong>

                            <?php
                            echo date(
                                $this->customlib->getSchoolDateFormat(),
                                $this->customlib->dateyyyymmddTodateformat($expences['date'])
                            );
                            ?>
                        </td>
                    </tr>

                    <!-- ACCOUNT CATEGORY -->
                    <tr>
                        <td colspan="3">
                            <strong>Account Category :</strong>
                            <?php echo $expences['exp_category']; ?>
                        </td>
                    </tr>

                    <!-- DEBIT HEADER -->
                    <tr>
                        <td width="75%">
                            <strong><u>DEBIT</u></strong>
                        </td>

                        <td colspan="2" align="center">
                            <strong>Amount (Rs.)</strong>
                        </td>
                    </tr>

                    <!-- DESCRIPTION + AMOUNT -->
                    <tr>
                        <td class="debit-box">

                            <strong>Paid To :</strong>
                            <?php echo $expences['name']; ?>

                            <br><br>

                            <?php echo $expences['description']; ?>

                        </td>

                        <td colspan="2" class="amount-box">
                            <?php echo number_format($expences['amount'], 2); ?>
                        </td>
                    </tr>

                    <!-- TOTAL -->
                    <tr>
                        <td align="right">
                            <strong>TOTAL</strong>
                        </td>

                        <td colspan="2" class="amount-box">
                            <?php echo number_format($expences['amount'], 2); ?>
                        </td>
                    </tr>

                    <!-- AMOUNT IN WORDS -->
                    <tr>
                        <td colspan="3">
                            <strong>Total Amount (In Words) :</strong>

                            <?php
                            echo ucfirst(
                                convert_number_to_words(
                                    (int)$expences['amount']
                                )
                            ) . " only";
                            ?>
                        </td>
                    </tr>

                    <!-- SIGNATURES -->
                  <tr>
    <td colspan="3" style="padding:20px 10px;">

        <table width="100%" border="0">
            <tr>
                <td align="center" width="33%">
                    Approved By
                </td>

                <td align="center" width="33%">
                    Prepared By
                </td>

                <td align="center" width="34%">
                    Payment Received By
                </td>
            </tr>

            <tr>
                <td align="center" style="padding-top:40px;">
                    --------------------
                </td>

                <td align="center" style="padding-top:40px;">
                    --------------------
                </td>

                <td align="center" style="padding-top:40px;">
                    --------------------
                </td>
            </tr>
        </table>

    </td>
</tr>

                </table>

            </div>

        </div>
    </div>
</div>
        <div class="clearfix"></div>
        <footer>           
        </footer>
    </body>
</html>
