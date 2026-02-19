<?= $this->Html->css('checkout') ?>

<div class="checkout">
    <div class="success-box">

        <!-- Checkmark Icon -->
        <div class="checkmark">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                <path class="checkmark-check" fill="none" d="M14 27l7 7 16-16"/>
            </svg>
        </div>

        <!-- Success Message -->
        <h2>Order Placed Successfully 🎉</h2>
        <p>Your order has been saved.</p>

        <!-- Action Buttons -->
        <div class="success-actions">
    <!-- Print Receipt Button -->
    <button id="printReceiptBtn" class="btn-print">
        Print / Download Receipt
    </button>

            <!-- Back to Shop -->
            <a href="<?= $this->Url->build(['controller'=>'Shop','action'=>'index']) ?>" class="btn-return">
                Back to Shop
            </a>
        </div>

    </div>
</div>


<div class="receipt" style="display:none;" id="receiptBox">

    <!-- LOGO PLACEHOLDER -->
    <div class="center">
        <img src="/grocery-market-system/img/logo2.png" width="190" alt="Logo">
        <h3>FARMÉ</h3>
        <p>GROCERY MARKET<br>
        Kuala Lumpur, Malaysia</p>
    </div>

    <hr>

    <p>
        Receipt No: <?= $order->order_id ?><br>
        Date: <?= date('d/m/Y H:i', strtotime($order->order_date)) ?><br>
        Payment: <?= h($order->payment_method) ?>
    </p>

    <hr>

    <table>
        <?php foreach ($cart as $item): ?>
        <tr>
            <td colspan="3"><?= h($item['name']) ?></td>
        </tr>
        <tr>
            <td><?= $item['quantity'] ?> x <?= number_format($item['unit_price'], 2) ?></td>
            <td></td>
            <td class="right">
                RM <?= number_format($item['subtotal'], 2) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <table>
        <tr>
            <td><strong>TOTAL</strong></td>
            <td class="right">
                <strong>RM <?= number_format($total, 2) ?></strong>
            </td>
        </tr>
    </table>


<div class="center">
    <svg id="barcode"></svg>
    <p><?= $order->order_id ?></p>
</div>

    <hr>

    <div class="center">
        <p>Thank You For Shopping With Us!</p>
        <p>Please Come Again 😊</p>
    </div>

</div>

<script>
document.getElementById("printReceiptBtn").addEventListener("click", function () {

    var receiptContent = document.getElementById("receiptBox").innerHTML;

    var printWindow = window.open('', '', 'width=400,height=600');

    printWindow.document.write(`
        <html>
        <head>
            <title>Receipt</title>
            <style>
                body {
                    font-family: monospace;
                    padding: 20px;
                }
                table {
                    width: 100%;
                    font-size: 14px;
                }
                .right {
                    text-align: right;
                }
                hr {
                    border: none;
                    border-top: 1px dashed black;
                    margin: 10px 0;
                }
                .center {
                    text-align: center;
                }
            </style>
        </head>
        <body>
            ${receiptContent}
        </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
});
</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.getElementById('printReceiptBtn').addEventListener('click', () => {
    const receiptContent = document.getElementById('receiptContent').innerHTML;

    // Print
    const printWindow = window.open('', '', 'width=600,height=800');
    printWindow.document.write(`
        <html>
        <head>
            <title>Receipt</title>
            <style>
                body { font-family: 'Poppins', sans-serif; padding: 20px; }
                h1 { text-align: center; color: #27ae60; }
                .receipt-logo { max-width: 120px; display: block; margin: 0 auto 10px; }
                .receipt-item { display: flex; justify-content: space-between; margin-bottom: 10px; }
                .receipt-total { text-align: right; font-weight: bold; margin-top: 15px; }
                p { margin: 3px 0; }
            </style>
        </head>
        <body>${receiptContent}</body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();

    // Download PDF
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    doc.html(document.getElementById('receiptContent'), {
        callback: function(doc) {
            doc.save('receipt.pdf');
        },
        x: 10,
        y: 10,
        width: 180
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    JsBarcode("#barcode", "<?= $order->order_id ?>", {
        format: "CODE128",
        width: 2,
        height: 50,
        displayValue: false
    });
});
</script>


