(function ($) {
    "use strict";

    function money(value) {
        return Number(value || 0).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function text(value) {
        return $("<div>").text(value || "").html();
    }

    function line(label, value) {
        if (!value) {
            return "";
        }

        return "<div><strong>" + text(label) + ":</strong> " + text(value) + "</div>";
    }

    var ONES = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten",
        "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", "Nineteen"];
    var TENS = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];

    function threeDigitsToWords(num) {
        var str = "";

        if (num >= 100) {
            str += ONES[Math.floor(num / 100)] + " Hundred ";
            num %= 100;
        }

        if (num >= 20) {
            str += TENS[Math.floor(num / 10)] + " ";
            num %= 10;
        }

        if (num > 0) {
            str += ONES[num] + " ";
        }

        return str;
    }

    function numberToWords(num) {
        num = Math.floor(Number(num) || 0);

        if (num === 0) {
            return "Zero";
        }

        var units = ["", "Thousand", "Million", "Billion"];
        var unitIndex = 0;
        var words = "";

        while (num > 0) {
            var chunk = num % 1000;

            if (chunk) {
                words = threeDigitsToWords(chunk) + units[unitIndex] + " " + words;
            }

            num = Math.floor(num / 1000);
            unitIndex++;
        }

        return words.replace(/\s+/g, " ").trim();
    }

    function amountToWords(amount) {
        amount = Number(amount || 0);
        var dollars = Math.floor(amount);
        var cents = Math.round((amount - dollars) * 100);

        var words = numberToWords(dollars) + " Dollar" + (dollars === 1 ? "" : "s");

        if (cents > 0) {
            words += " AND " + numberToWords(cents) + " Cent" + (cents === 1 ? "" : "s");
        }

        return words.toUpperCase() + " ONLY";
    }

    function renderInvoice(payload) {
        var invoice = payload;
        var items = payload.items || [];
        var rows = "";

     $("#metaInvoiceNumber").text(invoice.invoice_number || "");
$("#metaInvoiceDate").text(invoice.invoice_date || "");
$("#metaCustomerId").text(invoice.customer.id || "");
$("#metaTerms").text(invoice.status || "");
$("#invoiceBadge")
    .removeClass("paid partial pending")
    .addClass((invoice.status || "").toLowerCase())
    .text(invoice.status || "");
       $("#customerBlock").html(
    "<div><strong>" + text(invoice.customer.company || invoice.customer.name) + "</strong></div>" +
    line("Customer", invoice.customer.name) +
    line("Address", invoice.customer.address) +
    line("City", [invoice.customer.city, invoice.customer.country].filter(Boolean).join(", ")) +
    line("Email", invoice.customer.email) +
    line("Phone No", invoice.customer.phone)
);
$("#companyBlock").html(

    "<div><strong>" + text(invoice.company.name) + "</strong></div>" +

    "<div>" + text(invoice.company.address1) + "</div>" +

    "<div>" + text(invoice.company.address2) + "</div>" +

    "<div>" + text(invoice.company.email) + "</div>" +

    "<div class='invoice-link'>PHONE NO: " + text(invoice.company.phone) + "</div>"

);
        

        $.each(items, function (_, item) {
      var description = "";

description += "<strong>" + text(item.product_name) + "</strong>";

if(item.sku){
    description += "<br><small>SKU : " + text(item.sku) + "</small>";
}

if(item.size || item.color){
    description += "<br><small>";
    description += text(item.size || "");

    if(item.size && item.color){
        description += " / ";
    }

    description += text(item.color || "");
    description += "</small>";
}

rows += `
<tr>

<td>${description}</td>

<td class="text-end">${money(item.quantity)}</td>

<td class="text-end">${money(item.product_price)}</td>

<td class="text-end">${money(item.line_total)}</td>

</tr>
`;
        });

        $("#invoiceItems").html(rows);
       $("#discountAmount").text(money(invoice.discount));
$("#vatAmount").text(money(invoice.vat));
$("#totalPayable").text(money(invoice.total));
$("#paidAmount").text(money(invoice.paid));
$("#balanceDue").text(money(invoice.due));

       $("#dueInWord").text(amountToWords(invoice.total));

      $("#shipPackages").text(invoice.shipping.package || "");
$("#shipCourier").text(invoice.shipping.courier || "");
$("#shipTracking").text(invoice.shipping.tracking || "");
$("#shipWeight").text(invoice.shipping.weight || "");

        $("#invoiceStatus").hide();
        $("#invoiceContent").show();
    }

    $(function () {
        var $shell = $(".invoice-shell");

        if (!$shell.length) {
            return;
        }

        $.ajax({
            url: window.INVOICE_API_URL || ("../api/invoice/find/" + $shell.data("invoice-id")),
            method: "GET",
            dataType: "json"
        }).done(renderInvoice).fail(function () {
            $("#invoiceStatus")
                .removeClass("alert-info")
                .addClass("alert-danger")
                .text("Could not load invoice details.");
        });

        $("#printInvoice").on("click", function () {
            printInvoice();
        });

        function printInvoice() {
            var invoiceHtml = $("#invoiceContent").prop("outerHTML");

            var printCss =
                "body{font-family:Arial,Helvetica,sans-serif;color:#111827;margin:24px;}" +
                ".invoice-document{background:#fff;padding:0;}" +
                ".invoice-banner{display:flex;align-items:center;gap:16px;border-bottom:2px solid #111827;padding-bottom:18px;margin-bottom:22px;}" +
                ".invoice-logo-badge{height:56px;width:56px;min-width:56px;border-radius:10px;background:linear-gradient(135deg,#1d4ed8,#111827);color:#fff;font-size:20px;font-weight:800;display:flex;align-items:center;justify-content:center;letter-spacing:1px;}" +
                ".invoice-company-name{font-size:22px;font-weight:800;}" +
                ".invoice-company-contact{display:flex;gap:18px;flex-wrap:wrap;color:#4b5563;font-size:13px;margin-top:4px;}" +
                ".invoice-parties{display:grid;grid-template-columns:1fr 1fr 260px;gap:16px;margin-bottom:22px;align-items:start;}" +
                ".invoice-box{border:1px solid #111827;}" +
                ".invoice-box-title{background:#e5e7eb;font-weight:700;padding:6px 10px;border-bottom:1px solid #111827;}" +
                ".invoice-box-body{padding:8px 10px;font-size:13px;line-height:1.6;}" +
                ".invoice-link{color:#1d4ed8;}" +
                ".invoice-meta-table table{width:100%;border-collapse:collapse;border:1px solid #111827;}" +
                ".invoice-meta-table th,.invoice-meta-table td{border:1px solid #111827;padding:6px 8px;font-size:13px;text-align:center;}" +
                ".invoice-meta-heading{font-size:20px;font-weight:800;background:#111827;color:#fff;}" +
                "table{width:100%;border-collapse:collapse;}" +
                ".invoice-table{margin-bottom:4px;}" +
                ".invoice-table th,.invoice-table td{border:1px solid #e5e7eb;padding:8px;text-align:left;}" +
                ".invoice-table th{background:#111827;color:#fff;}" +
                ".invoice-table tbody tr:nth-child(odd){background:#eef6e9;}" +
                ".invoice-table .text-end{text-align:right;}" +
                ".invoice-total-wrap{display:flex;justify-content:flex-end;margin-top:6px;}" +
                ".invoice-totals{min-width:320px;}" +
                ".invoice-totals td{padding:6px 4px;border-bottom:1px solid #e5e7eb;}" +
                ".invoice-totals .text-end{text-align:right;}" +
                ".grand-row,.due-row{font-weight:800;font-size:15px;}" +
                ".invoice-due-word{margin-top:16px;font-size:13px;font-style:italic;}" +
                ".invoice-shipping{margin-top:26px;display:grid;gap:6px;font-size:13px;}" +
                ".invoice-signature{margin-top:30px;text-align:right;font-size:13px;font-weight:600;}" +
                ".invoice-signature-line{width:220px;border-bottom:1px solid #111827;margin-left:auto;margin-bottom:6px;height:34px;}" +
                ".invoice-footer{margin-top:30px;border-top:1px solid #e5e7eb;padding-top:14px;display:flex;gap:24px;flex-wrap:wrap;font-size:13px;color:#4b5563;}";

            var printWindow = window.open("", "_blank", "width=900,height=700");

            if (!printWindow) {
                window.alert("Please allow pop-ups to print the invoice.");
                return;
            }

            printWindow.document.open();
            printWindow.document.write(
                "<!DOCTYPE html><html><head><title>Invoice</title>" +
                "<meta charset=\"utf-8\">" +
                "<style>" + printCss + "</style>" +
                "</head><body>" + invoiceHtml + "</body></html>"
            );
            printWindow.document.close();

            printWindow.onload = function () {
                printWindow.focus();
                printWindow.print();
            };

            printWindow.onafterprint = function () {
                printWindow.close();
            };
        }
    });
})(jQuery);