<script type="text/php">

        if ( isset($pdf) ) {
        
          $size = 6;
          $color = array(0,0,0);
          if (class_exists('Font_Metrics')) {
            $font = Font_Metrics::get_font("helvetica");
            $font_bold = Font_Metrics::get_font("helvetica", "bold");
            $text_height = Font_Metrics::get_font_height($font, $size);
          } elseif (class_exists('Dompdf\\FontMetrics')) {
            $font = $fontMetrics->getFont("helvetica");
            $font_bold = $fontMetrics->getFont("helvetica", "bold");
            $text_height = $fontMetrics->getFontHeight($font, $size);
          }
          
          $foot = $pdf->open_object();
          
          $w = $pdf->get_width();
          $h = $pdf->get_height();
        
          // Draw a line along the bottom
          $y = $h - 2 * $text_height - 24;
          $pdf->line(16, $y, $w - 16, $y, $color, 1);
        
          $y += $text_height;
        
          $pdf->close_object();
          $pdf->add_object($foot, "all");
        
          global $initials;
          $initials = $pdf->open_object();
        
          $pdf->close_object();
          $pdf->add_object($initials);
        
          $text = "Page {PAGE_NUM} of {PAGE_COUNT}";  
          if (class_exists('Font_Metrics')) {
            $width = Font_Metrics::get_text_width($text, $font, $size);
          } elseif (class_exists('Dompdf\\FontMetrics')) {
            $width = $fontMetrics->getTextWidth($text, $font, $size);
          }
          // Center the text
          $pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);
          
        }
        </script>

</body>

</html>
