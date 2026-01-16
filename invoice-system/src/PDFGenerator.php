<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;

/**
 * PDFGenerator - Generate PDF invoices
 */
class PDFGenerator
{

    /**
     * Generate PDF from invoice
     *
     * @param Invoice $invoice
     * @return string PDF binary content
     * @throws Exception
     */
    public function generatePDF($invoice)
    {
        if (!$invoice) {
            throw new Exception("Invalid invoice provided");
        }

        $html = $this->generateHTML($invoice);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /**
     * Generate HTML version of invoice
     *
     * @param Invoice $invoice
     * @return string HTML content
     */
    private function generateHTML($invoice)
    {
        $html = '<html><head><meta charset="UTF-8"><title>Invoice</title>';
        $html .= '<style>
            body { font-family: DejaVu Sans, sans-serif; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
            th { background-color: #f4f4f4; }
        </style></head><body>';

        $html .= '<h1>Invoice #' . htmlspecialchars($invoice->getId()) . '</h1>';
        $html .= '<p><strong>Customer:</strong> ' . htmlspecialchars($invoice->getCustomer()) . '</p>';

        $html .= '<table>';
        $html .= '<tr><th>Item</th><th>Price</th><th>Quantity</th><th>Total</th></tr>';

        foreach ($invoice->getItems() as $item) {
            $qty = $item['quantity'] ?? $item['qty'];
            $lineTotal = $item['price'] * $qty;

            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($item['name']) . '</td>';
            $html .= '<td>$' . number_format($item['price'], 2) . '</td>';
            $html .= '<td>' . $qty . '</td>';
            $html .= '<td>$' . number_format($lineTotal, 2) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';

        $html .= '<p><strong>Total: $' . number_format($invoice->getTotal(), 2) . '</strong></p>';
        $html .= '</body></html>';

        return $html;
    }

    /**
     * Export invoice as HTML
     *
     * @param Invoice $invoice
     * @return string HTML file path
     */
    public function exportHTML($invoice)
    {
        $html = $this->generateHTML($invoice);
        $filename = 'invoice_' . $invoice->getId() . '.html';
        file_put_contents($filename, $html);
        return $filename;
    }
}
