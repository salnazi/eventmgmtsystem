<?php
/**
 * Filename   : footer.php
 * Author     : Salim Nazir / JA Square
 * Email      : salnazi@gmail.com
 * Powered By : JA Square
 * Path       : /public_html/event-management-system/footer.php
 * Module     : Global Footer & Layout Closure
 */
?>
        </main> <footer style="padding: 24px; border-top: 1px solid #e6e1e5; background: var(--m3-surface); margin-top: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1400px; margin: 0 auto;">
                <div style="font-size: 13px; color: #49454f;">
                    &copy; <?php echo date('Y'); ?> <strong>Event Management System</strong>. 
                    <span style="margin-left: 8px; color: var(--m3-outline);">v1.0.4-stable</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 4px; font-size: 13px; color: #49454f;">
                    <span>Powered By</span>
                    <a href="#" style="text-decoration: none; color: var(--m3-primary); font-weight: 500; display: flex; align-items: center; gap: 4px;">
                        <span class="material-icons-sharp" style="font-size: 16px;">bolt</span>
                        JA Square
                    </a>
                </div>
            </div>
        </footer>

    </div> </div> <script>
    /**
     * Material Design 3 UI Enhancements
     * Project: event-management-system
     */
    document.addEventListener('DOMContentLoaded', () => {
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.m3-alert, .alert-success, .alert-error');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });

        console.log("EMS Framework: Footer initialized successfully.");
    });
</script>

</body>
</html>