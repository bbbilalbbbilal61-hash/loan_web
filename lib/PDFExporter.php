<?php
/**
 * PDF Exporter
 * Generates government-style PDFs for loan applications
 * Note: Requires mPDF library (install via composer: composer require mpdf/mpdf)
 */

class PDFExporter {
    public function exportApplication($applicationId) {
        $application = Application::findById($applicationId);

        if (!$application) {
            return false;
        }

        $applicationData = ApplicationData::getByApplication($applicationId);
        $documents = Document::getByApplication($applicationId);

        $html = $this->generateHTML($application, $applicationData, $documents);

        // For now, return HTML (implement mPDF when library is installed)
        return $html;
    }

    private function generateHTML($application, $data, $documents) {
        $lang = Language::getCurrentLanguage();

        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { background: #0D6D4E; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                th { background: #f5f5f5; font-weight: bold; }
                .footer { text-align: center; margin-top: 40px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>S.P Foundation</h1>
                <p>Loan Application</p>
            </div>

            <div class="content">
                <h2>Application Details</h2>
                <table>
                    <tr><th>Application Number</th><td>' . $application->application_number . '</td></tr>
                    <tr><th>Applicant CNIC</th><td>' . $application->cnic . '</td></tr>
                    <tr><th>Category</th><td>' . $application->category_name_en . '</td></tr>
                    <tr><th>Plan</th><td>' . $application->plan_name_en . '</td></tr>
                    <tr><th>Status</th><td>' . ucfirst($application->status) . '</td></tr>
                    <tr><th>Submitted Date</th><td>' . formatDate($application->submitted_at) . '</td></tr>
                </table>

                <h2>Form Data</h2>
                <table>';

        foreach ($data as $item) {
            $html .= '<tr><th>' . $item->label_en . '</th><td>' . $item->field_value . '</td></tr>';
        }

        $html .= '
                </table>

                <h2>Uploaded Documents</h2>
                <ul>';

        foreach ($documents as $doc) {
            $html .= '<li>' . $doc->label_en . ': ' . $doc->original_filename . '</li>';
        }

        $html .= '
                </ul>
            </div>

            <div class="footer">
                <p>© 2025 S.P Foundation. All rights reserved.</p>
            </div>
        </body>
        </html>';

        return $html;
    }
}
