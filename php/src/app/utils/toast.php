<?php
class Toast {
    public static function show($message, $type = 'info') {
        $colors = [
            'success' => '#27ae60',
            'error'   => '#e74c3c',
            'warning' => '#f39c12',
            'info'    => '#3498db'
        ];

        $color = isset($colors[$type]) ? $colors[$type] : $colors['info'];

        echo "
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toast = document.createElement('div');
            toast.textContent = '". addslashes($message) ."';
            toast.style.position = 'fixed';
            toast.style.bottom = '20px';
            toast.style.right = '20px';
            toast.style.background = '$color';
            toast.style.color = 'white';
            toast.style.padding = '24px 40px';
            toast.style.borderRadius = '8px';
            toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
            toast.style.fontFamily = 'sans-serif';
            toast.style.zIndex = '9999';
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s ease';

            document.body.appendChild(toast);
            setTimeout(() => toast.style.opacity = '1', 100);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        });
        </script>
        ";
    }
}
?>
