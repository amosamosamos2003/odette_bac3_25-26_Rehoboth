<?php
/**
 * Classe de génération de factures PDF
 * Utilise TCPDF
 */

require_once APP_PATH . '/vendor/autoload.php';

class InvoicePDF {
    private $pdf;
    public const CURRENCY = 'CDF';
    
    public function __construct() {
        $this->pdf = new TCPDF('P', 'mm', 'A4');
        $this->pdf->SetFont('helvetica', '', 11);
        $this->pdf->AddPage();
        $this->pdf->SetMargins(10, 10, 10);
    }
    
    /**
     * Générer une facture
     */
    public function generateInvoice($invoice) {
        // En-tête
        $this->addHeader($invoice);
        
        // Informations facture
        $this->addInvoiceInfo($invoice);
        
        // Détails patient
        $this->addPatientInfo($invoice);
        
        // Tableau des articles
        $this->addItemsTable($invoice);
        
        // Totaux
        $this->addTotals($invoice);
        
        // Notes et conditions
        $this->addFooter($invoice);
        
        return $this->pdf;
    }
    
    /**
     * Ajouter l'en-tête
     */
    private function addHeader($invoice) {
        // Logo/Titre hôpital
        $this->pdf->SetFont('helvetica', 'B', 18);
        $this->pdf->Cell(0, 10, HOSPITAL_NAME, 0, 1, 'C');
        
        $this->pdf->SetFont('helvetica', '', 10);
        $this->pdf->Cell(0, 5, HOSPITAL_CITY, 0, 1, 'C');
        $this->pdf->Cell(0, 5, 'Email: info@' . strtolower(str_replace(' ', '', HOSPITAL_NAME)) . '.cd | Tél: +243...', 0, 1, 'C');
        
        $this->pdf->SetDrawColor(200, 200, 200);
        $this->pdf->Line(10, 30, 200, 30);
        $this->pdf->Ln(5);
    }
    
    /**
     * Ajouter les informations de la facture
     */
    private function addInvoiceInfo($invoice) {
        $this->pdf->SetFont('helvetica', 'B', 12);
        $this->pdf->Cell(0, 8, 'FACTURE', 0, 1);
        
        $this->pdf->SetFont('helvetica', '', 10);
        
        // Colonne gauche
        $x = $this->pdf->GetX();
        $y = $this->pdf->GetY();
        
        $this->pdf->SetXY(10, $y);
        $this->pdf->SetFont('helvetica', 'B', 10);
        $this->pdf->Cell(40, 6, 'N° Facture:');
        $this->pdf->SetFont('helvetica', '', 10);
        $this->pdf->Cell(0, 6, $invoice['invoice_number'], 0, 1);
        
        $this->pdf->SetFont('helvetica', 'B', 10);
        $this->pdf->Cell(40, 6, 'Date:');
        $this->pdf->SetFont('helvetica', '', 10);
        $this->pdf->Cell(0, 6, date('d/m/Y', strtotime($invoice['invoice_date'])), 0, 1);
        
        $this->pdf->SetFont('helvetica', 'B', 10);
        $this->pdf->Cell(40, 6, 'Échéance:');
        $this->pdf->SetFont('helvetica', '', 10);
        $this->pdf->Cell(0, 6, date('d/m/Y', strtotime($invoice['due_date'])), 0, 1);
        
        // Colonne droite - Statut
        $this->pdf->SetXY(140, $y);
        $this->pdf->SetFont('helvetica', 'B', 10);
        $this->pdf->Cell(60, 6, 'Statut:');
        $this->pdf->SetFont('helvetica', '', 10);
        $this->pdf->Cell(0, 6, $invoice['status'], 0, 1);
        
        $this->pdf->Ln(3);
    }
    
    /**
     * Ajouter les informations du patient
     */
    private function addPatientInfo($invoice) {
        $this->pdf->SetFont('helvetica', 'B', 10);
        $this->pdf->Cell(50, 6, 'PATIENT:', 0, 1);
        
        $this->pdf->SetFont('helvetica', '', 9);
        $this->pdf->MultiCell(0, 4, 
            $invoice['patient_name'] . "\n" .
            'N° Patient: ' . $invoice['patient_number'] . "\n" .
            'Adresse: ' . ($invoice['address'] ?? 'N/A') . ', ' . ($invoice['city'] ?? 'N/A') . "\n" .
            'Téléphone: ' . ($invoice['patient_phone'] ?? 'N/A') . "\n" .
            'Email: ' . ($invoice['patient_email'] ?? 'N/A'),
            0, 'L'
        );
        
        $this->pdf->Ln(3);
    }
    
    /**
     * Ajouter le tableau des articles
     */
    private function addItemsTable($invoice) {
        // En-têtes du tableau
        $this->pdf->SetFont('helvetica', 'B', 9);
        $this->pdf->SetFillColor(240, 240, 240);
        
        $this->pdf->Cell(60, 7, 'Description', 1, 0, 'L', true);
        $this->pdf->Cell(20, 7, 'Quantité', 1, 0, 'C', true);
        $this->pdf->Cell(30, 7, 'Prix Unitaire', 1, 0, 'R', true);
        $this->pdf->Cell(30, 7, 'Total', 1, 1, 'R', true);
        
        // Articles
        $this->pdf->SetFont('helvetica', '', 9);
        $this->pdf->SetFillColor(255, 255, 255);
        
        if (isset($invoice['details']) && is_array($invoice['details'])) {
            foreach ($invoice['details'] as $item) {
                $this->pdf->Cell(60, 6, substr($item['description'], 0, 50), 1, 0, 'L');
                $this->pdf->Cell(20, 6, $item['quantity'], 1, 0, 'C');
                $this->pdf->Cell(30, 6, number_format($item['unit_price'], 2) . ' ' . self::CURRENCY, 1, 0, 'R');
                $this->pdf->Cell(30, 6, number_format($item['total_price'], 2) . ' ' . self::CURRENCY, 1, 1, 'R');
            }
        }
        
        $this->pdf->Ln(3);
    }
    
    /**
     * Ajouter les totaux
     */
    private function addTotals($invoice) {
        $this->pdf->SetFont('helvetica', '', 10);
        
        $rightX = 140;
        $lineHeight = 6;
        
        // Sous-total
        $this->pdf->SetXY($rightX, $this->pdf->GetY());
        $this->pdf->SetFont('helvetica', '', 9);
        $this->pdf->Cell(40, $lineHeight, 'Sous-total:', 0, 0, 'R');
        $this->pdf->Cell(30, $lineHeight, number_format($invoice['subtotal'] ?? 0, 2) . ' ' . self::CURRENCY, 0, 1, 'R');
        
        // Remise
        if ($invoice['discount_amount'] > 0 || $invoice['discount_percentage'] > 0) {
            $this->pdf->SetX($rightX);
            $this->pdf->Cell(40, $lineHeight, 'Remise (' . ($invoice['discount_percentage'] ?? 0) . '%):', 0, 0, 'R');
            $this->pdf->Cell(30, $lineHeight, '-' . number_format($invoice['discount_amount'] ?? 0, 2) . ' ' . self::CURRENCY, 0, 1, 'R');
        }
        
        // Taxe
        if (isset($invoice['tax_amount']) && $invoice['tax_amount'] > 0) {
            $this->pdf->SetX($rightX);
            $this->pdf->Cell(40, $lineHeight, 'Taxe (TVA):', 0, 0, 'R');
            $this->pdf->Cell(30, $lineHeight, number_format($invoice['tax_amount'], 2) . ' ' . self::CURRENCY, 0, 1, 'R');
        }
        
        // Total
        $this->pdf->SetFont('helvetica', 'B', 11);
        $this->pdf->SetFillColor(100, 100, 100);
        $this->pdf->SetTextColor(255, 255, 255);
        $this->pdf->SetX($rightX);
        $this->pdf->Cell(40, $lineHeight + 2, 'TOTAL:', 0, 0, 'R', true);
        $this->pdf->Cell(30, $lineHeight + 2, number_format($invoice['total_amount'] ?? 0, 2) . ' ' . self::CURRENCY, 0, 1, 'R', true);
        
        // Montants payés et due
        $this->pdf->SetTextColor(0, 0, 0);
        $this->pdf->SetFont('helvetica', '', 9);
        $this->pdf->SetX($rightX);
        $this->pdf->Cell(40, $lineHeight, 'Montant payé:', 0, 0, 'R');
        $this->pdf->Cell(30, $lineHeight, number_format($invoice['amount_paid'] ?? 0, 2) . ' ' . self::CURRENCY, 0, 1, 'R');
        
        $this->pdf->SetFont('helvetica', 'B', 10);
        $this->pdf->SetX($rightX);
        $this->pdf->Cell(40, $lineHeight, 'À payer:', 0, 0, 'R');
        $this->pdf->Cell(30, $lineHeight, number_format($invoice['amount_due'] ?? 0, 2) . ' ' . self::CURRENCY, 0, 1, 'R');
        
        $this->pdf->Ln(3);
    }
    
    /**
     * Ajouter le pied de page
     */
    private function addFooter($invoice) {
        $this->pdf->SetDrawColor(200, 200, 200);
        $this->pdf->Line(10, $this->pdf->GetY(), 200, $this->pdf->GetY());
        $this->pdf->Ln(3);
        
        $this->pdf->SetFont('helvetica', '', 8);
        $this->pdf->SetTextColor(100, 100, 100);
        
        if (!empty($invoice['notes'])) {
            $this->pdf->SetFont('helvetica', 'B', 9);
            $this->pdf->Cell(0, 5, 'Notes:', 0, 1);
            $this->pdf->SetFont('helvetica', '', 8);
            $this->pdf->MultiCell(0, 4, $invoice['notes'], 0, 'L');
            $this->pdf->Ln(2);
        }
        
        $this->pdf->SetFont('helvetica', '', 7);
        $this->pdf->Cell(0, 4, 'Généré par ' . HOSPITAL_NAME . ' - ' . date('d/m/Y H:i:s'), 0, 1, 'C');
        $this->pdf->Cell(0, 4, 'Merci pour votre confiance', 0, 1, 'C');
    }
    
    /**
     * Obtenir le PDF
     */
    public function output($filename = 'invoice.pdf') {
        return $this->pdf->Output($filename, 'D');
    }
    
    /**
     * Sauvegarder le PDF
     */
    public function save($filepath) {
        return $this->pdf->Output($filepath, 'F');
    }
}
?>
