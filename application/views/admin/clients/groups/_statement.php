<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- <div class="d-flex  justify-content-end"> -->

<div class="col-md-5 mt-3 mb-3">
  <div class=" mb-3">
    <div class="card-body">
      <h4 class="card-title mb-1"><?php echo _l('account_summary'); ?></h4>
      <p class="text-muted fs--1"><?php echo _l('statement_from_to',array($from,$to)); ?></p>

      <div>
        <div class="d-flex justify-content-between">
          <p class="text-body fw-semibold"><?php echo _l('statement_beginning_balance'); ?> :</p>
          <p class="text-body-emphasis fw-semibold"><?php echo app_format_money($statement['beginning_balance'], $statement['currency']); ?></p>
        </div>
        <div class="d-flex justify-content-between">
          <p class="text-body fw-semibold"><?php echo _l('invoiced_amount'); ?> :</p>
          <p class="text-danger fw-semibold"><?php echo app_format_money($statement['invoiced_amount'], $statement['currency']); ?></p>
        </div>
        <div class="d-flex justify-content-between">
          <p class="text-body fw-semibold"><?php echo _l('amount_paid'); ?> :</p>
          <p class="text-body-emphasis fw-semibold"><?php echo app_format_money($statement['amount_paid'], $statement['currency']); ?></p>
        </div>
      </div>
      <div class="d-flex justify-content-between border-top border-translucent border-dashed pt-4">
        <h5 class="mb-0"><?php echo _l('balance_due'); ?> :</h5>
        <h5 class="mb-0"><?php echo app_format_money($statement['balance_due'], $statement['currency']); ?></h5>
      </div>
    </div>
  </div>
<!-- </div> -->
</div>
<div class="col-md-12 mt-4">
  <div class="text-center bold padding-10 fs--1">
    <?php echo _l('customer_statement_info',array($from,$to)); ?>
  </div>
  <div id="orderTable" data-list="{&quot;valueNames&quot;:[&quot;products&quot;,&quot;color&quot;,&quot;size&quot;,&quot;price&quot;,&quot;quantity&quot;,&quot;total&quot;],&quot;page&quot;:10}">
        <div class="table-responsive scrollbar">
          <table class="table fs--1 mb-0 border-top border-200">
            <thead>
              <tr style=" text-transform: uppercase ; ">
                <th class="sort white-space-nowrap align-middle" scope="col" style="min-width:150px;" data-sort="products"><?php echo _l('statement_heading_date'); ?></th>
                <th class="sort align-middle ps-4" scope="col" data-sort="color" style="width:450px;"><?php echo _l('statement_heading_details'); ?></th>
                <th class="sort align-middle ps-4" scope="col" data-sort="size" style="width:250px;"><?php echo _l('statement_heading_amount'); ?></th>
                <th class="sort align-middle text-end ps-4" scope="col" data-sort="price" style="width:150px;"><?php echo _l('statement_heading_payments'); ?></th>
                <th class="sort align-middle text-end ps-4" scope="col" data-sort="quantity" style="width:200px;"><?php echo _l('statement_heading_balance'); ?></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><?php echo $from; ?></td>
                <td><?php echo _l('statement_beginning_balance'); ?></td>
                <td class="text-right"><?php echo app_format_money($statement['beginning_balance'], $statement['currency'], true); ?></td>
                <td></td>
                <td class="text-right"><?php echo app_format_money($statement['beginning_balance'], $statement['currency'], true); ?></td>
              </tr>
              <?php
              $tmpBeginningBalance = $statement['beginning_balance'];
              foreach($statement['result'] as $data){ ?>
                <tr>
                  <td><?php echo _d($data['date']); ?></td>
                  <td>
                    <?php
                    if(isset($data['invoice_id'])) {
                      echo _l('statement_invoice_details',array('<a href="'.admin_url('invoices/list_invoices/'.$data['invoice_id']).'" target="_blank">'.format_invoice_number($data['invoice_id']).'</a>',_d($data['duedate'])));
                    } else if(isset($data['payment_id'])){
                    echo _l('statement_payment_details',array('<a href="'.admin_url('payments/payment/'.$data['payment_id']).'" target="_blank">'.'#'.$data['payment_id'].'</a>',format_invoice_number($data['payment_invoice_id'])));
                  } else if(isset($data['credit_note_id'])) {
                    echo _l('statement_credit_note_details',array('<a href="'.admin_url('credit_notes/list_credit_notes/'.$data['credit_note_id']).'" target="_blank">'.format_credit_note_number($data['credit_note_id']).'</a>'));
                  } else if(isset($data['credit_id'])) {
                    echo _l('statement_credits_applied_details',array(
                      '<a href="'.admin_url('credit_notes/list_credit_notes/'.$data['credit_applied_credit_note_id']).'" target="_blank">'.format_credit_note_number($data['credit_applied_credit_note_id']).'</a>',
                      app_format_money($data['credit_amount'], $statement['currency'], true),
                      format_invoice_number($data['credit_invoice_id'])
                    )
                  );
                  } else if(isset($data['credit_note_refund_id'])) {
                    echo _l('statement_credit_note_refund', format_credit_note_number($data['refund_credit_note_id']));
                  }
                  ?>
                </td>
                <td class="text-right">
                  <?php
                  if(isset($data['invoice_id'])) {
                    echo app_format_money($data['invoice_amount'], $statement['currency'], true);
                  } else if(isset($data['credit_note_id'])) {
                    echo app_format_money($data['credit_note_amount'], $statement['currency'], true);
                  }
                  ?>
                </td>
                <td class="text-right">
                  <?php
                  if(isset($data['payment_id'])) {
                    echo app_format_money($data['payment_total'], $statement['currency'], true);
                  } else if(isset($data['credit_note_refund_id'])) {
                    echo app_format_money($data['refund_amount'], $statement['currency'], true);
                  }
                  ?>
                </td>
                <td class="text-right">
                  <?php
                  if(isset($data['invoice_id'])) {
                    $tmpBeginningBalance = ($tmpBeginningBalance + $data['invoice_amount']);
                  } else if(isset($data['payment_id'])){
                    $tmpBeginningBalance = ($tmpBeginningBalance - $data['payment_total']);
                  } else if(isset($data['credit_note_id'])) {
                    $tmpBeginningBalance = ($tmpBeginningBalance - $data['credit_note_amount']);
                  } else if(isset($data['credit_note_refund_id'])) {
                    $tmpBeginningBalance = ($tmpBeginningBalance + $data['refund_amount']);
                  }
                  if(!isset($data['credit_id'])){
                      echo app_format_money($tmpBeginningBalance, $statement['currency'], true);
                  }
                  ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
          </table>
        </div>
        <div class="d-flex flex-between-center py-3 border-bottom mb-6">
        <p class="text-1100 fw-semi-bold lh-sm mb-0"><?php echo _l('balance_due'); ?> :</p>
        <p class="text-1100 fw-bold lh-sm mb-0"><?php echo app_format_money($statement['balance_due'], $statement['currency']); ?></p>
      </div>
    </div>
</div>
