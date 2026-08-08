<?php
global $base_url;

if (!$data) {
?>
    <div class="alert alert-warning">Invoice not found.</div>
<?php
    return;
}
?>

<div class="col-12">
    <section class="m-card invoice-shell" data-invoice-id="<?= (int) $data->id ?>">
        <header class="m-card__header invoice-toolbar">
            <div>
                <h2 class="m-card__title">Invoice</h2>
                <p class="m-card__subtitle">Generated automatically from the placed order.</p>
            </div>

            <div class="invoice-actions">
                <a href="<?= $base_url ?>/order" class="m-btn m-btn--ghost">
                    <i class="fa-solid fa-arrow-left"></i>
                    Orders
                </a>
                <button type="button" class="m-btn m-btn--ghost" id="printInvoice">
                    <i class="fa-solid fa-print"></i>
                    Print
                </button>
            </div>
        </header>

        <div id="invoiceStatus" class="alert alert-info">Loading invoice...</div>

        <div id="invoiceContent" class="invoice-document" style="display:none;">

            <div class="invoice-banner">
               <img src="<?= $base_url ?>/assets/images/logo.png"
     class="invoice-logo"
     alt="NH Sports International">
                <div class="invoice-company-info">

    <div class="invoice-company-name">
        <?= htmlspecialchars(COMPANY_NAME) ?>
    </div>

    <!-- Invoice Status Badge -->
    <div id="invoiceBadge" class="invoice-status"></div>

    <div class="invoice-company-contact">
        <span><i class="fa-solid fa-location-dot"></i>
            <?= htmlspecialchars(COMPANY_ADDRESS_LINE1) ?>
            <?= htmlspecialchars(COMPANY_ADDRESS_LINE2) ?>
        </span>

        <span><i class="fa-solid fa-phone"></i>
            <?= htmlspecialchars(COMPANY_PHONE) ?>
        </span>
    </div>

</div>
            </div>

            <div class="invoice-parties">
                <div class="invoice-box">
                    <div class="invoice-box-title">FROM,</div>
                   <div class="invoice-box-body" id="companyBlock">
                        <div><?= htmlspecialchars(SENDER_NAME) ?></div>
                        <div><?= htmlspecialchars(SENDER_ADDRESS_LINE1) ?></div>
                        <div><?= htmlspecialchars(SENDER_ADDRESS_LINE2) ?></div>
                        <div class="invoice-link">PHONE NO: <?= htmlspecialchars(SENDER_PHONE) ?></div>
                    </div>
                </div>

                <div class="invoice-box">
                    <div class="invoice-box-title">TO,</div>
                    <div class="invoice-box-body" id="customerBlock"></div>
                </div>

                <div class="invoice-meta-table">
                    <table>
                        <tr>
                            <th colspan="2" class="invoice-meta-heading">INVOICE</th>
                        </tr>
                        <tr>
                            <th>INVOICE #</th>
                            <th>DATE</th>
                        </tr>
                        <tr>
                            <td id="metaInvoiceNumber"></td>
                            <td id="metaInvoiceDate"></td>
                        </tr>
                        <tr>
                            <th>CUSTOMER ID</th>
                            <th>TERMS</th>
                        </tr>
                        <tr>
                            <td id="metaCustomerId"></td>
                            <td id="metaTerms"></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered invoice-table">
                    <thead>
                        <tr>
                            <th>DESCRIPTION</th>
                            <th class="text-end">QTY</th>
                            <th class="text-end">UNIT PRICE</th>
                            <th class="text-end">AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody id="invoiceItems"></tbody>
                </table>
            </div>

            <div class="invoice-total-wrap">
                <table class="invoice-totals">
                    <tr>
                        <td>Discount</td>
                        <td id="discountAmount" class="text-end"></td>
                    </tr>
                    <tr>
                        <td>VAT</td>
                        <td id="vatAmount" class="text-end"></td>
                    </tr>
                    <tr class="grand-row">
                        <td>TOTAL DUE</td>
                        <td id="totalPayable" class="text-end"></td>
                    </tr>
                    <tr>
                        <td>Paid</td>
                        <td id="paidAmount" class="text-end"></td>
                    </tr>
                    <tr class="due-row">
                        <td>Balance Due</td>
                        <td id="balanceDue" class="text-end"></td>
                    </tr>
                </table>
            </div>

            <div class="invoice-due-word">
                <strong>DUE IN WORD:</strong> <span id="dueInWord"></span>
            </div>

            <div class="invoice-shipping">
                <div>NO. OF PACKAGE : <span id="shipPackages"></span></div>
                <div>COURIER NAME : <span id="shipCourier"></span></div>
                <div>TRACKING NO : <span id="shipTracking"></span></div>
                <div>WEIGHT : <span id="shipWeight"></span></div>
            </div>

            <div class="invoice-signature">
                <div class="invoice-signature-line">&nbsp;</div>
                <div>Authorized Signature</div>
            </div>

            <div class="invoice-footer">
                <div><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars(COMPANY_EMAIL) ?></div>
                <div><i class="fa-brands fa-facebook"></i> <?= htmlspecialchars(COMPANY_FACEBOOK) ?></div>
            </div>
        </div>
    </section>
</div>

<style>
    .invoice-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .invoice-document {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 28px;
        color: #111827;
    }

    .invoice-banner {
        display: flex;
        align-items: center;
        gap: 16px;
        border-bottom: 2px solid #111827;
        padding-bottom: 18px;
        margin-bottom: 22px;
    }

    .invoice-logo-badge {
        height: 56px;
        width: 56px;
        min-width: 56px;
        border-radius: 10px;
        background: linear-gradient(135deg, #1d4ed8, #111827);
        color: #fff;
        font-size: 20px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        letter-spacing: 1px;
    }
    .invoice-logo{
    width:70px;
    height:70px;
    object-fit:contain;
}

    .invoice-company-name {
        font-size: 22px;
        font-weight: 800;
    }
    .invoice-status{
    display:inline-block;
    margin-top:8px;
    padding:6px 14px;
    border-radius:20px;
    color:#fff;
    font-size:12px;
    font-weight:bold;
}

.invoice-status.paid{
    background:#16a34a;
}

.invoice-status.partial{
    background:#f59e0b;
}

.invoice-status.pending{
    background:#dc2626;
}

    .invoice-company-contact {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        color: #4b5563;
        font-size: 13px;
        margin-top: 4px;
    }

    .invoice-parties {
        display: grid;
        grid-template-columns: 1fr 1fr 260px;
        gap: 16px;
        margin-bottom: 22px;
        align-items: start;
    }

    .invoice-box {
        border: 1px solid #111827;
    }

    .invoice-box-title {
        background: #e5e7eb;
        font-weight: 700;
        padding: 6px 10px;
        border-bottom: 1px solid #111827;
    }

    .invoice-box-body {
        padding: 8px 10px;
        font-size: 13px;
        line-height: 1.6;
    }

    .invoice-link {
        color: #1d4ed8;
    }

    .invoice-meta-table table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #111827;
    }

    .invoice-meta-table th,
    .invoice-meta-table td {
        border: 1px solid #111827;
        padding: 6px 8px;
        font-size: 13px;
        text-align: center;
    }

    .invoice-meta-heading {
        font-size: 20px;
        font-weight: 800;
        background: #111827;
        color: #fff;
    }

    table.invoice-table {
        margin-bottom: 4px;
    }

    .invoice-table th {
        background: #111827;
        color: #fff;
    }

    .invoice-table tbody tr:nth-child(odd) {
        background: #eef6e9;
    }

    .invoice-table .text-end {
        text-align: right;
    }

    .invoice-total-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 6px;
    }

    .invoice-totals {
        min-width: 320px;
    }

    .invoice-totals td {
        padding: 6px 4px;
        border-bottom: 1px solid #e5e7eb;
    }

    .grand-row,
    .due-row {
        font-weight: 800;
        font-size: 15px;
    }

    .invoice-due-word {
        margin-top: 16px;
        font-size: 13px;
        font-style: italic;
    }

    .invoice-shipping {
        margin-top: 26px;
        display: grid;
        gap: 6px;
        font-size: 13px;
    }

    .invoice-signature {
        margin-top: 30px;
        text-align: right;
        font-size: 13px;
        font-weight: 600;
    }

    .invoice-signature-line {
        width: 220px;
        border-bottom: 1px solid #111827;
        margin-left: auto;
        margin-bottom: 6px;
        height: 34px;
    }

    .invoice-footer {
        margin-top: 30px;
        border-top: 1px solid #e5e7eb;
        padding-top: 14px;
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
        font-size: 13px;
        color: #4b5563;
    }

    @media (max-width: 768px) {
        .invoice-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .invoice-banner {
            flex-direction: column;
            align-items: flex-start;
        }

        .invoice-parties {
            grid-template-columns: 1fr;
        }

        .invoice-totals {
            min-width: 100%;
        }

        .invoice-signature {
            text-align: left;
        }

        .invoice-signature-line {
            margin-left: 0;
        }
    }

    @media print {
        .header-desktop,
        .menu-sidebar,
        .invoice-toolbar,
        .copyright,
        #invoiceStatus {
            display: none !important;
        }

        .page-container,
        .main-content {
            margin: 0 !important;
            padding: 0 !important;
        }

        .invoice-document {
            border: 0;
            padding: 0;
        }
    }
</style>

<script>
    window.INVOICE_API_URL = "<?= $base_url ?>/api/invoice/find/<?= (int) $data->id ?>";
</script>