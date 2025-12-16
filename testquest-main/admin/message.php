<?php
// Check for success message
if (isset($_SESSION['message_success']) && $_SESSION['message_success'] != "") { ?>
    <script>
        $(document).ready(function() {
            function showSuccessGrowl() {
                Growl.info({
                    title: "<?php echo $_SESSION['message_success']; ?>",
                    text: " "
                });
            }
            setTimeout(showSuccessGrowl, 500); // Changed function name for clarity
        });
    </script>
<?php
    // Clear the session variable after displaying it
    unset($_SESSION['message_success']);
}

// Check for error message
if (isset($_SESSION['error_message']) && $_SESSION['error_message'] != "") { ?>
    <script>
        $(document).ready(function() {
            function showErrorGrowl() {
                Growl.info({ 
                    title: "<?php echo $_SESSION['error_message']; ?>",
                    text: " "
                });
            }
            setTimeout(showErrorGrowl, 500); // Changed function name for clarity
        });
    </script>
<?php
    // Cleared the session variable after displaying it
    unset($_SESSION['error_message']);
}
?>