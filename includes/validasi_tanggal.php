<?php
/**
 * Helper function to validate that a date is not in the future.
 * Returns true if the date is in the future, false otherwise.
 */
if (!function_exists('isFutureDate')) {
    function isFutureDate($date_str) {
        if (empty($date_str)) return false;
        
        // Get today's date at the end of the day
        $today = new DateTime();
        $today->setTime(23, 59, 59); 
        
        try {
            $check_date = new DateTime($date_str);
            
            // For month inputs (YYYY-MM), DateTime defaults to the 1st of that month.
            // This correctly allows the current month and blocks future months.
            return $check_date > $today;
        } catch (Exception $e) {
            return false;
        }
    }
}

/**
 * Validates a date and stops execution with an alert if it is in the future.
 */
if (!function_exists('stopIfFutureDate')) {
    function stopIfFutureDate($date_str, $label = 'Tanggal') {
        if (isFutureDate($date_str)) {
            echo "<script>
                    alert('Gagal: $label tidak boleh melewati hari ini!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
}
